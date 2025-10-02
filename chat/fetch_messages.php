<?php
session_start();
if(!isset($_SESSION['user_id'])) exit();
include '../config.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$support_id = ($role=='user') ? 1 : ($_GET['client_id'] ?? 0);

$res = $conn->query("SELECT * FROM chats WHERE 
    (sender_id=$user_id AND receiver_id=$support_id) OR 
    (sender_id=$support_id AND receiver_id=$user_id) 
    ORDER BY created_at ASC");

$messages_html = '';
$new_count = 0;
while($m = $res->fetch_assoc()){
    $class = ($m['sender_id']==$user_id)?'client':'support';
    $messages_html .= '<div class="msg '.$class.'"><strong>'.$m['sender_id']==$user_id?'คุณ':'ฝ่ายสนับสนุน'.':</strong> '.$m['message'];
    if($m['image']) $messages_html .= '<br><img src="uploads/'.$m['image'].'">';
    $messages_html .= '</div>';

    // นับข้อความใหม่ที่ผู้ใช้ยังไม่เห็น
    if($m['receiver_id']==$user_id && $m['status']==0) $new_count++;
}

// mark as seen
$conn->query("UPDATE chats SET status=1 WHERE receiver_id=$user_id AND status=0");

echo json_encode(['messages_html'=>$messages_html,'new_count'=>$new_count]);
?>
