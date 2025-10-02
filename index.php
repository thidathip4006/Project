<?php
session_start();
include 'config.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE username='$username'");
    if($res->num_rows > 0){
        $user = $res->fetch_assoc();
        if($password === $user['password']){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['fullname'] = $user['fullname'];

            if($user['role'] == 'admin' || $user['role'] == 'emp'){
                header("Location: dashboard.php");
            } else {
                header("Location: profile/edit.php");
            }
            exit();
        } else {
            $error = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $error = "ไม่พบผู้ใช้งาน";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Login - Zaisuay Project</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
    height: 100vh;
}
.card-login {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
.btn-login {
    background: #007bff;
    color: #fff;
    transition: 0.3s;
}
.btn-login:hover {
    background: #0056b3;
    color: #fff;
}
</style>
</head>
<body class="d-flex justify-content-center align-items-center">

<div class="card card-login p-4" style="width: 360px;">
    <h3 class="text-center mb-4">เข้าสู่ระบบ Zaisuay</h3>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" placeholder="กรอกชื่อผู้ใช้งาน" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="กรอกรหัสผ่าน" required>
        </div>
        <button type="submit" name="login" class="btn btn-login w-100">เข้าสู่ระบบ</button>
    </form>

    <div class="mt-3 text-center">
        <small>ไม่มีบัญชี? ติดต่อผู้ดูแลระบบ</small>
    </div>
</div>

</body>
</html>
