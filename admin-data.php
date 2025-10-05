<?php
include 'conn.php';
$name = $_POST['product_name'];
$description = mysqli_real_escape_string($conn,$_POST['product_discription']);
$color = $_POST['product_color'];
$price = $_POST['product_price'];
$dprice = $_POST['product_dprice'];
$img = $_FILES['file']['name'];
$tmpimg = $_FILES['file']['tmp_name'];
move_uploaded_file($tmpimg, "./product_imgs/" . $img); 
$send = "INSERT INTO `products`(`name`, `description`, `color`, `image`, `price`, `dprice`) VALUES ('$name','$description','$color','$img',$price,$dprice)";
mysqli_query($conn, $send);
header('location:admin.php');
?>