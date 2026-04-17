<?php
include("admin_guard.php");
include("db.php");

$id = $_GET['id'];

/* Fetch existing product */
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    mysqli_query(
        $conn,
        "UPDATE products 
         SET name='$name', price='$price', description='$description'
         WHERE id=$id"
    );

    header("Location: admin_products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body { font-family: Arial; background:#f4f4f4; }
        .container { width:400px; margin:60px auto; background:#fff; padding:20px; }
        input, textarea, button {
            width:100%;
            padding:8px;
            margin:8px 0;
        }
        button { background:#333; color:#fff; border:none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Product</h2>

    <form method="post">
        <input type="text" name="name" value="<?= $product['name']; ?>" required>
        <input type="number" name="price" value="<?= $product['price']; ?>" required>
        <textarea name="description"><?= $product['description']; ?></textarea>
        <button type="submit" name="update">Update</button>
    </form>

    <a href="admin_products.php">⬅ Back</a>
</div>

</body>
</html>