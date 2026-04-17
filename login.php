<?php
session_start();
include("db.php");

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if(empty($email) || empty($password)){
        $error = "All fields are required";
    }

    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email format";
    }

    else{

        $email = mysqli_real_escape_string($conn, $email);
        $password = mysqli_real_escape_string($conn, $password);
        $role = mysqli_real_escape_string($conn, $role);

        $query = mysqli_query($conn,"
        SELECT * FROM users
        WHERE email='$email'
        AND password='$password'
        AND role='$role'
        ");

        if(mysqli_num_rows($query)==1){

            $user=mysqli_fetch_assoc($query);

            $_SESSION['user_id']=$user['id'];
            $_SESSION['role']=$user['role'];

            if($role=="admin"){
                header("Location: admin.php");
            }else{
                header("Location: index.php");
            }

            exit();

        }else{
            $error="Invalid credentials";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body{
margin:0;
font-family:Arial;
background:#f4f4f4;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.login-box{
width:350px;
background:white;
padding:30px;
border-radius:8px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.tabs{
display:flex;
margin-bottom:20px;
}

.tab{
flex:1;
padding:10px;
text-align:center;
cursor:pointer;
background:#ddd;
border-radius:5px;
margin-right:5px;
}

.tab.active{
background:#232f3e;
color:white;
}

input{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:12px;
background:#232f3e;
color:white;
border:none;
border-radius:5px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#3a4a5a;
}

.home-btn{
width:100%;
padding:12px;
margin-top:10px;
background:#333;
color:white;
border:none;
border-radius:5px;
font-size:16px;
cursor:pointer;
text-decoration:none;
display:block;
text-align:center;
}

.home-btn:hover{
background:#555;
}

.error{
color:red;
text-align:center;
}
</style>

<script>
function selectRole(role){

document.getElementById("role").value=role;

document.getElementById("userTab").classList.remove("active");
document.getElementById("adminTab").classList.remove("active");

if(role=="user"){
document.getElementById("userTab").classList.add("active");
}else{
document.getElementById("adminTab").classList.add("active");
}
}
</script>

</head>

<body>

<div class="login-box">

<div class="tabs">

<div id="userTab" class="tab active" onclick="selectRole('user')">
USER
</div>

<div id="adminTab" class="tab" onclick="selectRole('admin')">
ADMIN
</div>

</div>

<?php if(isset($error)){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="hidden" name="role" id="role" value="user">

<input type="text" name="username" placeholder="Email Address" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Sign In</button>

</form>

<a href="index.php" class="home-btn">← Back to Home</a>

</div>

</body>
</html>