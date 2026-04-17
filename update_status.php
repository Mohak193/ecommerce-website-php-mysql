<?php
include("db.php");

$order_id=intval($_POST['order_id']);
$status=$_POST['status'];

mysqli_query($conn,"
UPDATE orders
SET status='$status'
WHERE id='$order_id'
");

header("Location: admin_orders.php");
?>