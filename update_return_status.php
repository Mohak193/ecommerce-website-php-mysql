<?php
include("db.php");

$id = $_POST['id'];
$status = $_POST['status'];

mysqli_query($conn,"
UPDATE returns
SET status='$status'
WHERE id='$id'
");

header("Location: admin_returns.php");
?>