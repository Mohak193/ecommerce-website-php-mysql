<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(!isset($_POST['order_item_id'])){
        header("Location: my_orders.php");
        exit();
    }

    $order_item_id = intval($_POST['order_item_id']);
    $reason = isset($_POST['reason']) 
        ? mysqli_real_escape_string($conn, $_POST['reason']) 
        : "No reason provided";

} else {

    if(!isset($_GET['order_item_id'])){
        header("Location: my_orders.php");
        exit();
    }

    $order_item_id = intval($_GET['order_item_id']);
    $reason = "No reason provided";
}

mysqli_query($conn,"
INSERT INTO returns (order_item_id, user_id, reason, status)
VALUES ('$order_item_id', '$user_id', '$reason', 'Requested')
");

mysqli_query($conn,"
UPDATE orders 
SET status='Return Requested'
WHERE id=$order_item_id
");

header("Location: my_orders.php");
exit();
?>