<?php 
    session_start();
    include('db.php');
    if (!isset($_SESSION['user_id'])) { header('location: login.php'); exit; }
    $user_id = $_SESSION['user_id'];
    $msg = "";

    // --- Logic: บันทึกรีวิว ---
    if(isset($_POST['submit_review'])) {
        $book_id = $_POST['review_booking_id'];
        $pg_id = $_POST['review_photographer_id'];
        $rating = $_POST['rating'];
        $comment = mysqli_real_escape_string($conn, $_POST['comment']);

        $sql_rev = "INSERT INTO reviews (booking_id, photographer_id, customer_id, rating, comment) VALUES ('$book_id', '$pg_id', '$user_id', '$rating', '$comment')";
        if(mysqli_query($conn, $sql_rev)) {
            $msg = "<script>alert('ขอบคุณสำหรับการรีวิวครับ!'); window.location='customer_bookings.php';</script>";
        }
    }

    // ดึงงานของลูกค้า + Join Reviews เพื่อดูว่ารีวิวไปหรือยัง
    $sql = "SELECT b.*, u.username as pg_name, r.id as review_id 
            FROM bookings b 
            JOIN users u ON b.photographer_id = u.id 
            LEFT JOIN reviews r ON b.id = r.booking_id
            WHERE b.user_id = '$user_id' ORDER BY b.id DESC";
    $query = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการจอง | RPU UE</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Sarabun'; margin: 0; display: flex; height: 100vh; background: #f0f2f5; overflow: hidden; }
        .sidebar { width: 260px; background: #1a1a2e; color: white; padding: 25px; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar h2 { color: #ff9f43; text-align: center; }
        .menu-item { padding: 12px 20px; color: #bdc3c7; text-decoration: none; display: flex; align-items: center; border-radius: 10px; margin-bottom: 12px; }
        .menu-item:hover, .menu-item.active { background: #16213e; color: #ff9f43; }
        .menu-item i { margin-right: 15px; width: 25px; text-align: center; }
        
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        
        .card { background: white; padding: 20px; border-radius: 15px; margin-bottom: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        .status-tag { padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: bold; }
        .st-pending { background: #fff3cd; color: #856404; }
        .st-confirmed { background: #d1ecf1; color: #0c5460; }
        .st-completed { background: #d4edda; color: #155724; }
        .st-cancelled { background: #f8d7da; color: #721c24; }

        .btn-review { background: #ff9f43; color: white; border: none; padding: 8px 15px; border-radius: 20px; cursor: pointer; }
        .btn-review:hover { background: #e67e22; }

        /* Modal Review */
        .modal { display: none; position: fixed; z-index: 999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: white; margin: 15% auto; padding: 30px; border-radius: 15px; width: 90%; max-width: 400px; text-align:center; }
        .star-rating { font-size: 30px; color: #ddd; cursor: pointer; }
        .star-rating .fa-star.checked { color: #ffc107; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>RPU UE</h2>
        <a class="menu-item" href="marketplace.php"><i class="fas fa-search"></i> หาช่างภาพ</a>
        <a class="menu-item active" href="customer_bookings.php"><i class="fas fa-calendar-check"></i> ประวัติการจองของฉัน</a>
        <a class="menu-item" href="customer_chat.php"><i class="fas fa-comments"></i> แชทกับช่างภาพ</a>
        <a class="menu-item" href="customer_settings.php"><i class="fas fa-cog"></i> ตั้งค่าบัญชี</a>
        <div class="logout-box"><a class="menu-item" href="logout.php"><i class="fas fa-sign-out-alt"></i> ออกจากระบบ</a></div>
    </div>

    <div class="main-content">
        <h1>📅 ประวัติการจอง</h1>
        <?php echo $msg; ?>
        <?php while($row = mysqli_fetch_assoc($query)) { 
            $st_class = "st-" . $row['status'];
        ?>
            <div class="card">
                <div>
                    <h3>#<?php echo $row['id']; ?> <?php echo $row['job_type']; ?></h3>
                    <div>ช่างภาพ: <strong><?php echo $row['pg_name']; ?></strong></div>
                    <div style="font-size:14px; color:#666;">
                        📅 <?php echo $row['booking_date']; ?> | ⏰ <?php echo $row['booking_time']; ?> - <?php echo $row['booking_end_time']; ?>
                    </div>
                </div>
                <div style="text-align:right;">
                    <span class="status-tag <?php echo $st_class; ?>"><?php echo strtoupper($row['status']); ?></span>
                    <br><br>
                    <?php if($row['status'] == 'completed' && empty($row['review_id'])) { ?>
                        <button class="btn-review" onclick="openReview(<?php echo $row['id']; ?>, <?php echo $row['photographer_id']; ?>)">⭐ ให้คะแนน</button>
                    <?php } elseif(!empty($row['review_id'])) { ?>
                        <span style="color:#28a745; font-size:12px;">✅ รีวิวแล้ว</span>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>

    <div id="reviewModal" class="modal">
        <div class="modal-content">
            <h3>ให้คะแนนช่างภาพ</h3>
            <form method="post">
                <input type="hidden" id="rev_book_id" name="review_booking_id">
                <input type="hidden" id="rev_pg_id" name="review_photographer_id">
                
                <div class="star-rating" id="starBox">
                    <i class="fas fa-star" data-val="1"></i>
                    <i class="fas fa-star" data-val="2"></i>
                    <i class="fas fa-star" data-val="3"></i>
                    <i class="fas fa-star" data-val="4"></i>
                    <i class="fas fa-star" data-val="5"></i>
                </div>
                <input type="hidden" name="rating" id="ratingInput" value="5">

                <textarea name="comment" rows="4" style="width:100%; margin-top:15px; border-radius:8px; padding:10px;" placeholder="เขียนรีวิว..."></textarea>
                <button type="submit" name="submit_review" class="btn-review" style="margin-top:15px; width:100%;">ส่งรีวิว</button>
                <button type="button" onclick="document.getElementById('reviewModal').style.display='none'" style="margin-top:10px; border:none; background:none; cursor:pointer;">ปิด</button>
            </form>
        </div>
    </div>

    <script>
        function openReview(bid, pgid) {
            document.getElementById('rev_book_id').value = bid;
            document.getElementById('rev_pg_id').value = pgid;
            document.getElementById('reviewModal').style.display = 'block';
        }

        // Logic ดาว
        const stars = document.querySelectorAll('.star-rating i');
        const ratingInput = document.getElementById('ratingInput');
        stars.forEach(star => {
            star.addEventListener('click', function() {
                let val = this.getAttribute('data-val');
                ratingInput.value = val;
                stars.forEach(s => {
                    s.classList.remove('checked');
                    if(s.getAttribute('data-val') <= val) s.classList.add('checked');
                });
            });
        });
        // Set default 5 stars visual
        stars.forEach(s => s.classList.add('checked'));
    </script>
</body>
</html>