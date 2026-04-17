<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* DATE FILTER */
$where = "WHERE o.user_id='$user_id'";

if(isset($_GET['from']) && isset($_GET['to']) && $_GET['from'] != "" && $_GET['to'] != ""){
    $from = $_GET['from'];
    $to = $_GET['to'];
    $where .= " AND DATE(o.order_date) BETWEEN '$from' AND '$to'";
}

/* ✅ FIXED QUERY WITH JOINS */
$result = mysqli_query($conn,"
SELECT 
    o.id AS order_id,
    o.order_date,
    o.payment_method,
    oi.id AS order_item_id,
    oi.product_id,
    oi.quantity,
    oi.price,
    p.product_name,
    r.status AS return_status
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
JOIN products p ON oi.product_id = p.id
LEFT JOIN returns r ON oi.id = r.order_item_id
$where
ORDER BY o.order_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f4f4;
}

.header{
    background:#232f3e;
    color:white;
    padding:15px 30px;
}

.container{
    width:900px;
    margin:40px auto;
}

.filter{
    background:white;
    padding:15px;
    margin-bottom:20px;
    border-radius:6px;
}

.order{
    background:white;
    padding:20px;
    margin-bottom:15px;
    border-radius:6px;
}

.status{
    font-weight:bold;
    color:green;
}

.buttons a{
    display:inline-block;
    margin-right:10px;
    margin-top:10px;
    text-decoration:none;
    color:white;
    padding:8px 12px;
    border-radius:4px;
}

.receipt{ background:#007bff; }
.return{ background:#dc3545; }

.back{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#333;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>

</head>

<body>

<div class="header">
<h2>My Orders</h2>
</div>

<div class="container">

<div class="filter">
<form method="GET">
<label>From:</label>
<input type="date" name="from" value="<?php echo $_GET['from'] ?? ''; ?>">

<label>To:</label>
<input type="date" name="to" value="<?php echo $_GET['to'] ?? ''; ?>">

<button type="submit">Filter</button>
</form>
</div>

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

$total = $row['price'] * $row['quantity'];
?>

<div class="order">

<h3><?php echo $row['product_name']; ?></h3>

<p>Price: ₹<?php echo $row['price']; ?></p>
<p>Quantity: <?php echo $row['quantity']; ?></p>
<p>Total: ₹<?php echo $total; ?></p>

<p>Payment Method: 
<?php echo !empty($row['payment_method']) ? $row['payment_method'] : 'COD'; ?>
</p>

<p>Status: <span class="status">
<?php
if(!empty($row['return_status'])){
    echo $row['return_status'];
} else {
    echo "Placed";
}
?>
</span></p>

<p>Ordered on: <?php echo $row['order_date']; ?></p>

<div class="buttons">

<a class="receipt" href="receipt.php?id=<?php echo $row['order_id']; ?>">Receipt</a>

<?php if(empty($row['return_status'])){ ?>
<a class="return" href="return_request.php?order_item_id=<?php echo $row['order_item_id']; ?>">
Request Return
</a>
<?php } else { ?>
<a class="return" style="background:gray; pointer-events:none;">
<?php echo $row['return_status']; ?>
</a>
<?php } ?>

</div>

</div>

<?php
}

}else{
echo "<p>No orders placed yet.</p>";
}
?>

<a class="back" href="index.php">← Back to Home</a>

</div>

</body>
</html>