<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");
include '../../config.php';

$id = $_GET['id'] ?? 0;
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
$categories = $conn->query("SELECT * FROM categories");
$images = $conn->query("SELECT * FROM product_images WHERE product_id=$id");

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    $conn->query("UPDATE products SET name='$name', price='$price', stock='$stock', category_id='$category_id' WHERE id=$id");

    // อัปโหลดเพิ่ม
    if(!empty($_FILES['images']['name'][0])){
        foreach($_FILES['images']['tmp_name'] as $k=>$tmp){
            $original = $_FILES['images']['name'][$k];
            $ext = pathinfo($original, PATHINFO_EXTENSION);
            $filename = time().rand(1000,9999).".".$ext;
            $upload = "../../uploads/products/".$filename;

            if(move_uploaded_file($tmp, $upload)){
                $conn->query("INSERT INTO product_images (product_id, image) VALUES ($id,'$filename')");
            }
        }
    }

    header("Location: detail.php?id=$id");
    exit();
}

// ลบรูป
if(isset($_GET['delete_image'])){
    $img_id = $_GET['delete_image'];
    $img = $conn->query("SELECT * FROM product_images WHERE id=$img_id")->fetch_assoc();
    if($img){
        unlink("../../uploads/products/".$img['image']);
        $conn->query("DELETE FROM product_images WHERE id=$img_id");
    }
    header("Location: edit.php?id=$id");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขสินค้า</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>แก้ไขสินค้า</h2>
    <a href="list.php" class="btn btn-secondary mb-3">กลับ</a>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>ชื่อสินค้า</label>
            <input type="text" name="name" value="<?php echo $product['name']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ราคา</label>
            <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>สต็อก</label>
            <input type="number" name="stock" value="<?php echo $product['stock']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ประเภทสินค้า</label>
            <select name="category_id" class="form-control" required>
                <?php while($c = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $c['id']; ?>" <?php if($c['id']==$product['category_id']) echo "selected"; ?>>
                        <?php echo $c['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>เพิ่มรูปสินค้าใหม่ (เลือกได้หลายรูป)</label>
            <input type="file" name="images[]" multiple class="form-control" accept="image/*">
        </div>

        <h5>รูปที่มีอยู่:</h5>
        <div class="row">
            <?php while($img = $images->fetch_assoc()): ?>
                <div class="col-md-3 mb-3 text-center">
                    <img src="../../uploads/products/<?php echo $img['image']; ?>" class="img-fluid border rounded">
                    <a href="edit.php?id=<?php echo $id; ?>&delete_image=<?php echo $img['id']; ?>" 
                       onclick="return confirm('ลบรูปนี้?')" class="btn btn-sm btn-danger mt-2">ลบ</a>
                </div>
            <?php endwhile; ?>
        </div>

        <button type="submit" name="update" class="btn btn-success">อัปเดต</button>
    </form>
</div>
</body>
</html>
