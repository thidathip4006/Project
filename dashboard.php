<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");

$role = $_SESSION['role'];
$fullname = $_SESSION['fullname'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Dashboard - Project</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { overflow-x: hidden; }
#sidebar {
    position: fixed;
    top: 0; left: -250px;
    width: 250px; height: 100%;
    background: #343a40; color: white;
    transition: left 0.3s ease; z-index: 999;
    padding-top: 60px;
}
#sidebar.active { left: 0; }
#sidebar a { display: block; color: white; padding: 10px 20px; text-decoration: none; }
#sidebar a:hover { background: #495057; }
#overlay {
    position: fixed; display: none;
    top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.5); z-index: 998;
}
.navbar-right {
    position: absolute;
    right: 20px;
    display: flex;
    gap: 10px;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <button class="btn btn-outline-light" id="menu-toggle">&#9776;</button>
        <span class="navbar-brand ms-3"></span>
        <div class="navbar-right">
            <a href="../profile/edit.php" class="btn btn-outline-light btn-sm">โปรไฟล์</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">ออกระบบ</a>
        </div>
    </div>
</nav>

<!-- Slide-out Sidebar -->
<div id="sidebar">
    <a href="dashboard.php">Dashboard</a>
    <a href="admin/products/list.php">จัดการสินค้า</a>
    <a href="admin/categories/list.php">ประเภทสินค้า</a>
    <a href="admin/customers/list.php">ลูกค้า</a>
    <a href="admin/orders/list.php">ออเดอร์</a>
</div>

<!-- Overlay -->
<div id="overlay"></div>

<!-- Main Content -->
<div class="container" style="margin-top:80px;">
    <h2>ยินดีต้อนรับ, <?php echo $fullname; ?>!</h2>
    <p>พื้นที่ตรงนี้ใช้แสดงกราฟ รายได้ หรือสถิติอื่น ๆ ของร้าน</p>
    <div style="height:400px; border:2px dashed #ccc; display:flex; align-items:center; justify-content:center;">
        พื้นที่แสดงสถิติ / กราฟ
    </div>
</div>

<script>
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
document.getElementById('menu-toggle').addEventListener('click', ()=>{
    sidebar.classList.add('active');
    overlay.style.display='block';
});
overlay.addEventListener('click', ()=>{
    sidebar.classList.remove('active');
    overlay.style.display='none';
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
