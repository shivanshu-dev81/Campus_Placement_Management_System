<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            /* background-color: darkblue; */
            background: linear-gradient(135deg, #5f67b0, #004e92);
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
<body >

<div class="container mt-5">
    <h3 class="text-center"> Student Registration</h3>

    <form method="POST" >
        <input type="text" name="name" class="form-control mb-2" placeholder="Full Name">
        <input type="email" name="email" class="form-control mb-2" placeholder="Email">
        <input type="text" name="course" class="form-control mb-2" placeholder="Course">
        <input type="text" name="skills" class="form-control mb-2" placeholder="Skills">
        <input type="password" name="password" class="form-control mb-2" placeholder="Password">

        <button name="submit" class="btn btn-success w-100">Register</button>
    </form>
</div>
<?php
include("../db/connection.php");

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $skills = $_POST['skills'];
    $password = $_POST['password'];

    $query = "INSERT INTO students (name,email,course,skills,password)
              VALUES ('$name','$email','$course','$skills','$password')";

    if(mysqli_query($conn,$query)){
        echo "<script>alert('Registration Successful');</script>";
    }
}
?>


</body>
</html>
