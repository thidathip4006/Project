<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");

include '../../config.php';

// ตรวจสอบ role
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){
    echo "ไม่อนุญาต"; exit();
}

// ดึงข้อมูลลูกค้า
$res = $conn->query("SELECT * FROM users WHERE role='user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จัดการลูกค้า - Zaisuay</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.table-hover tbody tr:hover { background-color: #e9ecef; }
</style>
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4">ระบบจัดการลูกค้า</h2>
    <a href="../../dashboard.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> กลับ Dashboard</a>
    <a href="edit.php" class="btn btn-success mb-3"><i class="bi bi-plus-circle"></i> เพิ่มลูกค้า</a>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>ชื่อผู้ใช้งาน</th>
                <th>Fullname</th>
                <th>Email</th>
                <th>Phone</th>
                <th>สร้างเมื่อ</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php if($res->num_rows > 0): ?>
                <?php while($user = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo $user['username']; ?></td>
                        <td><?php echo $user['fullname']; ?></td>
                        <td><?php echo $user['email'] ?? '-'; ?></td>
                        <td><?php echo $user['phone'] ?? '-'; ?></td>
                        <td><?php echo $user['created_at']; ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>
                            <a href="delete.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการลบ?');"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">ไม่มีข้อมูลลูกค้า</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
