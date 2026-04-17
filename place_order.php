<?php
session_start();
include("db.php");

$user_id = $_SESSION['user_id'];
$total = 0;

foreach($_SESSION['cart'] as $pid) {
    $q = mysqli_query($conn,"SELECT price FROM products WHERE id=$pid");
    $p = mysqli_fetch_assoc($q);
    $total += $p['price'];
}

mysqli_query($conn,"INSERT INTO orders (user_id,total_amount) VALUES ($user_id,$total)");
$order_id = mysqli_insert_id($conn);

foreach($_SESSION['cart'] as $pid) {
    mysqli_query($conn,"
        INSERT INTO order_items (order_id,product_id,quantity,price)
        SELECT $order_id,id,1,price FROM products WHERE id=$pid
    ");
}

unset($_SESSION['cart']);
header("Location: my_orders.php");
