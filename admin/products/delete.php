<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");
include '../../config.php';
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){ echo "ไม่อนุญาต"; exit(); }

$id = $_GET['id'] ?? 0;
if($id){
    // ลบรูปสินค้าในโฟลเดอร์ก่อน
    $res = $conn->query("SELECT image FROM product_images WHERE product_id=$id");
    while($row = $res->fetch_assoc()){
        $file = "../../uploads/products/".$row['image'];
        if(file_exists($file)) unlink($file);
    }

    // ลบสินค้าและรูปภาพ (cascade)
    $conn->query("DELETE FROM products WHERE id=$id");
}
header("Location: list.php");
exit();
