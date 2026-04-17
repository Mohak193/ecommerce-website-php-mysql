<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    echo "<script>
    alert('Please login first to add products to cart.');
    window.location='login.php';
    </script>";
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $product_id = intval($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    if($quantity < 1){
        $quantity = 1;
    }

    $query = mysqli_query($conn,"SELECT * FROM products WHERE id=$product_id");
    $product = mysqli_fetch_assoc($query);

    if(!$product){
        echo "Product not found.";
        exit();
    }

    if($product['stock'] <= 0){
        echo "<script>alert('This product is out of stock'); window.location='products.php?id=$product_id';</script>";
        exit();
    }

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    $existing_qty = 0;

    if(isset($_SESSION['cart'][$product_id])){
        $existing_qty = $_SESSION['cart'][$product_id]['quantity'];
    }

    if(($existing_qty + $quantity) > $product['stock']){
        echo "<script>alert('Total quantity exceeds available stock'); window.location='products.php?id=$product_id';</script>";
        exit();
    }

    if(isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } 
    else{
        $_SESSION['cart'][$product_id] = [
            "name" => $product['product_name'],
            "price" => $product['price'],
            "image" => $product['image'],
            "quantity" => $quantity
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Added to Cart</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f5f5f5;
    margin:0;
}

.container{
    width:600px;
    margin:100px auto;
    background:white;
    padding:40px;
    text-align:center;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.container img{
    width:200px;
    margin-bottom:20px;
}

.title{
    font-size:24px;
    margin-bottom:10px;
}

.price{
    font-size:20px;
    font-weight:bold;
    margin-bottom:20px;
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

.home:hover{
    background:#555;
}

.cart{
    background:#007bff;
    color:white;
}

.cart:hover{
    background:#0056b3;
}
</style>

</head>

<body>

<div class="container">

<img src="<?php echo $product['image']; ?>" onerror="this.src='images/no-image.jpg';">

<div class="title">
<?php echo $product['product_name']; ?> added to cart!
</div>

<div class="price">
₹<?php echo $product['price']; ?>
</div>

<p>Quantity added: <b><?php echo $quantity; ?></b></p>

<a href="index.php">
<button class="home">Continue Shopping</button>
</a>

<a href="cart.php">
<button class="cart">View Cart</button>
</a>

</div>

</body>
</html>