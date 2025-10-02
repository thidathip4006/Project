<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");
include '../config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ออเดอร์ - Project</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>รายการออเดอร์</h2>

<table class="table table-striped">
<thead>
<tr>
<th>ID</th>
<th>ลูกค้า</th>
<th>ที่อยู่จัดส่ง</th>
<th>รวมราคา</th>
<th>สถานะ</th>
<th>วันที่สร้าง</th>
<th>การจัดการ</th>
</tr>
</thead>
<tbody>
<?php
$sql = "SELECT orders.*, customers.name as customer_name, customer_addresses.address as addr
        FROM orders 
        LEFT JOIN customers ON orders.customer_id = customers.id
        LEFT JOIN customer_addresses ON orders.address_id = customer_addresses.id
        ORDER BY orders.created_at DESC";
$result = $conn->query($sql);

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['customer_name']."</td>
            <td>".$row['addr']."</td>
            <td>".$row['total']."</td>
            <td>".$row['status']."</td>
            <td>".$row['created_at']."</td>
            <td>
                <a href='view.php?id=".$row['id']."' class='btn btn-primary btn-sm'>ดูรายละเอียด</a>
                <a href='update_status.php?id=".$row['id']."' class='btn btn-secondary btn-sm'>อัพเดตสถานะ</a>
            </td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='7'>ไม่มีออเดอร์</td></tr>";
}
?>
</tbody>
</table>

<a href="../dashboard.php" class="btn btn-secondary">กลับหน้า Dashboard</a>
</body>
</html>
