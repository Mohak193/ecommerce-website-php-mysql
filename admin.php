<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>

body{
font-family: Arial, sans-serif;
background:#f4f4f4;
margin:0;
}

.header{
background:#232f3e;
color:white;
padding:15px 30px;
text-align:center;
}

.container{
width:500px;
margin:60px auto;
background:#fff;
padding:30px;
border-radius:6px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
text-align:center;
margin-bottom:20px;
}

a{
display:block;
padding:12px;
margin:10px 0;
background:#333;
color:#fff;
text-decoration:none;
text-align:center;
border-radius:4px;
font-size:16px;
}

a:hover{
background:#555;
}

.logout{
background:#b30000;
}

.logout:hover{
background:#8c0000;
}

</style>

</head>

<body>

<div class="header">
<h2>Admin Dashboard</h2>
</div>

<div class="container">

<h2>Admin Panel</h2>

<a href="admin_products.php">Manage Products</a>

<a href="admin_orders.php">Manage Orders</a>

<a href="admin_customers.php">View Customers</a>

<a href="admin_reviews.php">Product Reviews</a>

<a href="admin_returns.php">Return Requests</a>

<a href="index.php">View Store</a>

<a class="logout" href="logout.php">Logout</a>

</div>

</body>
</html>