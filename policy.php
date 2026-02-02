<?php 
    session_start();
    include('db.php');

    // ถ้ายังไม่ล็อกอิน ให้ดีดกลับไปหน้า Login
    if (!isset($_SESSION['user_id'])) { 
        header('location: login.php'); 
        exit; 
    }

    // ถ้ากดปุ่ม "ยอมรับและดำเนินการต่อ"
    if (isset($_POST['agree'])) {
        $user_id = $_SESSION['user_id'];
        
        // --- ✅ เพิ่มส่วนนี้: บันทึกลงฐานข้อมูลว่ายอมรับแล้ว (เปลี่ยนเป็น 1) ---
        $sql = "UPDATE users SET policy_accepted = 1 WHERE id = '$user_id'";
        
        if(mysqli_query($conn, $sql)) {
            // อัปเดตเสร็จแล้วค่อยพาไปหน้า Dashboard
            header('location: photographer_dashboard.php'); 
            exit;
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>นโยบายและข้อตกลง | RPU AM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* 🎨 THEME: JARVIS DARK BLUE */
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
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .policy-container {
            background: var(--card);
            padding: 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 700px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border-top: 5px solid var(--accent);
        }

        h1 {
            color: var(--text-dark);
            text-align: center;
            margin-top: 0;
            font-size: 24px;
        }
        
        h1 i { color: var(--accent); }

        .policy-content {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 25px;
            height: 400px;
            overflow-y: auto;
            margin: 20px 0;
            font-size: 14px;
            line-height: 1.6;
            color: #444;
        }

        /* จัดแต่ง Scrollbar ให้สวยงาม */
        .policy-content::-webkit-scrollbar { width: 8px; }
        .policy-content::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        .policy-content::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }
        .policy-content::-webkit-scrollbar-thumb:hover { background: var(--accent); }

        h4 { margin: 15px 0 5px; color: var(--bg); font-size: 16px; border-left: 4px solid var(--accent); padding-left: 10px; }
        ul { padding-left: 20px; margin-top: 0; }
        li { margin-bottom: 5px; }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            font-size: 15px;
            font-weight: bold;
            color: var(--text-dark);
            cursor: pointer;
        }

        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: var(--accent);
        }

        .btn-agree {
            width: 100%;
            padding: 15px;
            background: var(--bg);
            color: var(--accent);
            font-weight: bold;
            border: 1px solid var(--accent);
            border-radius: 30px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            opacity: 0.5;
            pointer-events: none; /* ล็อกปุ่มไว้ก่อน */
        }

        .btn-agree.active {
            opacity: 1;
            pointer-events: auto;
            background: var(--accent);
            color: var(--bg);
        }

        .btn-agree:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 210, 211, 0.3);
        }
    </style>
</head>
<body>

    <div class="policy-container">
        <h1><i class="fas fa-file-contract"></i> นโยบายและข้อตกลงการใช้งาน</h1>
        <p style="text-align:center; color:#666;">กรุณาอ่านและยอมรับเงื่อนไขเพื่อเข้าใช้งานระบบ RPU AM</p>

        <div class="policy-content">
            <h4>1. มาตรฐานการให้บริการ (Service Standards)</h4>
            <ul>
                <li>ช่างภาพต้องเดินทางไปถึงสถานที่นัดหมายล่วงหน้าอย่างน้อย 30 นาที เพื่อเตรียมความพร้อม</li>
                <li>การแต่งกายต้องสุภาพ เรียบร้อย และเหมาะสมกับสถานที่ (โดยเฉพาะงานรับปริญญาและสถานที่ราชการ)</li>
                <li>อุปกรณ์ถ่ายภาพต้องมีความพร้อมใช้งานและอยู่ในสภาพสมบูรณ์</li>
                <li>ช่างภาพต้องปฏิบัติตัวด้วยความเป็นมืออาชีพ ไม่ใช้ถ้อยคำไม่สุภาพต่อลูกค้า</li>
            </ul>

            <h4>2. การชำระเงินและมัดจำ (Payment & Deposit)</h4>
            <ul>
                <li>ลูกค้าต้องชำระค่ามัดจำตามที่ตกลงเพื่อยืนยันคิวงาน</li>
                <li>ส่วนที่เหลือสามารถชำระหลังเสร็จสิ้นงาน หรือตามตกลง (เงินสด/โอน)</li>
                <li>กรณีช่างภาพยกเลิกงานด้วยเหตุผลส่วนตัว ต้องคืนเงินมัดจำให้ลูกค้าเต็มจำนวนทันทีภายใน 24 ชม.</li>
                <li>หากลูกค้าชำระเงินล่าช้า ระบบมีสิทธิ์ระงับการส่งมอบงานจนกว่าจะได้รับชำระครบถ้วน</li>
            </ul>

            <h4>3. การส่งมอบงาน (Deliverables)</h4>
            <ul>
                <li>ระยะเวลาส่งงาน: ภายใน 7-14 วัน หลังจากวันถ่ายภาพ (หรือตามตกลง)</li>
                <li>รูปแบบไฟล์: ไฟล์ .JPG ความละเอียดสูง (High Resolution) ผ่านช่องทาง RPU AM System หรือลิงก์ Cloud</li>
                <li>การสำรองข้อมูล: ช่างภาพควรสำรองไฟล์งานไว้อย่างน้อย 30 วันหลังจากส่งมอบงาน เพื่อป้องกันกรณีไฟล์สูญหาย</li>
                <li>จำนวนรูปขั้นต่ำต้องเป็นไปตามแพ็คเกจที่ตกลงไว้</li>
            </ul>

            <h4>4. การยกเลิกและเลื่อนนัด (Cancellation Policy)</h4>
            <ul>
                <li>ลูกค้ายกเลิกน้อยกว่า 3 วันก่อนวันงาน: ขอสงวนสิทธิ์ในการไม่คืนเงินมัดจำ</li>
                <li>สามารถเลื่อนวันถ่ายได้ 1 ครั้ง โดยต้องแจ้งล่วงหน้าอย่างน้อย 5 วัน และขึ้นอยู่กับคิวว่างของช่างภาพ</li>
                <li>กรณีเกิดเหตุสุดวิสัย (เช่น ภัยธรรมชาติ) ให้เจรจาตกลงกันเป็นรายกรณี</li>
            </ul>

            <h4>5. นโยบายความเป็นส่วนตัว (PDPA)</h4>
            <ul>
                <li>ระบบ RPU AM จะเปิดเผยเบอร์โทรศัพท์และข้อมูลติดต่อแก่คู่สัญญา (ลูกค้า-ช่างภาพ) เฉพาะเมื่อมีการยืนยันการจองแล้วเท่านั้น</li>
                <li>ห้ามนำข้อมูลส่วนตัวของลูกค้า (เช่น เบอร์โทร, ที่อยู่) ไปเผยแพร่หรือใช้ในทางมิชอบ</li>
                <li>รูปภาพที่ถ่ายถือเป็นลิขสิทธิ์ร่วม ช่างภาพสามารถนำไปใช้ใน Portfolio ได้ แต่หากลูกค้าไม่ยินยอมต้องลบออกทันที</li>
            </ul>
        </div>

        <form method="post">
            <label class="checkbox-group">
                <input type="checkbox" id="checkAgree" onchange="toggleButton()">
                ข้าพเจ้าได้อ่านและยอมรับเงื่อนไขและข้อตกลงทั้งหมด
            </label>

            <button type="submit" name="agree" id="btnSubmit" class="btn-agree">
                เข้าสู่ระบบ RPU AM <i class="fas fa-arrow-right"></i>
            </button>
        </form>
    </div>

    <script>
        function toggleButton() {
            const checkbox = document.getElementById('checkAgree');
            const btn = document.getElementById('btnSubmit');
            
            if (checkbox.checked) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        }
    </script>

</body>
</html>