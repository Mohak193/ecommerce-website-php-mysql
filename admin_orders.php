<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}


if(isset($_POST['order_id'])){
    
    $order_id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn,"
    UPDATE orders
    SET status='$status'
    WHERE id='$order_id'
    ");

    mysqli_query($conn,"
    UPDATE returns
    SET status='$status'
    WHERE order_item_id='$order_id'
    ");
}

$where = "";

if(isset($_GET['from']) && isset($_GET['to']) && $_GET['from'] != "" && $_GET['to'] != ""){
    $from = $_GET['from'];
    $to = $_GET['to'];

    $where = "WHERE DATE(o.order_date) BETWEEN '$from' AND '$to'";
}

$result = mysqli_query($conn,"
SELECT o.*, u.name AS user_name
FROM orders o
LEFT JOIN users u ON o.user_id = u.id
$where
ORDER BY o.order_date ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Orders</title>

<style>

body{
font-family: Arial;
background:#f4f4f4;
}

.container{
width:95%;
margin:40px auto;
background:white;
padding:20px;
border-radius:6px;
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

.filter{
margin-bottom:20px;
}

select{
padding:5px;
}

button{
padding:6px 10px;
}

</style>

</head>

<body>

<div class="container">

<h2>All Orders</h2>

<div class="filter">

<form method="GET">

From
<input type="date" name="from" value="<?php echo isset($_GET['from']) ? $_GET['from'] : ''; ?>">

To
<input type="date" name="to" value="<?php echo isset($_GET['to']) ? $_GET['to'] : ''; ?>">

<button type="submit">Filter</button>

</form>

</div>

<table>

<tr>
<th>Order ID</th>
<th>Customer</th>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
<th>Update Status</th>
<th>Receipt</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td>#<?php echo $row['id']; ?></td>

<td>
<?php 
echo (!empty($row['user_name'])) 
    ? $row['user_name'] 
    : 'N/A'; 
?>
</td>

<td><?php echo $row['product_name']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td>
<?php 
echo (!empty($row['payment_method'])) 
    ? $row['payment_method'] 
    : 'N/A'; 
?>
</td>

<td><?php echo $row['status']; ?></td>

<td>

<form method="POST">

<input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">

<select name="status">

<option <?php if($row['status']=="Placed") echo "selected"; ?>>Placed</option>
<option <?php if($row['status']=="Packed") echo "selected"; ?>>Packed</option>
<option <?php if($row['status']=="Shipped") echo "selected"; ?>>Shipped</option>
<option <?php if($row['status']=="Out for Delivery") echo "selected"; ?>>Out for Delivery</option>
<option <?php if($row['status']=="Delivered") echo "selected"; ?>>Delivered</option>
<option <?php if($row['status']=="Cancelled") echo "selected"; ?>>Cancelled</option>

</select>

<button type="submit">Update</button>

</form>

</td>

<td>
<a href="receipt.php?id=<?php echo $row['id']; ?>">Download</a>
</td>

</tr>

<?php } ?>

</table>

<br>

<a href="admin.php">⬅ Back to Admin Dashboard</a>

</div>

</body>
</html>