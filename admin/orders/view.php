<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");
include '../config.php';

if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){
    echo "ไม่อนุญาต"; exit();
}

$id = $_GET['id'] ?? 0;

// ดึงข้อมูลออเดอร์
$order = $conn->query("
    SELECT o.*, u.fullname, u.email, u.phone, a.address_line
    FROM orders o
    LEFT JOIN users u ON o.user_id=u.id
    LEFT JOIN addresses a ON o.address_id=a.id
    WHERE o.id=$id
")->fetch_assoc();

// ดึงสินค้าที่สั่ง
$items_res = $conn->query("
    SELECT oi.*, p.name
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id=p.id
    WHERE oi.order_id=$id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>รายละเอียดออเดอร์</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>รายละเอียดออเดอร์ #<?php echo $order['id']; ?></h2>

<h4>ลูกค้า</h4>
<p>
ชื่อ: <?php echo $order['fullname']; ?><br>
Email: <?php echo $order['email']; ?><br>
Phone: <?php echo $order['phone']; ?><br>
ที่อยู่จัดส่ง: <?php echo $order['address_line']; ?>
</p>

<h4>สินค้า</h4>
<table class="table table-bordered">
<thead class="table-light">
<tr>
<th>สินค้า</th>
<th>จำนวน</th>
<th>ราคา</th>
<th>รวม</th>
</tr>
</thead>
<tbody>
<?php while($item=$items_res->fetch_assoc()): ?>
<tr>
<td><?php echo $item['name']; ?></td>
<td><?php echo $item['quantity']; ?></td>
<td><?php echo number_format($item['price'],2); ?></td>
<td><?php echo number_format($item['price']*$item['quantity'],2); ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<p><strong>ยอดรวมทั้งหมด:</strong> <?php echo number_format($order['total'],2); ?></p>

<a href="list.php" class="btn btn-secondary mt-3">กลับ</a>

</body>
</html>
