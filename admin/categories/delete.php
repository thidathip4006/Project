<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");
include '../../config.php';
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){ echo "ไม่อนุญาต"; exit(); }

$id = $_GET['id'] ?? 0;
if($id){
    // ก่อนลบ ตรวจสอบว่ามีสินค้าผูกกับ category หรือไม่
    $check = $conn->query("SELECT * FROM products WHERE category_id=$id");
    if($check->num_rows == 0){
        $conn->query("DELETE FROM categories WHERE id=$id");
    } else {
        echo "<script>alert('ไม่สามารถลบประเภทที่มีสินค้าอยู่');window.location='list.php';</script>";
        exit();
    }
}
header("Location: list.php"); exit();
