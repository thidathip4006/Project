<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../../index.php");
include '../../config.php';

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
$images_res = $conn->query("SELECT * FROM product_images WHERE product_id=$id");
$images = [];
while($row=$images_res->fetch_assoc()) $images[]=$row['image'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายละเอียดสินค้า</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.carousel-item img {
    max-height: 400px;
    max-width: 100%;
    object-fit: contain;
    background: #fff;
    border-radius: 12px;
}
</style>
</head>
<body class="p-4 bg-light">
<div class="container">
    <div class="card shadow-lg p-4">
        <h2 class="mb-3 text-primary"><?php echo $product['name'];?></h2>
        <h4 class="text-success">ราคา: <?php echo number_format($product['price'],2);?> บาท</h4>
        <h5 class="mb-4">สต็อก: <?php echo $product['stock'];?></h5>

        <?php if(count($images)): ?>
        <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner text-center">
                <?php foreach($images as $k=>$img): ?>
                <div class="carousel-item <?php if($k==0) echo 'active'; ?>">
                    <img src="../../uploads/products/<?php echo $img;?>" class="d-block mx-auto">
                </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
            </button>
        </div>
        <?php endif; ?>

        <a href="list.php" class="btn btn-secondary mt-4">กลับ</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
