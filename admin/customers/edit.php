<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");

include '../../config.php';

// ตรวจสอบ role
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'emp'){
    echo "ไม่อนุญาต"; exit();
}

$id = $_GET['id'] ?? 0;
$error = "";

// ถ้าเป็นแก้ไข ดึงข้อมูลเดิม
if($id){
    $res = $conn->query("SELECT * FROM users WHERE id=$id AND role='user'");
    if($res->num_rows > 0){
        $user = $res->fetch_assoc();
    } else {
        $error = "ไม่พบลูกค้าที่ต้องการแก้ไข";
    }
}

// บันทึกข้อมูล
if(isset($_POST['save'])){
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    if($id){ 
        // อัพเดต
        $sql = "UPDATE users SET 
                    username='$username',
                    fullname='$fullname',
                    email='$email',
                    phone='$phone'
                    ".($password ? ", password='$password'" : "")."
                WHERE id=$id AND role='user'";
    } else {
        // เพิ่มใหม่
        $sql = "INSERT INTO users (username, fullname, email, phone, password, role, created_at) 
                VALUES ('$username','$fullname','$email','$phone','$password','user',NOW())";
    }

    if($conn->query($sql) === TRUE){
        header("Location: list.php");
        exit();
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title><?php echo $id ? "แก้ไข" : "เพิ่ม"; ?>ลูกค้า - Zaisuay</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.card { border-radius: 15px; box-shadow: 0 6px 15px rgba(0,0,0,0.1); }
</style>
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4"><?php echo $id ? "แก้ไข" : "เพิ่ม"; ?> ลูกค้า</h2>
    <a href="list.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> กลับ</a>

    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card p-4 bg-white">
        <form method="post">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required value="<?php echo $user['username'] ?? ''; ?>">
            </div>
            <div class="mb-3">
                <label>Fullname</label>
                <input type="text" name="fullname" class="form-control" required value="<?php echo $user['fullname'] ?? ''; ?>">
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo $user['email'] ?? ''; ?>">
            </div>
            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?php echo $user['phone'] ?? ''; ?>">
            </div>
            <div class="mb-3">
                <label>Password <?php echo $id ? "(เว้นว่างถ้าไม่เปลี่ยน)" : ""; ?></label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" name="save" class="btn btn-success"><?php echo $id ? "บันทึกการแก้ไข" : "เพิ่มลูกค้า"; ?></button>
        </form>
    </div>
</div>

</body>
</html>
