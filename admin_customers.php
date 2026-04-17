<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Customers</title>

<style>

body{
    font-family: Arial;
    background:#f4f6f9;
    margin:0;
}

/* Header */
.header{
    background:#232f3e;
    color:white;
    padding:15px 30px;
    font-size:22px;
}

/* Container */
.container{
    width:90%;
    margin:30px auto;
}

/* Table styling */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    border-radius:8px;
    overflow:hidden;
}

th{
    background:#343a40;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

/* Hover effect */
tr:hover{
    background:#f1f1f1;
}

/* Badge style */
.badge{
    padding:5px 10px;
    border-radius:12px;
    color:white;
    font-size:12px;
}

.admin{
    background:#dc3545;
}

.user{
    background:#28a745;
}

/* Back button */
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
Customers List
</div>

<div class="container">

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td>
<?php if($row['role'] == 'admin'){ ?>
    <span class="badge admin">Admin</span>
<?php } else { ?>
    <span class="badge user">User</span>
<?php } ?>
</td>

</tr>

<?php } ?>

</table>

<a href="admin.php" class="back">⬅ Back to Dashboard</a>

</div>

</body>
</html>