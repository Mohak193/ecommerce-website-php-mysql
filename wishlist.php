<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    echo "Please login first.";
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "
SELECT p.id, p.product_name, p.price, p.image
FROM wishlist w
JOIN products p ON w.product_id = p.id
WHERE w.user_id = '$user_id'
";

$result = mysqli_query($conn, $query) or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html>
<head>
<title>My Wishlist</title>

<style>

body{
    font-family: Arial;
    background:#f2f2f2;
}

h2{
    text-align:center;
}

.container{
    width:90%;
    margin:auto;
}

.product{
    display:inline-block;
    width:220px;
    background:white;
    padding:15px;
    margin:15px;
    border-radius:8px;
    text-align:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.2);
}

.product img{
    width:150px;
    height:150px;
    object-fit:cover;
}

.price{
    color:green;
    font-weight:bold;
}

.btn{
    display:inline-block;
    margin-top:10px;
    padding:6px 12px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.btn:hover{
    background:#0056b3;
}

</style>

</head>

<body>

<h2>My Wishlist</h2>

<div class="container">

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){
?>

<div class="product">

<img src="<?php echo $row['image']; ?>">

<h3><?php echo $row['product_name']; ?></h3>

<p class="price">₹<?php echo $row['price']; ?></p>

<a class="btn" href="products.php?id=<?php echo $row['id']; ?>">
View Product
</a>

</div>

<?php
}

}else{

echo "<p style='text-align:center;'>Your wishlist is empty.</p>";

}

?>

</div>

</body>
</html>