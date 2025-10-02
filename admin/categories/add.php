<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");
include '../../config.php';
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){ echo "ไม่อนุญาต"; exit(); }

if(isset($_POST['save'])){
    $name = $_POST['name'];
    if($conn->query("INSERT INTO categories (name) VALUES ('$name')")){
        header("Location: list.php"); exit();
    } else {
        $error = $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มประเภทสินค้า</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>เพิ่มประเภทสินค้า</h2>
    <a href="list.php" class="btn btn-secondary mb-3">กลับ</a>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="post">
        <div class="mb-3">
            <label>ชื่อประเภท</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <button type="submit" name="save" class="btn btn-success">บันทึก</button>
    </form>
</div>
</body>
</html>
