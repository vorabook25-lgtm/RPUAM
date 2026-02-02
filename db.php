<?php
// เชื่อมต่อฐานข้อมูล rpa_am
$conn = mysqli_connect('localhost', 'root', '', 'rpa_am');

if (!$conn) {
    die("❌ การเชื่อมต่อฐานข้อมูลล้มเหลว: " . mysqli_connect_error());
}

// ตั้งค่าภาษาไทย
mysqli_set_charset($conn, "utf8");
?>