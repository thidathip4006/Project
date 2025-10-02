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
    <title>ประเภทสินค้า - Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>ประเภทสินค้า</h2>
<a href="add.php" class="btn btn-success mb-3">เพิ่มประเภท</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>ชื่อประเภท</th>
            <th>การจัดการ</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query("SELECT * FROM categories");
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>
                        <a href='edit.php?id=".$row['id']."' class='btn btn-primary btn-sm'>แก้ไข</a>
                        <a href='delete.php?id=".$row['id']."' class='btn btn-danger btn-sm' onclick='return confirm(\"ยืนยันการลบ?\")'>ลบ</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>ไม่มีประเภทสินค้า</td></tr>";
        }
        ?>
    </tbody>
</table>

<a href="../dashboard.php" class="btn btn-secondary">กลับหน้า Dashboard</a>

</body>
</html>
