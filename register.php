<?php
session_start();
require_once("db.php");

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];
    $cpass = $_POST['confirm_password'];

    if(empty($name) || empty($email) || empty($pass) || empty($cpass)){
        $error = "All fields are required";
    }

    elseif(!preg_match("/^[a-zA-Z ]+$/", $name)){
        $error = "Name should contain only alphabets";
    }

    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email format";
    }

    elseif(strlen($pass) < 6){
        $error = "Password must be at least 6 characters";
    }

    elseif($pass !== $cpass){
        $error = "Passwords do not match";
    }

    else {

        $name  = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);
        $pass  = mysqli_real_escape_string($conn, $pass);

        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already registered";
        } else {

            $query = "INSERT INTO users (name, email, password)
                      VALUES ('$name', '$email', '$pass')";

            if (mysqli_query($conn, $query)) {
                $success = "Registration successful. Please login.";
            } else {
                $error = "Registration failed.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}
.container {
    width: 350px;
    margin: 60px auto;
    background: white;
    padding: 25px;
    border-radius: 5px;
    text-align: center;
}
h2 { margin-bottom: 20px; }
input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
}
button {
    width: 100%;
    padding: 10px;
    background: green;
    color: white;
    border: none;
    cursor: pointer;
    margin-top: 10px;
}
.home-btn { background: #232f3e; }
.error { color: red; margin-bottom: 10px; }
.success { color: green; margin-bottom: 10px; }
a {
    text-decoration: none;
    color: #232f3e;
    font-weight: bold;
    display: block;
    margin-top: 15px;
}
</style>

</head>

<body>

<div class="container">
<h2>Register</h2>

<?php if ($error) { ?>
    <div class="error"><?php echo $error; ?></div>
<?php } ?>

<?php if ($success) { ?>
    <div class="success"><?php echo $success; ?></div>
<?php } ?>

<form method="post">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <button type="submit">Register</button>
</form>

<button class="home-btn" onclick="window.location.href='index.php'">
    Go to Home
</button>

<a href="login.php">Already have an account? Login</a>
</div>

</body>
</html>