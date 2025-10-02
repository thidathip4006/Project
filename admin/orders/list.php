<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");
include '../config.php';

if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){
    echo "ไม่อนุญาต"; exit();
}

// ดึงออเดอร์ทั้งหมด
$res = $conn->query("
    SELECT o.*, u.fullname, a.address_line
    FROM orders o
    LEFT JOIN users u ON o.user_id=u.id
    LEFT JOIN addresses a ON o.address_id=a.id
    ORDER BY o.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>รายการออเดอร์ - Project</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>รายการออเดอร์</h2>

<table class="table table-bordered mt-3">
<thead class="table-light">
<tr>
<th>ID</th>
<th>ลูกค้า</th>
<th>ที่อยู่จัดส่ง</th>
<th>ยอดรวม</th>
<th>สถานะ</th>
<th>จัดการ</th>
</tr>
</thead>
<tbody>
<?php while($o=$res->fetch_assoc()): ?>
<tr>
<td><?php echo $o['id']; ?></td>
<td><?php echo $o['fullname']; ?></td>
<td><?php echo $o['address_line']; ?></td>
<td><?php echo number_format($o['total'],2); ?></td>
<td><?php echo $o['status']; ?></td>
<td>
<a href="view.php?id=<?php echo $o['id']; ?>" class="btn btn-primary btn-sm">ดูรายละเอียด</a>
<a href="update_status.php?id=<?php echo $o['id']; ?>" class="btn btn-warning btn-sm">เปลี่ยนสถานะ</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<a href="../dashboard.php" class="btn btn-secondary mt-3">กลับหน้า Dashboard</a>

</body>
</html>
