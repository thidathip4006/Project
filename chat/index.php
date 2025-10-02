<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");
include '../config.php';

$user_id = $_SESSION['user_id'];
$support_id = 1; // admin

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>แชทฝ่ายสนับสนุน</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
.chat-container { max-width:600px; margin:auto; }
.chat-box { height: 400px; overflow-y: scroll; padding: 15px; background-color:#f0f2f5; border-radius:10px; }
.msg { max-width: 60%; margin-bottom:10px; padding:8px 12px; border-radius:20px; word-wrap: break-word; }
.msg.client { margin-left:auto; background-color:#0084ff; color:white; text-align:right; }
.msg.support { margin-right:auto; background-color:#e4e6eb; color:black; text-align:left; }
.msg img { max-width:200px; max-height:200px; border-radius:10px; margin-top:5px; }
.new-notify { color:red; font-weight:bold; margin-left:10px; }
</style>
</head>
<body class="p-4">

<h2>แชทฝ่ายสนับสนุน</h2>
<div class="chat-container">
    <div class="chat-box" id="chat-box"></div>

    <form id="chat-form" class="mt-3 d-flex align-items-center" enctype="multipart/form-data">
        <input type="hidden" name="receiver_id" value="<?php echo $support_id; ?>">
        <input type="text" name="message" class="form-control me-2" placeholder="พิมพ์ข้อความ..." autocomplete="off">
        <input type="file" name="image" class="form-control me-2" style="max-width:80px;">
        <button type="submit" class="btn btn-primary">ส่ง</button>
    </form>
</div>

<script>
// โหลดข้อความและตรวจสอบ notification
function loadMessages(){
    $.get('fetch_messages.php', function(data){
        $('#chat-box').html(data.messages_html);
        $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
        if(data.new_count > 0){
            document.title = '(' + data.new_count + ') ข้อความใหม่!';
        } else {
            document.title = 'แชทฝ่ายสนับสนุน';
        }
    }, 'json');
}

// โหลดครั้งแรก
loadMessages();

// โหลดทุก 2 วินาที
setInterval(loadMessages, 2000);

// ส่งข้อความด้วย AJAX
$('#chat-form').submit(function(e){
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
        url:'send.php',
        type:'POST',
        data: formData,
        contentType:false,
        processData:false,
        success:function(){
            $('input[name=message]').val('');
            $('input[name=image]').val('');
            loadMessages();
        }
    });
});
</script>

</body>
</html>
