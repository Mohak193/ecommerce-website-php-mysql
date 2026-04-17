<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_POST['product_id']);
$rating = intval($_POST['rating']);
$review = mysqli_real_escape_string($conn, $_POST['review']);

$query = "INSERT INTO reviews (product_id,user_id,rating,review)
VALUES ('$product_id','$user_id','$rating','$review')";

mysqli_query($conn,$query);

header("Location: product.php?id=".$product_id);
?>