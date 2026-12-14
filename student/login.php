<?php
session_start();
include("../db/connection.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM students 
              WHERE email='$email' 
              AND password='$password' 
              AND status='Approved'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

        $_SESSION['student_id'] = $row['id'];
        $_SESSION['student_name'] = $row['name'];

        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Email / Password or Not Approved');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body{
             background: linear-gradient(135deg, #4b5291, #009281);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        form{
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0px 0px 20px rgba(0,0,0,0.3);
            /* margin-left: 300px; */
            margin : 0 auto;
            margin-top: 20px;
        }
        .text-center {
            text-align: center;
            /* margin-bottom: 20px; */
            margin-top: -150px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h4 class="text-center">Student Login</h4>

    <form method="POST">
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <button name="login" class="btn btn-primary w-100">Login</button>
    </form>
</div>

</body>
</html>
