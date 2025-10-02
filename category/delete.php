<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
include '../config.php';

$id = $_GET['id'];
$conn->query("DELETE FROM categories WHERE id=$id");
header("Location: list.php");
exit();
?>
