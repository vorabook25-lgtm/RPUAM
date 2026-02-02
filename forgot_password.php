<?php 
    include('db.php');
    $msg = "";
    $msg_type = "";

    if (isset($_POST['reset'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $new_pass = mysqli_real_escape_string($conn, $_POST['new_pass']);
        $confirm_pass = mysqli_real_escape_string($conn, $_POST['confirm_pass']);
        
        // เช็คว่ารหัสผ่านตรงกันไหม
        if ($new_pass !== $confirm_pass) {
            $msg = "❌ รหัสผ่านยืนยันไม่ตรงกัน";
            $msg_type = "error";
        } else {
            // เช็คว่ามีอีเมลนี้ในระบบไหม
            $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
            
            if(mysqli_num_rows($check) > 0) {
                // รีเซ็ตรหัสผ่านทันที
                $hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET password='$hash' WHERE email='$email'";
                
                if(mysqli_query($conn, $sql)) {
                    // ถ้าสำเร็จ ให้เด้งกลับไปหน้า Login พร้อมแจ้งเตือน
                    echo "<script>
                        alert('✅ เปลี่ยนรหัสผ่านสำเร็จ! กรุณาเข้าสู่ระบบด้วยรหัสใหม่');
                        window.location='login.php';
                    </script>";
                } else {
                    $msg = "❌ เกิดข้อผิดพลาด: " . mysqli_error($conn);
                    $msg_type = "error";
                }
            } else {
                $msg = "❌ ไม่พบอีเมลนี้ในระบบ";
                $msg_type = "error";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ลืมรหัสผ่าน | RPU AM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* 🎨 THEME: JARVIS DARK BLUE (เข้ากันกับทุกหน้า) */
        :root {
            --bg: #1a1a2e;
            --card: #ffffff;
            --accent: #00d2d3;
            --text-dark: #1a1a2e;
            --text-gray: #636e72;
        }

        body {
            background: var(--bg);
            color: var(--text-dark);
            font-family: 'Sarabun', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            background: var(--card);
            padding: 40px;
            border-radius: 20px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        /* โลโก้วงกลมแบบเดียวกับหน้า Login */
        .logo-circle {
            width: 70px;
            height: 70px;
            background: var(--bg);
            color: var(--accent);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            margin: 0 auto 20px;
        }

        h2 {
            margin: 0 0 5px;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 22px;
            font-weight: 600;
        }

        p {
            color: var(--text-gray);
            font-size: 14px;
            margin-bottom: 25px;
        }

        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px;
            background: #ffffff;
            border: 1px solid #ddd;
            border-radius: 10px;
            color: var(--text-dark);
            box-sizing: border-box;
            transition: 0.3s;
            font-family: 'Sarabun';
            font-size: 16px;
        }

        input:focus {
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 8px rgba(0, 210, 211, 0.2);
        }

        /* ปุ่มสไตล์ Jarvis */
        .btn-reset {
            width: 100%;
            padding: 14px;
            background: var(--bg);
            color: var(--accent);
            font-weight: bold;
            border: 1px solid var(--accent);
            border-radius: 30px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 15px;
        }

        .btn-reset:hover {
            background: var(--accent);
            color: var(--bg);
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            margin-top: 25px;
            color: var(--text-gray);
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .back-link:hover {
            color: var(--bg);
            font-weight: bold;
        }

        .alert {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
        .alert.error {
            color: #721c24;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <div class="logo-circle"><i class="fas fa-key"></i></div>
        <h2>รีเซ็ตรหัสผ่าน</h2>
        <p>ตั้งรหัสผ่านใหม่สำหรับ RPU AM System</p>
        
        <?php if($msg): ?>
            <div class="alert <?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="input-group">
                <label>อีเมล (Email)</label>
                <input type="email" name="email" required placeholder="อีเมลสถาบัน (@rpu.ac.th)">
            </div>
            
            <div class="input-group">
                <label>รหัสผ่านใหม่ (New Password)</label>
                <input type="password" name="new_pass" required placeholder="ตั้งรหัสผ่านใหม่">
            </div>

            <div class="input-group">
                <label>ยืนยันรหัสผ่านใหม่ (Confirm Password)</label>
                <input type="password" name="confirm_pass" required placeholder="ยืนยันรหัสผ่านอีกครั้ง">
            </div>

            <button type="submit" name="reset" class="btn-reset">เปลี่ยนรหัสผ่าน</button>
        </form>

        <a href="login.php" class="back-link">
            <i class="fas fa-arrow-left"></i> กลับไปหน้าเข้าสู่ระบบ
        </a>
    </div>

</body>
</html>