<?php
session_start();
include("db.php");

if(!isset($_GET['id'])){
    die("Invalid request");
}

$order_id = intval($_GET['id']);

$query = mysqli_query($conn,"
SELECT orders.*, users.name, users.email, users.address, users.phone
FROM orders
JOIN users ON orders.user_id = users.id
WHERE orders.id = $order_id
");

$order = mysqli_fetch_assoc($query);

if(!$order){
    die("Order not found");
}

/* force download */
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=receipt_order_$order_id.html");

$total = $order['total_amount'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Receipt</title>

<style>

body{
    font-family: Arial;
}

.receipt{
    width:600px;
    margin:auto;
    border:1px solid #333;
    padding:20px;
}

.header{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

td,th{
    padding:10px;
    border-bottom:1px solid #ccc;
}

.total{
    font-size:18px;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="receipt">

<div class="header">
<h2>E-Commerce Store</h2>
<p>Order Receipt</p>
</div>

<h3>Customer Details</h3>

<table>
<tr>
<td><b>Name</b></td>
<td><?php echo $order['name']; ?></td>
</tr>

<tr>
<td><b>Email</b></td>
<td><?php echo $order['email']; ?></td>
</tr>

<tr>
<td><b>Phone</b></td>
<td><?php echo $order['phone']; ?></td>
</tr>

<tr>
<td><b>Address</b></td>
<td><?php echo $order['address']; ?></td>
</tr>
</table>

<br>

<h3>Order Information</h3>

<table>

<tr>
<th>Order ID</th>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
</tr>

<tr>
<td>#<?php echo $order['id']; ?></td>
<td><?php echo $order['product_name']; ?></td>
<td>₹<?php echo $order['price']; ?></td>
<td><?php echo $order['quantity']; ?></td>
<td>₹<?php echo $total; ?></td>
</tr>

</table>

<br>

<p><b>Order Date:</b> <?php echo $order['order_date']; ?></p>

<p style="text-align:center;margin-top:20px;">
Thank you for your purchase!
</p>

</div>

</body>
</html>