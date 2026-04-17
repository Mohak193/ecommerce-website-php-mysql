<?php
session_start();
include("db.php");

$search = "";
if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>QuickCart</title>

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
display:flex;
justify-content:space-between;
align-items:center;
}

.header a{
color:white;
text-decoration:none;
margin-left:15px;
font-weight:bold;
}

.search-bar input{
padding:7px;
width:200px;
}

.search-bar button{
padding:7px;
}

.category{
padding:20px;
}

.category h2{
margin-bottom:10px;
}

.products{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
}

.product{
background:white;
padding:15px;
text-align:center;
border-radius:5px;
}

.product img{
width:100%;
height:160px;
object-fit:cover;
}

.product button{
margin-top:10px;
padding:8px 15px;
background:green;
color:white;
border:none;
cursor:pointer;
}

.wishlist-btn{
background:#ff9800;
}

</style>

</head>

<body>

<div class="header">

<h2>QuickCart</h2>

<form class="search-bar" method="GET" action="index.php">
<input type="text" name="search" placeholder="Search product..." value="<?php echo $search; ?>">
<button type="submit">Search</button>
</form>

<div>

<a href="cart.php">
Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)
</a>

<?php if(isset($_SESSION['user_id'])){ ?>

<a href="wishlist.php">Wishlist</a>

<a href="my_orders.php">My Orders</a>

<a href="logout.php">Logout</a>

<?php } else { ?>

<a href="login.php">Login</a>
<a href="register.php">Register</a>

<?php } ?>

</div>

</div>

<?php

$cat_query = mysqli_query($conn,"SELECT DISTINCT category FROM products");

while($cat = mysqli_fetch_assoc($cat_query)){

$category = $cat['category'];

echo "<div class='category'>";
echo "<h2>$category</h2>";
echo "<div class='products'>";

if($search != ""){
    $product_query = mysqli_query($conn,"
    SELECT * FROM products
    WHERE category='$category'
    AND product_name LIKE '%$search%'
    ");
}else{
    $product_query = mysqli_query($conn,"
    SELECT * FROM products
    WHERE category='$category'
    ");
}

if(mysqli_num_rows($product_query) > 0){

while($row = mysqli_fetch_assoc($product_query)){
?>

<div class="product">

<a href="products.php?id=<?php echo $row['id']; ?>">

<img src="<?php echo $row['image']; ?>" onerror="this.src='images/no-image.jpg';">

<h3><?php echo $row['product_name']; ?></h3>

</a>

<p>₹<?php echo $row['price']; ?></p>

<form method="POST" action="add_to_cart.php">
<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
<button type="submit">Add to Cart</button>
</form>

</div>

<?php
}

}else{
echo "<p>No products found.</p>";
}

echo "</div>";
echo "</div>";

}
?>

</body>
</html>