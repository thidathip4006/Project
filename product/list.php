<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
include '../config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products - Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>สินค้า</h2>
<a href="add.php" class="btn btn-success mb-3">เพิ่มสินค้า</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>ชื่อสินค้า</th>
            <th>ราคา</th>
            <th>สต็อก</th>
            <th>ประเภท</th>
            <th>รูปภาพ</th>
            <th>การจัดการ</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT products.*, categories.name as category_name 
                FROM products LEFT JOIN categories ON products.category_id = categories.id";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['price']."</td>
                    <td>".$row['stock']."</td>
                    <td>".$row['category_name']."</td>
                    <td>";
                
                // แสดงรูปทั้งหมด
                $img_res = $conn->query("SELECT * FROM product_images WHERE product_id=".$row['id']);
                while($img = $img_res->fetch_assoc()){
                    echo "<img src='../uploads/".$img['image']."' width='50' style='margin-right:5px'>";
                }

                echo "</td>
                    <td>
                        <a href='edit.php?id=".$row['id']."' class='btn btn-primary btn-sm'>แก้ไข</a>
                        <a href='delete.php?id=".$row['id']."' class='btn btn-danger btn-sm' onclick='return confirm(\"ยืนยันการลบ?\")'>ลบ</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>ไม่มีสินค้า</td></tr>";
        }
        ?>
    </tbody>
</table>

<a href="../dashboard.php" class="btn btn-secondary">กลับหน้า Dashboard</a>

</body>
</html>
