<?php
session_start();
include("db.php");

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>

<!DOCTYPE html>
<html>
<head>
<title>Card Payment</title>

<style>
body{
    font-family: Arial;
    background:#f5f5f5;
    margin:0;
}

/* Container */
.container{
    width:900px;
    margin:40px auto;
}

/* Payment Box */
.payment-box{
    width:400px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

/* Heading */
h2{
    text-align:center;
    margin-bottom:20px;
}

/* Labels */
label{
    font-weight:bold;
    font-size:14px;
}

/* Inputs */
input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
    transition:0.3s;
}

/* Focus effect */
input:focus{
    border-color:#28a745;
    outline:none;
    box-shadow:0 0 5px rgba(40,167,69,0.4);
}

/* Buttons */
button{
    width:100%;
    padding:12px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#218838;
}

/* Back button */
.back-btn{
    margin-top:10px;
    background:#6c757d;
}

.back-btn:hover{
    background:#5a6268;
}

/* Note */
.note{
    font-size:12px;
    color:gray;
    text-align:center;
    margin-top:10px;
}
</style>

</head>

<body>

<div class="container">

<div class="payment-box">

<h2>Card Payment</h2>

<form method="post">

<label>Card Number</label>
<input type="text" name="card" placeholder="1234 5678 9012 3456" maxlength="19" required>

<label>Expiry Date</label>
<input type="month" name="expiry" required>

<label>CVV</label>
<input type="password" name="cvv" placeholder="***" maxlength="3" required>

<button type="submit" name="pay">Pay Now</button>

</form>

<form action="checkout.php">
<button type="submit" class="back-btn">← Back to Checkout</button>
</form>

</div>

</div>

</body>
</html>

<?php
// ================= PAYMENT LOGIC =================
if(isset($_POST['pay'])){

    if(empty($cart)){
        echo "<script>alert('Cart is empty'); window.location='checkout.php';</script>";
        exit();
    }

    $card = $_POST['card'];
    $cvv = $_POST['cvv'];

    // Basic validation
    if(strlen(str_replace(' ', '', $card)) < 12 || strlen($cvv) != 3){
        echo "<script>alert('Invalid Card Details');</script>";
        exit();
    }

    $user_id = $_SESSION['user_id'];

    // Insert order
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

        if(!$row) continue;

        $price = $row['price'];

        mysqli_query($conn,"INSERT INTO order_items(order_id, product_id, quantity, price)
        VALUES('$order_id','$pid','$quantity','$price')");
    }

    unset($_SESSION['cart']);

    echo "<script>alert('Payment Successful & Order Placed'); window.location='orders.php';</script>";
}
?>