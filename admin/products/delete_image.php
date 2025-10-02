<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");
include '../../config.php';

// ตรวจสอบ role
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){
    echo "ไม่อนุญาต"; 
    exit();
}

$id = $_GET['id'] ?? 0;
$product_id = $_GET['product_id'] ?? 0;

if($id){
    // ดึงชื่อไฟล์ก่อนลบ
    $res = $conn->query("SELECT image FROM product_images WHERE id=$id");
    if($res->num_rows > 0){
        $row = $res->fetch_assoc();
        $file = "../../uploads/products/".$row['image'];
        if(file_exists($file)) unlink($file); // ลบไฟล์จริง
    }

    // ลบจากฐานข้อมูล
    $conn->query("DELETE FROM product_images WHERE id=$id");
}

// กลับไปหน้าแก้ไขสินค้า
header("Location: edit.php?id=$product_id");
exit();
