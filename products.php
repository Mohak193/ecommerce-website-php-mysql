<?php
session_start();
include("db.php");

if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

$query = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($query);

if(!$product) {
    echo "Product not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $product['product_name']; ?></title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f5f5f5;
    margin:0;
}

.container{
    width:1100px;
    margin:40px auto;
    display:flex;
    gap:40px;
}

.image-section{
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.08);
}

.image-section img{
    width:400px;
}

.details{
    flex:1;
}

.title{
    font-size:28px;
    font-weight:bold;
}

.price{
    font-size:26px;
    font-weight:bold;
    margin:10px 0;
}

.stock{
    font-weight:bold;
    margin-bottom:15px;
}

.buy-box{
    width:260px;
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.08);
}

.buy-price{
    font-size:22px;
    font-weight:bold;
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    font-size:16px;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

.add-cart{
    background:#007bff;
    color:white;
}

.add-cart:hover{
    background:#0056b3;
}

.buy-now{
    background:#28a745;
    color:white;
}

.buy-now:hover{
    background:#1e7e34;
}

.wishlist{
    background:#ff9800;
    color:white;
}

.wishlist:hover{
    background:#e68900;
}

.quantity{
    width:100%;
    padding:8px;
    margin-top:8px;
}

.section{
    width:1100px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.08);
}

.related-container{
    width:1100px;
    margin:40px auto;
}

.related-products{
    display:flex;
    gap:20px;
}

.related-card{
    background:white;
    padding:15px;
    border-radius:8px;
    width:220px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,0.08);
}

.related-card img{
    width:180px;
    height:120px;
    object-fit:contain;
}

.related-card a{
    text-decoration:none;
    color:#007bff;
}

.review-box{
    margin-top:20px;
    padding:15px;
    border-bottom:1px solid #ddd;
}

textarea{
    width:100%;
    height:80px;
    margin-top:10px;
    padding:10px;
}

.back-home{
    display:block;
    width:200px;
    margin:40px auto;
    text-align:center;
    background:#333;
    color:white;
    padding:12px;
    border-radius:6px;
    text-decoration:none;
    font-size:16px;
}

.back-home:hover{
    background:#555;
}
</style>
</head>

<body>

<div class="container">

<div class="image-section">
<img src="<?php echo $product['image']; ?>" onerror="this.src='images/no-image.jpg';">
</div>

<div class="details">

<div class="title">
<?php echo $product['product_name']; ?>
</div>

<div class="price">
₹<?php echo $product['price']; ?>
</div>

<div class="stock">
<?php
if(isset($product['stock'])){
    if($product['stock'] > 0){
        echo "<span style='color:green;'>In Stock ({$product['stock']} available)</span>";
    } else {
        echo "<span style='color:red;'>Out of Stock</span>";
    }
}
?>
</div>

<p>
<?php echo $product['description']; ?>
</p>

</div>

<div class="buy-box">

<div class="buy-price">
₹<?php echo $product['price']; ?>
</div>

<?php if($product['stock'] > 0){ ?>

<form method="POST" action="add_to_cart.php">

<input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

<label>Quantity</label>
<input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="quantity">

<button type="submit" name="add_to_cart" class="add-cart">Add to Cart</button>

<button type="submit" name="buy_now" class="buy-now">Buy Now</button>

</form>

<?php } else { ?>

<p style="color:red;font-weight:bold;">Out of Stock</p>
<button disabled style="background:gray;">Add to Cart</button>

<?php } ?>

<a href="add_to_wishlist.php?id=<?php echo $product['id']; ?>">
<button class="wishlist">Add to Wishlist</button>
</a>

</div>

</div>

<div class="section">
<h2>Product Details</h2>
<p><?php echo $product['description']; ?></p>
</div>

<div class="section">

<h2>Customer Reviews</h2>

<?php
$reviews = mysqli_query($conn,"
SELECT r.*, u.name
FROM reviews r
JOIN users u ON r.user_id = u.id
WHERE product_id = $id
ORDER BY created_at DESC
");

while($row = mysqli_fetch_assoc($reviews)){
?>

<div class="review-box">
<b><?php echo $row['name']; ?></b>
<p>⭐ <?php echo $row['rating']; ?>/5</p>
<p><?php echo $row['review']; ?></p>
</div>

<?php } ?>

<?php if(isset($_SESSION['user_id'])){ ?>

<h3>Write a Review</h3>

<form method="POST" action="add_review.php">

<input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

<label>Rating</label>
<select name="rating">
<option value="5">5 ⭐</option>
<option value="4">4 ⭐</option>
<option value="3">3 ⭐</option>
<option value="2">2 ⭐</option>
<option value="1">1 ⭐</option>
</select>

<textarea name="review" required></textarea>

<button class="add-cart">Submit Review</button>

</form>

<?php } ?>

</div>

<div class="related-container">

<h2>Related Products</h2>

<div class="related-products">

<?php
$related = mysqli_query($conn,"SELECT * FROM products WHERE id != $id LIMIT 4");

while($row = mysqli_fetch_assoc($related)){
?>

<div class="related-card">

<img src="<?php echo $row['image']; ?>" onerror="this.src='images/no-image.jpg';">

<p><b><?php echo $row['product_name']; ?></b></p>

<p>₹<?php echo $row['price']; ?></p>

<a href="products.php?id=<?php echo $row['id']; ?>">View Product</a>

</div>

<?php } ?>

</div>

</div>

<a href="index.php" class="back-home">← Back to Home</a>

</body>
</html>