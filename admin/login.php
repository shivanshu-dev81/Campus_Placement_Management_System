<?php
session_start();
include("../db/connection.php");

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result)==1){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body {
    background: linear-gradient(135deg, #000428, #004e92);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-box {
    background: white;
    padding: 30px;
    border-radius: 15px;
    width: 350px;
    box-shadow: 0px 0px 20px rgba(0,0,0,0.3);
}

.login-box h3 {
    text-align: center;
    margin-bottom: 20px;
}

.btn {
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="login-box">
    <h3>🛠️ Admin Login</h3>

    <form method="POST">
        <input type="text" name="username" class="form-control mb-3" placeholder="Enter Username" required>

        <input type="password" name="password" class="form-control mb-3" placeholder="Enter Password" required>

        <button name="login" class="btn btn-dark w-100">Login</button>
    </form>
</div>

</body>
</html>