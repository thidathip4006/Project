<?php
include '../config.php';

$id = $_GET['id'];

// ดึงชื่อไฟล์ก่อนลบ
$res = $conn->query("SELECT * FROM product_images WHERE id=$id");
$img = $res->fetch_assoc();
if($img){
    $file = '../uploads/'.$img['image'];
    if(file_exists($file)) unlink($file);
}

// ลบจาก DB
$conn->query("DELETE FROM product_images WHERE id=$id");
header("Location: edit.php?id=".$img['product_id']);
exit();
?>
