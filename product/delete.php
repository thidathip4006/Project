<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
include '../config.php';

$id = $_GET['id'];

// ลบไฟล์รูปทั้งหมด
$res = $conn->query("SELECT * FROM product_images WHERE product_id=$id");
while($img = $res->fetch_assoc()){
    $file = '../uploads/'.$img['image'];
    if(file_exists($file)) unlink($file);
}

// ลบสินค้า (รูปใน DB จะลบอัตโนมัติด้วย foreign key)
$conn->query("DELETE FROM products WHERE id=$id");
header("Location: list.php");
exit();
?>
