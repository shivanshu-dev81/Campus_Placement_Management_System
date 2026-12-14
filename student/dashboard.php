<?php
session_start();
include("../db/connection.php");

$student_id = $_SESSION['student_id'];

// Total Applied
$total = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM applications WHERE student_id='$student_id'"))['total'];

// Selected
$selected = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM applications WHERE student_id='$student_id' AND status='Selected'"))['total'];

// Rejected
$rejected = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM applications WHERE student_id='$student_id' AND status='Rejected'"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body {
    background: linear-gradient(135deg, #1d2671, #c33764);
    color: white;
}

.card {
    border-radius: 15px;
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.05);
}

.btn {
    border-radius: 10px;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand">🎓 Student Dashboard</span>
    <a href="../index.php" class="btn btn-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-4">

<h4>👋 Welcome <?php echo $_SESSION['student_name']; ?></h4>

<!-- 🔥 STATS CARDS -->
<div class="row mt-4 text-center">

    <div class="col-md-4">
        <div class="card bg-primary p-3">
            <h5>Total Applied</h5>
            <h2><?php echo $total; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success p-3">
            <h5>Selected</h5>
            <h2><?php echo $selected; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-danger p-3">
            <h5>Rejected</h5>
            <h2><?php echo $rejected; ?></h2>
        </div>
    </div>

</div>

<!-- 🔥 ACTION BUTTONS -->
<div class="row mt-5 text-center">

    <div class="col-md-3">
        <a href="search_placement.php" class="btn btn-success w-100">🔍 Search Job</a>
    </div>

    <div class="col-md-3">
        <a href="view_applied.php" class="btn btn-info w-100">📄 Applied Jobs</a>
    </div>

    <div class="col-md-3">
        <a href="view_result.php" class="btn btn-warning w-100">🏆 View Result</a>
    </div>

    <div class="col-md-3">
        <a href="predict.php" class="btn w-100" style="background: linear-gradient(45deg, #ff6600, #ffcc00); color:white;">
            🤖 AI Prediction
        </a>
    </div>

</div>

</div>

</body>
</html>