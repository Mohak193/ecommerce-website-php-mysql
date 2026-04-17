<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>

<style>
body{
    font-family: Arial;
    background:#f5f5f5;
    margin:0;
}

.container{
    width:900px;
    margin:40px auto;
}

.order-box{
    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.order-header{
    display:flex;
    justify-content:space-between;
    margin-bottom:15px;
}

.product{
    display:flex;
    align-items:center;
    margin-bottom:10px;
}

.product img{
    width:60px;
    margin-right:15px;
    border-radius:5px;
}

h1{
    margin-bottom:20px;
}

h3{
    margin:0;
}

.total{
    text-align:right;
    font-weight:bold;
    margin-top:10px;
}

.empty{
    text-align:center;
    background:white;
    padding:20px;
    border-radius:8px;
}
</style>

</head>

<body>

<div class="container">

<h1>My Orders</h1>

<?php
$order_query = mysqli_query($conn,"SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC");

if(mysqli_num_rows($order_query) == 0){
    echo "<div class='empty'>No orders found</div>";
}
else{

while($order = mysqli_fetch_assoc($order_query)){

$order_id = $order['id'];
$order_date = $order['order_date'];
$total = 0;
?>

<div class="order-box">

<div class="order-header">
<h3>Order #<?php echo $order_id; ?></h3>
<span><?php echo $order_date; ?></span>
</div>

<?php
$item_query = mysqli_query($conn,"SELECT * FROM order_items WHERE order_id='$order_id'");

while($item = mysqli_fetch_assoc($item_query)){

$product_id = $item['product_id'];
$quantity = $item['quantity'];
$price = $item['price'];

$product_query = mysqli_query($conn,"SELECT * FROM products WHERE id='$product_id'");
$product = mysqli_fetch_assoc($product_query);

if(!$product) continue;

$subtotal = $price * $quantity;
$total += $subtotal;
?>

<div class="product">
<img src="<?php echo $product['image']; ?>" onerror="this.src='images/no-image.jpg';">

<div>
<b><?php echo $product['product_name']; ?></b><br>
₹<?php echo $price; ?> × <?php echo $quantity; ?>
</div>
</div>

<?php } ?>

<div class="total">
Total: ₹<?php echo $total; ?>
</div>

</div>

<?php
}
}
?>

</div>

</body>
</html>