<?php
include("../db/connection.php");

$id = $_GET['id'];

$query = "UPDATE students SET status='Approved' WHERE id='$id'";
mysqli_query($conn, $query);

header("Location: manage_students.php");
?>
