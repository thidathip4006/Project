<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");
include '../../config.php';
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){ echo "ไม่อนุญาต"; exit(); }

$id = $_GET['id'] ?? 0;
$res = $conn->query("SELECT * FROM categories WHERE id=$id");
if($res->num_rows == 0){ echo "ไม่พบประเภท"; exit(); }
$category = $res->fetch_assoc();

if(isset($_POST['save'])){
    $name = $_POST['name'];
    $conn->query("UPDATE categories SET name='$name' WHERE id=$id");
    header("Location: list.php"); exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขประเภทสินค้า</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>แก้ไขประเภทสินค้า</h2>
    <a href="list.php" class="btn btn-secondary mb-3">กลับ</a>

    <form method="post">
        <div class="mb-3">
            <label>ชื่อประเภท</label>
            <input type="text" name="name" class="form-control" required value="<?php echo $category['name']; ?>">
        </div>
        <button type="submit" name="save" class="btn btn-success">บันทึก</button>
    </form>
</div>
</body>
</html>
