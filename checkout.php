<?php
session_start();
include("db.php");

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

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

.section{
    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.cart-item{
    display:flex;
    align-items:center;
    margin-bottom:15px;
}

.cart-item img{
    width:80px;
    margin-right:15px;
    border-radius:5px;
}

h1, h2{
    margin-bottom:15px;
}

input, textarea, select{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    padding:12px 25px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#218838;
}
</style>

</head>

<body>

<div class="container">

<h1>Checkout</h1>

<div class="section">
<h2>Your Items</h2>

<?php if(empty($cart)){ ?>

<p>Your cart is empty.</p>

<?php } else { ?>

<?php foreach($cart as $product_id => $qty){ 

    if(is_array($qty)){
        $quantity = isset($qty['quantity']) ? (int)$qty['quantity'] : 1;
    } else {
        $quantity = (int)$qty;
    }

    $query = mysqli_query($conn,"SELECT * FROM products WHERE id=$product_id");
    $product = mysqli_fetch_assoc($query);

    if(!$product) continue;

    $subtotal = $product['price'] * $quantity;
    $total += $subtotal;
?>

<div class="cart-item">
<img src="<?php echo $product['image']; ?>" onerror="this.src='images/no-image.jpg';">

<div>
<b><?php echo $product['product_name']; ?></b><br>
₹<?php echo $product['price']; ?> × <?php echo $quantity; ?>
</div>
</div>

<?php } ?>

<h3>Total: ₹<?php echo $total; ?></h3>

<?php } ?>
</div>

<div class="section">
<h2>Delivery Details</h2>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<textarea name="address" placeholder="Address" required></textarea>

<input type="text" name="phone" placeholder="Phone Number" required>

<label>Payment Method</label>
<select name="payment" required>
    <option value="cod">Cash on Delivery</option>
    <option value="card">Debit / Credit Card</option>
</select>

<button type="submit" name="place_order">Place Order</button>

</form>
</div>

</div>

</body>
</html>

<?php

if(isset($_POST['place_order'])){

    if(empty($cart)){
        echo "<script>alert('Cart is empty');</script>";
        exit();
    }

    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $payment = $_POST['payment'];

    if(empty($name) || empty($address) || empty($phone)){
        echo "<script>alert('All fields are required');</script>";
        exit();
    }

    if(!preg_match("/^[a-zA-Z ]+$/", $name)){
        echo "<script>alert('Name should contain only letters');</script>";
        exit();
    }

    // ✅ FIXED ERROR (removed wrong bracket here)

    if(!preg_match("/^[0-9]{10}$/", $phone)){
        echo "<script>alert('Phone number must be 10 digits');</script>";
        exit();
    }

    if(strlen($address) < 10){
        echo "<script>alert('Address is too short');</script>";
        exit();
    }

    if($payment == "card"){
        $_SESSION['checkout_data'] = $_POST;
        header("Location: card_payment.php");
        exit();
    }

    $user_id = intval($_SESSION['user_id']);

    mysqli_query($conn,"INSERT INTO orders(user_id, order_date)
    VALUES('$user_id', NOW())");

    $order_id = mysqli_insert_id($conn);

    foreach($cart as $pid => $qty){

        if(is_array($qty)){
            $quantity = isset($qty['quantity']) ? (int)$qty['quantity'] : 1;
        } else {
            $quantity = (int)$qty;
        }

        $res = mysqli_query($conn,"SELECT * FROM products WHERE id=$pid");
        $row = mysqli_fetch_assoc($res);

        $price = $row['price'];

        mysqli_query($conn,"INSERT INTO order_items(order_id, product_id, quantity, price)
        VALUES('$order_id','$pid','$quantity','$price')");
    }

    unset($_SESSION['cart']);

    echo "<script>alert('Order Placed Successfully (COD)'); window.location='my_orders.php';</script>";
}

?>