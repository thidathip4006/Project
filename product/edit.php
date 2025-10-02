<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
include '../config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();

// ดึงประเภทสินค้า
$category_result = $conn->query("SELECT * FROM categories");

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    $sql = "UPDATE products SET name='$name', price='$price', stock='$stock', category_id='$category_id' WHERE id=$id";
    if($conn->query($sql) === TRUE){
        // อัปโหลดรูปใหม่
        if(isset($_FILES['images'])){
            foreach($_FILES['images']['name'] as $key => $val){
                $filename = $_FILES['images']['name'][$key];
                $tmp = $_FILES['images']['tmp_name'][$key];
                $newFile = '../uploads/'.time().'_'.$filename;
                if(move_uploaded_file($tmp, $newFile)){
                    $conn->query("INSERT INTO product_images (product_id, image) VALUES ($id, '".basename($newFile)."')");
                }
            }
        }

        header("Location: list.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขสินค้า - Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>แก้ไขสินค้า</h2>
<form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>ชื่อสินค้า</label>
        <input type="text" name="name" class="form-control" value="<?php echo $product['name']; ?>" required>
    </div>
    <div class="mb-3">
        <label>ราคา</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
    </div>
    <div class="mb-3">
        <label>สต็อก</label>
        <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" required>
    </div>
    <div class="mb-3">
        <label>ประเภทสินค้า</label>
        <
