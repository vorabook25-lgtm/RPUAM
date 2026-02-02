<?php 
    session_start();
    include('db.php');

    $msg = "";
    // ดึงค่า Cookie มาแสดง (ถ้ามี)
    $remember_email = isset($_COOKIE['remember_email']) ? $_COOKIE['remember_email'] : '';
    $remember_pass = isset($_COOKIE['remember_pass']) ? $_COOKIE['remember_pass'] : '';

    if (isset($_POST['login'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $remember = isset($_POST['remember']); 

        $sql = "SELECT * FROM users WHERE email = '$email'";
        $query = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($query) > 0) {
            $row = mysqli_fetch_assoc($query);
            
            if (password_verify($password, $row['password'])) {
                // 1. ตั้งค่า Session
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];

                // 2. จัดการ Cookie (จดจำฉัน)
                if ($remember) {
                    setcookie("remember_email", $email, time() + (86400 * 30), "/"); 
                    setcookie("remember_pass", $password, time() + (86400 * 30), "/"); 
                } else {
                    setcookie("remember_email", "", time() - 3600, "/");
                    setcookie("remember_pass", "", time() - 3600, "/");
                }

                // --- 3. LOGIC สำคัญ: เช็คสถานะการยอมรับเงื่อนไข ---
                if ($row['role'] == 'photographer') {
                    // ถ้าเป็นช่างภาพ ให้เช็คว่ายอมรับ Policy หรือยัง?
                    // (ใช้ isset เช็คกันพลาด เผื่อฐานข้อมูลเก่ายังไม่มีคอลัมน์นี้)
                    if (isset($row['policy_accepted']) && $row['policy_accepted'] == 1) {
                        // ยอมรับแล้ว -> ไป Dashboard เลย
                        header('location: photographer_dashboard.php');
                    } else {
                        // ยังไม่ยอมรับ (หรือเป็นสมาชิกใหม่) -> ไปหน้า Policy
                        header('location: policy.php');
                    }
                } elseif ($row['role'] == 'customer') {
                    // ถ้าเป็นลูกค้า -> ไปหน้าค้นหา
                    header('location: customer_search.php');
                } else {
                    // กรณีอื่นๆ (Admin)
                    header('location: index.php');
                }
                exit;

            } else {
                $msg = "❌ รหัสผ่านไม่ถูกต้อง";
            }
        } else {
            $msg = "❌ ไม่พบอีเมลนี้ในระบบ";
        }
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ | RPU AM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            background: #1a1a2e; 
            font-family: 'Sarabun', sans-serif; 
            display: flex; justify-content: center; align-items: center; 
            height: 100vh; margin: 0; 
        }
        .login-box { 
            background: white; padding: 40px; border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.2); 
            width: 100%; max-width: 400px; text-align: center; 
            border-top: 5px solid #00d2d3;
        }
        .logo-circle {
            width: 70px; height: 70px; background: #1a1a2e; 
            border-radius: 50%; margin: 0 auto 20px; 
            display: flex; justify-content: center; align-items: center;
            color: #00d2d3; font-size: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        h2 { color: #1a1a2e; margin: 0 0 5px; }
        .sub-title { color: #666; font-size: 14px; margin-bottom: 20px; }
        
        .input-group { text-align: left; margin-bottom: 15px; }
        .input-group label { display: block; font-weight: bold; margin-bottom: 5px; color: #333; font-size: 14px; }
        .input-group input { 
            width: 100%; padding: 12px; border: 1px solid #ddd; 
            border-radius: 8px; box-sizing: border-box; font-family: 'Sarabun';
            transition: 0.3s;
        }
        .input-group input:focus { border-color: #00d2d3; outline: none; }
        
        .btn-login { 
            width: 100%; padding: 12px; background: #1a1a2e; color: #00d2d3; 
            border: none; border-radius: 8px; font-weight: bold; 
            cursor: pointer; transition: 0.3s; font-size: 16px; 
        }
        .btn-login:hover { background: #00d2d3; color: #1a1a2e; transform: translateY(-2px); }
        
        .alert { 
            background: #f8d7da; color: #721c24; padding: 10px; 
            border-radius: 5px; margin-bottom: 15px; font-size: 14px; 
        }
        .register-link { margin-top: 20px; font-size: 14px; color: #666; }
        .register-link a { color: #00d2d3; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="login-box">
        <div class="logo-circle"><i class="fas fa-camera"></i></div>
        <h2>RPU PHOTOGRAPHER</h2>
        
        <?php if($msg): ?><div class="alert"><?php echo $msg; ?></div><?php endif; ?>
        
        <form method="post">
            <div class="input-group">
                <label>อีเมล</label>
                <input type="email" name="email" value="<?php echo $remember_email; ?>" required placeholder="xxx@rpu.ac.th">
            </div>
            <div class="input-group">
                <label>รหัสผ่าน</label>
                <input type="password" name="password" value="<?php echo $remember_pass; ?>" required placeholder="กรอกรหัสผ่าน">
            </div>
            
            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 20px;">
                <label style="cursor:pointer;">
                    <input type="checkbox" name="remember" <?php if($remember_email) echo "checked"; ?>> จดจำฉัน
                </label>
            </div>
            
            <button type="submit" name="login" class="btn-login">เข้าสู่ระบบ</button>
        </form>
        
        <div class="register-link">
            ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิกช่างภาพ</a>
            <br>
            <a href="register_customer.php" style="font-size:12px; color:#888;">หรือสมัครสำหรับลูกค้า</a>
        </div>
    </div>

</body>
</html>