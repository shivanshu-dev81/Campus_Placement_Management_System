<?php
include("../db/connection.php");

$id = $_GET['id'];

// Delete query
mysqli_query($conn, "DELETE FROM staff WHERE id='$id'");

// Redirect back
header("Location: manage_staff.php");
?>