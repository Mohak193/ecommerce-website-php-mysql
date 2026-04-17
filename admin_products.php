<?php
include("admin_guard.php");
include("db.php");

$result = mysqli_query($conn, "
SELECT p.*, 
(SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS review_count
FROM products p
ORDER BY p.id ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Products</title>

<style>

body{
font-family: Arial, sans-serif;
background:#f4f4f4;
}

.container{
width:95%;
margin:40px auto;
background:#fff;
padding:20px;
}

table{
width:100%;
border-collapse: collapse;
}

th, td{
padding:10px;
border:1px solid #ccc;
text-align:center;
}

th{
background:#333;
color:#fff;
}

a{
text-decoration:none;
color:#0066cc;
}

.btn{
padding:6px 10px;
background:#333;
color:#fff;
border-radius:4px;
}

.danger{
background:#b30000;
color:white;
padding:4px 8px;
border-radius:4px;
}

img{
width:60px;
height:50px;
object-fit:contain;
}

.stock-low{
color:red;
font-weight:bold;
}

.stock-ok{
color:green;
font-weight:bold;
}

</style>
</head>

<body>

<div class="container">

<h2>Manage Products</h2>

<a class="btn" href="add_products.php">➕ Add Product</a>

<br><br>

<table>

<tr>

<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
<th>Reviews</th>
<th>Actions</th>

</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?= $row['id']; ?></td>

<td>
<img src="<?= $row['image']; ?>" onerror="this.src='images/no-image.jpg';">
</td>

<td><?= $row['product_name']; ?></td>

<td><?= $row['category']; ?></td>

<td>₹<?= $row['price']; ?></td>

<td>

<?php
if($row['stock'] <= 5){
echo "<span class='stock-low'>{$row['stock']}</span>";
}else{
echo "<span class='stock-ok'>{$row['stock']}</span>";
}
?>

</td>

<td><?= $row['review_count']; ?></td>

<td>

<a href="edit_product.php?id=<?= $row['id']; ?>">Edit</a> |

<a class="danger"
href="delete_product.php?id=<?= $row['id']; ?>"
onclick="return confirm('Delete this product?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<a href="admin.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>