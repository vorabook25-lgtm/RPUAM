<?php 
    session_start();
    include('db.php');
    $msg = "";

    if (isset($_POST['register'])) {
        $role = 'photographer'; 
        
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
        
        // 1. เช็ครหัสผ่าน (ไม่ต้องเช็ค Policy แล้ว)
        if ($password !== $confirm_password) {
            $msg = "รหัสผ่านไม่ตรงกัน";
        } else {
            // 2. เช็คอีเมลซ้ำ
            $check_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
            if (mysqli_num_rows($check_email) > 0) {
                $msg = "อีเมลนี้ถูกใช้งานแล้ว";
            } else {
                // 3. บันทึกข้อมูล
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (username, email, phone, password, role) 
                        VALUES ('$username', '$email', '$phone', '$hashed_password', '$role')";
                
                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                        alert('✅ ลงทะเบียนสำเร็จ! ยินดีต้อนรับครับ');
                        window.location='login.php';
                    </script>";
                } else {
                    $msg = "เกิดข้อผิดพลาด: " . mysqli_error($conn);
                }
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ลงทะเบียนช่างภาพ | RPU System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* 🔥 กุญแจสำคัญ: บรรทัดนี้จะทำให้ช่องไม่ทะลุกรอบ */
        * { box-sizing: border-box; }

        body { 
            background-color: #1a1a2e; /* สีพื้นหลัง Dark Navy */
            font-family: 'Sarabun', sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
            padding: 20px; 
        }

        .register-container { 
            background: #ffffff; 
            padding: 40px 30px; 
            border-radius: 20px; 
            width: 100%; 
            max-width: 400px; 
            border-top: 5px solid #00d2d3; /* เส้นขอบสีฟ้าด้านบน */
            box-shadow: 0 10px 40px rgba(0,0,0,0.5); 
            position: relative;
            text-align: center;
        }

        /* ไอคอนวงกลมสีดำด้านบน */
        .header-icon {
            width: 70px;
            height: 70px;
            background-color: #1a1a2e;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .header-icon i {
            font-size: 28px;
            color: #00d2d3;
        }

        h2 { 
            color: #1a1a2e; 
            margin: 0 0 5px 0; 
            font-size: 22px; 
            font-weight: 600; 
        }
        .subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* --- Input Fields ทรงแคปซูล --- */
        .input-group { 
            position: relative; 
            margin-bottom: 15px; 
        }
        
        .input-group i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-size: 16px;
            z-index: 10;
        }

        .input-group input { 
            width: 100%; 
            padding: 12px 20px 12px 50px; /* เว้นที่ด้านซ้ายให้ไอคอน */
            border: 1px solid #ddd; 
            border-radius: 50px; 
            font-family: 'Sarabun'; 
            font-size: 14px; 
            background: #f8f9fa; /* สีพื้นหลังช่องให้อ่อนๆ สบายตา */
            color: #333;
            transition: all 0.3s; 
            outline: none;
        }
        
        .input-group input:focus { 
            border-color: #00d2d3; 
            background: #fff;
            box-shadow: 0 0 0 3px rgba(0, 210, 211, 0.1);
        }
        .input-group input:focus + i { color: #00d2d3; }

        /* --- ปุ่มกด --- */
        .btn-register { 
            width: 100%; 
            padding: 12px; 
            background: #1a1a2e; 
            color: #00d2d3; 
            border: none; 
            border-radius: 50px; 
            font-weight: 600; 
            font-size: 16px; 
            cursor: pointer; 
            transition: 0.3s; 
            margin-top: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .btn-register:hover { 
            background: #23233e;
            transform: translateY(-2px); 
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }

        /* --- Footer Link --- */
        .footer-link { 
            margin-top: 25px; 
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 13px; 
            color: #666; 
        }
        .footer-link a { 
            color: #1a1a2e; 
            text-decoration: none; 
            font-weight: 600; 
        }
        .footer-link a:hover { text-decoration: underline; color: #00d2d3; }

        /* --- Alert Msg --- */
        .alert {
            background: #ffebee; color: #c62828;
            padding: 10px 15px; border-radius: 10px;
            margin-bottom: 20px; font-size: 13px;
            text-align: center; border: 1px solid #ffcdd2;
        }
    </style>
</head>
<body>

    <div class="register-container">
        <div class="header-icon">
            <i class="fas fa-camera"></i>
        </div>

        <h2>ลงทะเบียนช่างภาพ</h2>
        <div class="subtitle">สร้างบัญชีเพื่อเริ่มรับงานถ่ายภาพ</div>
        
        <?php if($msg != ""): ?>
            <div class="alert"><i class="fas fa-exclamation-circle"></i> <?php echo $msg; ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="อีเมล (Email)" required>
            </div>

            <div class="input-group">
                <i class="fas fa-phone-alt"></i>
                <input type="text" name="phone" placeholder="เบอร์โทรศัพท์" required>
            </div>
            
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="ชื่อผู้ใช้งาน (Username)" required>
            </div>
            
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="รหัสผ่าน" required>
            </div>

            <div class="input-group">
                <i class="fas fa-key"></i>
                <input type="password" name="confirm_password" placeholder="ยืนยันรหัสผ่าน" required>
            </div>

            <button type="submit" name="register" class="btn-register">
                สมัครสมาชิก
            </button>
        </form>

        <div class="footer-link">
            มีบัญชีผู้ใช้แล้ว? <a href="login.php">เข้าสู่ระบบที่นี่</a>
        </div>
    </div>

</body>
</html>