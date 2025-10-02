<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
include '../config.php';

if(isset($_POST['save'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    // เพิ่มสินค้า
    $sql = "INSERT INTO products (name, price, stock, category_id) VALUES ('$name','$price','$stock','$category_id')";
    if($conn->query($sql) === TRUE){
        $product_id = $conn->insert_id;

        // อัปโหลดรูปหลายไฟล์
        if(isset($_FILES['images'])){
            foreach($_FILES['images']['name'] as $key => $val){
                $filename = $_FILES['images']['name'][$key];
                $tmp = $_FILES['images']['tmp_name'][$key];
                $newFile = '../uploads/'.time().'_'.$filename;
                if(move_uploaded_file($tmp, $newFile)){
                    $conn->query("INSERT INTO product_images (product_id, image) VALUES ($product_id, '".basename($newFile)."')");
                }
            }
        }

        header("Location: list.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

// ดึงประเภทสินค้า
$category_result = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มสินค้า - Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>เพิ่มสินค้า</h2>
<form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>ชื่อสินค้า</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>ราคา</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>สต็อก</label>
        <input type="number" name="stock" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>ประเภทสินค้า</label>
        <select name="category_id" class="form-control">
            <option value="">--เลือกประเภท--</option>
            <?php
            if($category_result->num_rows > 0){
                while($cat = $category_result->fetch_assoc()){
                    echo "<option value='".$cat['id']."'>".$cat['name']."</option>";
                }
            }
            ?>
        </select>
    </div>
    <div class="mb-3">
        <label>รูปสินค้า (เลือกได้หลายรูป)</label>
        <input type="file" name="images[]" class="form-control" multiple>
    </div>
    <button type="submit" name="save" class="btn btn-success">บันทึก</button>
    <a href="list.php" class="btn btn-secondary">ยกเลิก</a>
</form>

</body>
</html>
