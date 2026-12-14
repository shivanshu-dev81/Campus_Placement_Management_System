<?php
include("../db/connection.php");

$app_id = $_GET['id'];
$status = $_GET['s'];

$query = "UPDATE applications SET status='$status' WHERE id='$app_id'";
mysqli_query($conn, $query);

header("Location: view_application.php");
?>
