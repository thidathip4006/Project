<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");
include '../../config.php';
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){ echo "ไม่อนุญาต"; exit(); }

// ดึงข้อมูลสินค้า + รูปแรก
$res = $conn->query("SELECT p.*, pi.image 
                     FROM products p 
                     LEFT JOIN product_images pi ON p.id=pi.product_id 
                     GROUP BY p.id ORDER BY p.id DESC");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายการสินค้า</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
img.thumb { width:60px; height:60px; object-fit:cover; border-radius:5px; }
</style>
</head>
<body class="p-4">
<div class="container">
<h2>รายการสินค้า</h2>
<a href="add.php" class="btn btn-success mb-3">เพิ่มสินค้า</a>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>รูป</th>
            <th>ชื่อสินค้า</th>
            <th>ราคา</th>
            <th>สต็อก</th>
            <th>จัดการ</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row=$res->fetch_assoc()): ?>
        <tr>
            <td>
                <?php if($row['image']): ?>
                    <img src="../../uploads/products/<?php echo $row['image'];?>" class="thumb">
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?php echo $row['name'];?></td>
            <td><?php echo number_format($row['price'],2);?> บาท</td>
            <td><?php echo $row['stock'];?></td>
            <td>
                <a href="detail.php?id=<?php echo $row['id'];?>" class="btn btn-info btn-sm">รายละเอียด</a>
                <a href="edit.php?id=<?php echo $row['id'];?>" class="btn btn-warning btn-sm">แก้ไข</a>
                <a href="delete.php?id=<?php echo $row['id'];?>" class="btn btn-danger btn-sm" onclick="return confirm('ต้องการลบสินค้านี้หรือไม่?')">ลบ</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>
</body>
</html>
