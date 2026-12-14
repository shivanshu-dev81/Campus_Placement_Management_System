<?php
session_start();
include("../db/connection.php");

$student_id = $_SESSION['student_id'];
$placement_id = $_GET['pid'];

// Check already applied
$check = "SELECT * FROM applications 
          WHERE student_id='$student_id' 
          AND placement_id='$placement_id'";
$res = mysqli_query($conn, $check);

if(mysqli_num_rows($res) > 0){
    echo "<script>alert('Already Applied'); window.location='search_placement.php';</script>";
    exit();
}

// Insert application
$query = "INSERT INTO applications (student_id, placement_id) 
          VALUES ('$student_id','$placement_id')";

if(mysqli_query($conn, $query)){
    echo "<script>alert('Applied Successfully'); window.location='search_placement.php';</script>";
}
?>