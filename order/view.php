<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");
include '../config.php';

$id = $_GET['id'];

// ดึงออเดอร์
$order_res = $conn->query("SELECT orders.*, customers.name as customer_name, customer_addresses.address as addr, customer_addresses.city, customer_addresses.postal_code
                           FROM orders 
                           LEFT JOIN customers ON orders.customer_id = customers.id
                           LEFT JOIN customer_addresses ON orders.address_id = customer_addresses.id
                           WHERE orders.id=$id");
$order = $order_res->fetch_assoc();

// ดึงรายการสินค้าในออเดอร์
$items_res = $conn->query("SELECT order_items.*, products.name as product_name
                           FROM order_items 
                           LEFT JOIN products ON order_items.product_id = products.id
                           WHERE order_items.order_id=$id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>รายละเอียดออเดอร์ - Project</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>รายละเอียดออเดอร์ #<?php echo $order['id']; ?></h2>

<p><strong>ลูกค้า:</strong> <?php echo $order['customer_name']; ?></p>
<p><strong>ที่อยู่จัดส่ง:</strong> <?php echo $order['addr'].", ".$order['city']." ,".$order['postal_code']; ?></p>
<p><strong>สถานะ:</strong> <?php echo $order['status']; ?></p>
<p><strong>วันที่สร้าง:</strong> <?php echo $order['created_at']; ?></p>

<h4>รายการสินค้า</h4>
<table class="table table-bordered">
<thead>
<tr>
<th>สินค้า</th>
<th>จำนวน</th>
<th>ราคา/ชิ้น</th>
<th>รวม</th>
</tr>
</thead>
<tbody>
<?php
$total = 0;
while($item = $items_res->fetch_assoc()){
    $subtotal = $item['quantity'] * $item['price'];
    $total += $subtotal;
    echo "<tr>
        <td>".$item['product_name']."</td>
        <td>".$item['quantity']."</td>
        <td>".$item['price']."</td>
        <td>".$subtotal."</td>
    </tr>";
}
?>
<tr>
<td colspan="3" class="text-end"><strong>รวมทั้งหมด</strong></td>
<td><?php echo $total; ?></td>
</tr>
</tbody>
</table>

<a href="list.php" class="btn btn-secondary">กลับรายการออเดอร์</a>
</body>
</html>
