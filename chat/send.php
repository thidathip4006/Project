<?php
session_start();
if(!isset($_SESSION['user_id'])) exit();
include '../config.php';

$sender_id = $_SESSION['user_id'];
$receiver_id = $_POST['receiver_id'];
$message = $conn->real_escape_string($_POST['message'] ?? '');

$image_name = NULL;
if(isset($_FILES['image']) && $_FILES['image']['error']==0){
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $image_name = 'chat_'.time().'_'.rand(1000,9999).'.'.$ext;
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$image_name);
}

$conn->query("INSERT INTO chats (sender_id, receiver_id, message, image, status) 
              VALUES ($sender_id, $receiver_id, '$message', ".($image_name?"'$image_name'":"NULL").",0)");
?>
