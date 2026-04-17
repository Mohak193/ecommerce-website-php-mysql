<?php
session_start();

if(isset($_GET['remove'])){
    $id = $_GET['remove'];

    if(isset($_SESSION['cart'][$id])){
        unset($_SESSION['cart'][$id]);
    }
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>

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

h1{
    text-align:center;
}

.cart-item{
    display:flex;
    align-items:center;
    background:white;
    margin:20px 0;
    padding:20px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.08);
}

.cart-item img{
    width:120px;
    margin-right:20px;
}

.details{
    flex:1;
}

.name{
    font-size:20px;
    font-weight:bold;
}

.price{
    color:#444;
    margin-top:5px;
}

.quantity{
    margin-top:5px;
}

.subtotal{
    margin-top:5px;
    font-weight:bold;
}

.remove{
    color:red;
    text-decoration:none;
    font-weight:bold;
}

.total-box{
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.08);
    margin-top:20px;
}

.buttons{
    text-align:center;
    margin-top:20px;
}

button{
    padding:12px 25px;
    margin:10px;
    font-size:16px;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

.home{
    background:#333;
    color:white;
}

.checkout{
    background:#28a745;
    color:white;
}

.home:hover{
    background:#555;
}

.checkout:hover{
    background:#1e7e34;
}

.disabled{
    background:gray;
    cursor:not-allowed;
}

</style>

</head>

<body>

<div class="container">

<h1>Your Cart</h1>

<?php
$total = 0;

if(empty($cart)){
    echo "<p style='text-align:center;'>Your cart is empty.</p>";
}
else{
    foreach($cart as $id => $item){

        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;
?>

<div class="cart-item">

<img src="<?php echo $item['image']; ?>" onerror="this.src='images/no-image.jpg';">

<div class="details">

<div class="name">
<?php echo $item['name']; ?>
</div>

<div class="price">
Price: ₹<?php echo $item['price']; ?>
</div>

<div class="quantity">
Quantity: <?php echo $item['quantity']; ?>
</div>

<div class="subtotal">
Subtotal: ₹<?php echo $subtotal; ?>
</div>

</div>

<a class="remove" href="cart.php?remove=<?php echo $id; ?>">
Remove
</a>

</div>

<?php
    }
}
?>

<div class="total-box">

<h2>Total: ₹<?php echo $total; ?></h2>

</div>

<div class="buttons">

<a href="index.php">
<button class="home">Continue Shopping</button>
</a>

<?php if(!empty($cart)){ ?>

<a href="checkout.php">
<button class="checkout">Proceed to Checkout</button>
</a>

<?php } else { ?>

<button class="disabled">Checkout</button>

<?php } ?>

</div>

</div>

</body>
</html>