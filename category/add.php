<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
include '../config.php';

if(isset($_POST['save'])){
    $name = $_POST['name'];
    $conn->query("INSERT INTO categories (name) VALUES ('$name')");
    header("Location: list.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มประเภทสินค้า - Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>เพิ่มประเภทสินค้า</h2>
<form method="post">
    <div class="mb-3">
        <label>ชื่อประเภท</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <button type="submit" name="save" class="btn btn-success">บันทึก</button>
    <a href="list.php" class="btn btn-secondary">ยกเลิก</a>
</form>

</body>
</html>
