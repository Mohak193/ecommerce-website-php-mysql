<?php
include("db.php");

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $query = "DELETE FROM products WHERE id = $id";
    $result = mysqli_query($conn,$query);

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Delete Product</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:white;
    padding:40px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

.success{
    color:green;
    font-size:20px;
    margin-bottom:20px;
}

.error{
    color:red;
    font-size:20px;
    margin-bottom:20px;
}

.btn{
    display:inline-block;
    padding:10px 20px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.btn:hover{
    background:#0056b3;
}

</style>

</head>

<body>

<div class="box">

<?php
if(isset($result) && $result){
    echo "<p class='success'>Product deleted successfully.</p>";
}else{
    echo "<p class='error'>Error deleting product.</p>";
}
?>

<a class="btn" href="admin_products.php">Back to Products</a>

</div>

</body>
</html>