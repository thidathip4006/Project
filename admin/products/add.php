<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");
include '../../config.php';
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){ echo "ไม่อนุญาต"; exit(); }

// ดึงประเภทสินค้า
$category_result = $conn->query("SELECT * FROM categories");

// เพิ่มสินค้า
if(isset($_POST['save'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    // เพิ่มสินค้า
    if($conn->query("INSERT INTO products (name, price, stock, category_id) VALUES ('$name','$price','$stock','$category_id')")){
        $product_id = $conn->insert_id;

        // อัปโหลดรูปหลายรูป
        if(!empty($_FILES['images']['name'][0])){
            foreach($_FILES['images']['tmp_name'] as $k=>$tmp){
                $original_name = $_FILES['images']['name'][$k];
                $ext = pathinfo($original_name, PATHINFO_EXTENSION);
                $filename = time().rand(1000,9999).".".$ext;
                $upload_path = "../../uploads/products/".$filename;

                if(move_uploaded_file($tmp, $upload_path)){
                    $conn->query("INSERT INTO product_images (product_id, image) VALUES ($product_id, '$filename')");
                }
            }
        }

        header("Location: list.php");
        exit();
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มสินค้า</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
<h2>เพิ่มสินค้า</h2>
<a href="list.php" class="btn btn-secondary mb-3">กลับ</a>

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
        <select name="category_id" class="form-control" required>
            <option value="">--เลือกประเภท--</option>
            <?php while($c=$category_result->fetch_assoc()): ?>
                <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>รูปสินค้า (เลือกได้หลายรูป)</label>
        <input type="file" name="images[]" multiple class="form-control" accept="image/*">
    </div>
    <button type="submit" name="save" class="btn btn-success">บันทึก</button>
</form>
</div>
</body>
</html>
