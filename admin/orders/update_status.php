<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");
include '../config.php';

if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){
    echo "ไม่อนุญาต"; exit();
}

$id = $_GET['id'] ?? 0;

if(isset($_POST['save'])){
    $status = $_POST['status'];
    $conn->query("UPDATE orders SET status='$status' WHERE id=$id");
    header("Location: list.php");
}

$order = $conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>เปลี่ยนสถานะออเดอร์</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>เปลี่ยนสถานะออเดอร์ #<?php echo $order['id']; ?></h2>

<form method="post">
    <div class="mb-3">
        <label>สถานะ</label>
        <select name="status" class="form-control" required>
            <option value="รอชำระ" <?php if($order['status']=='รอชำระ') echo 'selected'; ?>>รอชำระ</option>
            <option value="ชำระแล้ว" <?php if($order['status']=='ชำระแล้ว') echo 'selected'; ?>>ชำระแล้ว</option>
            <option value="กำลังจัดส่ง" <?php if($order['status']=='กำลังจัดส่ง') echo 'selected'; ?>>กำลังจัดส่ง</option>
            <option value="ส่งเรียบร้อย" <?php if($order['status']=='ส่งเรียบร้อย') echo 'selected'; ?>>ส่งเรียบร้อย</option>
        </select>
    </div>
    <button type="submit" name="save" class="btn btn-success">บันทึก</button>
    <a href="list.php" class="btn btn-secondary">ยกเลิก</a>
</form>

</body>
</html>
