<?php
session_start();
include("db.php");

/* Admin protection */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

/* DELETE REVIEW */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM reviews WHERE id=$id");
    header("Location: admin_reviews.php");
    exit();
}

/* FETCH REVIEWS (JOIN USERS + PRODUCTS) */
$result = mysqli_query($conn,"
SELECT r.*, u.name AS user_name, p.product_name
FROM reviews r
LEFT JOIN users u ON r.user_id = u.id
LEFT JOIN products p ON r.product_id = p.id
ORDER BY r.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Reviews</title>

<style>

body{
    font-family: Arial;
    background:#f4f6f9;
    margin:0;
}

.header{
    background:#232f3e;
    color:white;
    padding:15px 30px;
    font-size:22px;
}

.container{
    width:95%;
    margin:30px auto;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

th{
    background:#343a40;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

tr:hover{
    background:#f1f1f1;
}

.review-text{
    max-width:300px;
    text-align:left;
}

.delete{
    background:#dc3545;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:4px;
}

.delete:hover{
    background:#c82333;
}

.back{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#333;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.back:hover{
    background:#555;
}

</style>

</head>

<body>

<div class="header">
All Reviews
</div>

<div class="container">

<table>

<tr>
<th>ID</th>
<th>User</th>
<th>Product</th>
<th>Rating</th>
<th>Review</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<?php echo !empty($row['user_name']) ? $row['user_name'] : 'Unknown'; ?>
</td>

<td>
<?php echo !empty($row['product_name']) ? $row['product_name'] : 'N/A'; ?>
</td>

<td>⭐ <?php echo $row['rating']; ?>/5</td>

<td class="review-text">
<?php echo $row['review']; ?>
</td>

<td><?php echo $row['created_at']; ?></td>

<td>
<a class="delete" href="admin_reviews.php?delete=<?php echo $row['id']; ?>" 
onclick="return confirm('Delete this review?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

<a href="admin.php" class="back">⬅ Back to Dashboard</a>

</div>

</body>
</html>