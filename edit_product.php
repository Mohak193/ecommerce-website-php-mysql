<?php
include("admin_guard.php");
include("db.php");

if(!isset($_GET['id'])){
header("Location: admin_products.php");
exit();
}

$id = intval($_GET['id']);

$query = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($query);

if(!$product){
echo "Product not found.";
exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = mysqli_real_escape_string($conn,$_POST['product_name']);
$description = mysqli_real_escape_string($conn,$_POST['description']);
$price = floatval($_POST['price']);
$image = mysqli_real_escape_string($conn,$_POST['image']);
$stock = intval($_POST['stock']);

mysqli_query($conn,"
UPDATE products
SET product_name='$name',
description='$description',
price='$price',
image='$image',
stock='$stock'
WHERE id=$id
");

header("Location: admin_products.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>

<style>

body{
margin:0;
font-family:Arial;
background:#f4f4f4;
}

.container{
width:500px;
margin:60px auto;
background:white;
padding:30px;
border-radius:8px;
box-shadow:0 0 15px rgba(0,0,0,0.1);
}

h2{
text-align:center;
margin-bottom:20px;
}

label{
font-weight:bold;
display:block;
margin-top:10px;
}

input, textarea{
width:100%;
padding:10px;
margin-top:5px;
border:1px solid #ccc;
border-radius:4px;
font-size:14px;
}

textarea{
height:100px;
resize:none;
}

.preview{
text-align:center;
margin:15px 0;
}

.preview img{
width:150px;
border-radius:6px;
border:1px solid #ccc;
}

.buttons{
margin-top:20px;
display:flex;
justify-content:space-between;
}

button{
padding:10px 20px;
border:none;
border-radius:4px;
cursor:pointer;
font-size:14px;
}

.update{
background:#28a745;
color:white;
}

.update:hover{
background:#1e7e34;
}

.back{
background:#333;
color:white;
text-decoration:none;
padding:10px 20px;
border-radius:4px;
}

.back:hover{
background:#555;
}

.stock{
background:#fff3cd;
padding:8px;
border-radius:4px;
margin-top:5px;
font-size:13px;
color:#856404;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Product</h2>

<div class="preview">
<img src="<?php echo $product['image']; ?>" onerror="this.src='images/no-image.jpg';">
</div>

<form method="POST">

<label>Product Name</label>
<input type="text" name="product_name"
value="<?php echo $product['product_name']; ?>" required>

<label>Description</label>
<textarea name="description"><?php echo $product['description']; ?></textarea>

<label>Price</label>
<input type="number" step="0.01" name="price"
value="<?php echo $product['price']; ?>" required>

<label>Image Path</label>
<input type="text" name="image"
value="<?php echo $product['image']; ?>" required>

<label>Stock</label>
<input type="number" name="stock"
value="<?php echo $product['stock']; ?>" required>

<div class="stock">
Stock controls how many units customers can purchase.
</div>

<div class="buttons">

<button class="update" type="submit">
Update Product
</button>

<a class="back" href="admin_products.php">
Back
</a>

</div>

</form>

</div>

</body>
</html>
