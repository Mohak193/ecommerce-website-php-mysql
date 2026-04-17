<?php
session_start();
include("db.php");

/* Admin protection */
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$result = mysqli_query($conn,"
SELECT r.*, o.product_name, o.quantity, o.price
FROM returns r
JOIN orders o ON r.order_item_id = o.id
ORDER BY r.request_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Return Requests</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
}

.container{
width:90%;
margin:40px auto;
background:white;
padding:20px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:10px;
border:1px solid #ccc;
text-align:center;
}

th{
background:#333;
color:white;
}

button{
padding:6px 10px;
}

</style>

</head>

<body>

<div class="container">

<h2>Return Requests</h2>

<table>

<tr>
<th>ID</th>
<th>Product</th>
<th>Quantity</th>
<th>Reason</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['product_name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td><?php echo $row['reason']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<form method="POST" action="update_return_status.php">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<select name="status">
<option>Requested</option>
<option>Approved</option>
<option>Rejected</option>
<option>Refunded</option>
</select>

<button type="submit">Update</button>

</form>

</td>

</tr>

<?php } ?>

</table>

<br>

<a href="admin.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>