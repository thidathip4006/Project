<?php
// config.php - ตั้งค่าการเชื่อมต่อฐานข้อมูล

$servername = "localhost";  // หรือ IP ของเซิร์ฟเวอร์
$username = "root";         // user MySQL ของคุณ
$password = "Mbs12345";             // รหัสผ่าน MySQL (ถ้าไม่มีปล่อยว่าง)
$dbname = "zaisuay";        // ชื่อฐานข้อมูลของโปรเจกต์

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตั้ง charset เป็น utf8 เพื่อรองรับภาษาไทย
$conn->set_charset("utf8");
?>
