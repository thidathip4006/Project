<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");

include '../../config.php';

// ตรวจสอบ role
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){
    echo "ไม่อนุญาต"; exit();
}

$id = $_GET['id'] ?? 0;

if($id){
    // ลบลูกค้า
    $sql = "DELETE FROM users WHERE id=$id AND role='user'";
    if($conn->query($sql) === TRUE){
        header("Location: list.php");
        exit();
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
} else {
    echo "ไม่พบลูกค้าที่ต้องการลบ";
}
?>
