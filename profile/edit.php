<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");
include '../config.php';

$id = $_SESSION['user_id'];
$user_res = $conn->query("SELECT * FROM users WHERE id=$id");
$user = $user_res->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    if(!empty($password)){
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET name='$name', email='$email', phone='$phone', password='$pass_hash' WHERE id=$id");
    } else {
        $conn->query("UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id=$id");
    }
    header("Location: edit.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>แก้ไขโปรไฟล์ - Project</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>แก้ไขโปรไฟล์</h2>
<form method="post">
    <div class="mb-3">
        <label>ชื่อ</label>
        <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
    </div>
    <div class="mb-3">
        <label>โทรศัพท์</label>
        <input type="text" name="phone" class="form-control" value="<?php echo $user['phone']; ?>" required>
    </div>
    <div class="mb-3">
        <label>รหัสผ่านใหม่ (ถ้าไม่เปลี่ยนเว้นว่างไว้)</label>
        <input type="password" name="password" class="form-control">
    </div>
    <button type="submit" name="update" class="btn btn-success">บันทึก</button>
</form>

<a href="../dashboard.php" class="btn btn-secondary mt-3">กลับหน้า Dashboard</a>
</body>
</html>
