<?php
include("admin_guard.php");
include("db.php");

if (!isset($_GET['id'])) {
    header("Location: admin_products.php");
    exit();
}

$id = $_GET['id'];

/* Delete product */
mysqli_query($conn, "DELETE FROM products WHERE id=$id");

header("Location: admin_products.php");
exit();