<?php
include("admin_guard.php");
include("db.php");

$error = "";

if (isset($_POST['submit'])) {

    $product_name = trim($_POST['product_name']);
    $price = $_POST['price'];
    $description = trim($_POST['description']);
    $image = trim($_POST['image']);
    $stock = $_POST['stock'];
    $category = trim($_POST['category']);

    // ===== VALIDATIONS =====

    // Required fields
    if(empty($product_name) || empty($price) || empty($stock)){
        $error = "Product name, price and stock are required";
    }

    // Product name validation
    elseif(!preg_match("/^[a-zA-Z0-9 ]+$/", $product_name)){
        $error = "Product name should not contain special characters";
    }

    // Price validation
    elseif(!is_numeric($price) || $price <= 0){
        $error = "Price must be a positive number";
    }

    // Stock validation
    elseif(!is_numeric($stock) || $stock < 0){
        $error = "Stock cannot be negative";
    }

    else{

        // Sanitize inputs
        $product_name = mysqli_real_escape_string($conn, $product_name);
        $description = mysqli_real_escape_string($conn, $description);
        $image = mysqli_real_escape_string($conn, $image);
        $category = mysqli_real_escape_string($conn, $category);

        mysqli_query(
            $conn,
            "INSERT INTO products(product_name,description,price,image,stock,category)
             VALUES('$product_name','$description','$price','$image','$stock','$category')"
        );

        header("Location: admin_products.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Product</title>

<style>
body{
    font-family: Arial;
    background:#f4f4f4;
}

.container{
    width:400px;
    margin:60px auto;
    background:#fff;
    padding:20px;
}

input, textarea, button{
    width:100%;
    padding:8px;
    margin:8px 0;
}

button{
    background:#333;
    color:#fff;
    border:none;
}

.error{
    color:red;
    margin-bottom:10px;
}
</style>
</head>

<body>

<div class="container">

<h2>Add Product</h2>

<?php if(!empty($error)){ ?>
    <div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="post">

<input type="text" name="product_name" placeholder="Product Name" required>

<input type="number" name="price" placeholder="Price" required>

<textarea name="description" placeholder="Description"></textarea>

<input type="text" name="image" placeholder="Image URL (e.g. images/phone.jpg)">

<input type="text" name="category" placeholder="Category">

<input type="number" name="stock" placeholder="Stock Quantity" value="10">

<button type="submit" name="submit">Add Product</button>

</form>

<a href="admin_products.php">⬅ Back</a>

</div>

</body>
</html>