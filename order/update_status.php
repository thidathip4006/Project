<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");
include '../config.php';

$id = $_GET['id'];

if(isset($_POST['update'])){
    $status = $_POST['status'];
    $conn->query("UPDATE orders SET status='$status' WHERE id=$id");
    header("Location: list.php");
    exit();
}

// ดึงออเดอร์
$order_res = $conn->query("SELECT * FROM orders WHERE id=$id");
$order = $order_res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>อัพเดตสถานะออเดอร์ - Project</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>อัพเดตสถานะออเดอร์ #<?php echo $order['id']; ?></h2>
<form method="post">
    <div class="mb-3">
        <label>สถานะ</label>
        <select name="status" class="form-control" required>
            <option value="รอดำเนินการ" <?php if($order['status']=='รอดำเนินการ') echo 'selected'; ?>>รอดำเนินการ</option>
            <option value="กำลังจัดส่ง" <?php if($order['status']=='กำลังจัดส่ง') echo 'selected'; ?>>กำลังจัดส่ง</option>
            <option value="จัดส่งแล้ว" <?php if($order['status']=='จัดส่งแล้ว') echo 'selected'; ?>>จัดส่งแล้ว</option>
            <option value="ยกเลิก" <?php if($order['status']=='ยกเลิก') echo 'selected'; ?>>ยกเลิก</option>
        </select>
    </div>
    <button type="submit" name="update" class="btn btn-primary">บันทึก</button>
    <a href="list.php" class="btn btn-secondary">ยกเลิก</a>
</form>

</body>
</html>
