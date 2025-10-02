<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
include '../config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM categories WHERE id=$id");
$category = $result->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $conn->query("UPDATE categories SET name='$name' WHERE id=$id");
    header("Location: list.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขประเภทสินค้า - Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>แก้ไขประเภทสินค้า</h2>
<form method="post">
    <div class="mb-3">
        <label>ชื่อประเภท</label>
        <input type="text" name="name" class="form-control" value="<?php echo $category['name']; ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-primary">บันทึก</button>
    <a href="list.php" class="btn btn-secondary">ยกเลิก</a>
</form>

</body>
</html>
