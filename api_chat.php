<?php
session_start();
include('db.php');
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$my_id = $_SESSION['user_id'];
$action = isset($_POST['action']) ? $_POST['action'] : '';

// 🔥 รับค่า partner_id (รหัสคู่สนทนา) ค่าเดียวจบ
$partner_id = 0;
if (isset($_POST['partner_id'])) { 
    $partner_id = mysqli_real_escape_string($conn, $_POST['partner_id']); 
}

// ถ้าไม่มีคู่สนทนา ให้จบการทำงาน
if ($partner_id == 0) { 
    echo json_encode([]); 
    exit; 
}

// --- 1. ดึงข้อความ (FETCH) ---
if ($action == 'fetch') {
    // ดึงข้อความระหว่าง "ฉัน" กับ "เขา"
    $sql = "SELECT * FROM chats 
            WHERE (sender_id = '$my_id' AND receiver_id = '$partner_id') 
            OR (sender_id = '$partner_id' AND receiver_id = '$my_id') 
            ORDER BY timestamp ASC";
            
    $query = mysqli_query($conn, $sql);
    $messages = [];

    while ($row = mysqli_fetch_assoc($query)) {
        // กำหนดฝั่ง (ฉันส่ง = msg-me / เขาส่ง = msg-other)
        $class = ($row['sender_id'] == $my_id) ? 'msg-me' : 'msg-other';
        
        $messages[] = [
            'msg' => $row['message'],
            'class' => $class,
            'time' => date('H:i', strtotime($row['timestamp']))
        ];
    }
    echo json_encode($messages);
}

// --- 2. ส่งข้อความ (SEND) ---
elseif ($action == 'send') {
    $message = isset($_POST['message']) ? mysqli_real_escape_string($conn, $_POST['message']) : '';

    if (!empty($message)) {
        $sql = "INSERT INTO chats (sender_id, receiver_id, message) VALUES ('$my_id', '$partner_id', '$message')";
        if(mysqli_query($conn, $sql)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
        }
    }
}
?>