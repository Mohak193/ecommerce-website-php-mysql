<?php
session_start();
include("db.php");
?>

<h2>Enter Card Details</h2>

<form method="post" action="">
    Card Number:<br>
    <input type="text" name="card_number" required><br><br>

    Card Holder Name:<br>
    <input type="text" name="name" required><br><br>

    Expiry Date:<br>
    <input type="month" name="expiry" required><br><br>

    CVV:<br>
    <input type="password" name="cvv" required><br><br>

    <input type="submit" name="pay" value="Pay Now">
</form>

<?php
if(isset($_POST['pay'])){

    // (Simple validation - no real payment gateway)
    $card = $_POST['card_number'];
    $cvv = $_POST['cvv'];

    if(strlen($card) < 12 || strlen($cvv) != 3){
        echo "<script>alert('Invalid Card Details');</script>";
    }
    else{

        $user_id = $_SESSION['user_id'];
        $cart = $_SESSION['cart'];

        // Insert order
        mysqli_query($conn,"INSERT INTO orders(user_id, order_date) VALUES('$user_id', NOW())");
        $order_id = mysqli_insert_id($conn);

        foreach($cart as $pid => $qty){
            $res = mysqli_query($conn,"SELECT * FROM products WHERE id=$pid");
            $row = mysqli_fetch_assoc($res);

            $price = $row['price'];

            mysqli_query($conn,"INSERT INTO order_items(order_id, product_id, quantity, price)
            VALUES('$order_id','$pid','$qty','$price')");
        }

        unset($_SESSION['cart']);

        echo "<script>alert('Payment Successful & Order Placed'); window.location='orders.php';</script>";
    }
}
?>