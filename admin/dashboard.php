<?php
session_start();

// Check Admin Login
if (!isset($_SESSION['admin'])) {
    header("Location: ../home.php");
    exit();
}

include("../db/connection.php");

// Total Students
$students = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM students"))['total'];

// Approved Students
$approved = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM students WHERE status='Approved'"))['total'];

// Pending Students
$pending = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM students WHERE status='Pending'"))['total'];

// Total Staff
$staff = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM staff"))['total'];

// Total Applications
$total_applications = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM applications"))['total'];

// Selected Applications
$selected = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM applications WHERE status='Selected'"))['total'];

// Rejected Applications
$rejected = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM applications WHERE status='Rejected'"))['total'];

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body {
    background: linear-gradient(135deg, #000428, #004e92);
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
    <span class="navbar-brand">🛠️ Admin Dashboard</span>
    <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-4">

<h4>👋 Welcome Admin</h4>

<!-- 🔥 STATS -->
<div class="row mt-4 text-center">

    <div class="col-md-3">
        <div class="card bg-primary p-3">
            <h5>Total Students</h5>
            <h2><?php echo $students; ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success p-3">
            <h5>Approved</h5>
            <h2><?php echo $approved; ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning p-3">
            <h5>Pending</h5>
            <h2><?php echo $pending; ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info p-3">
            <h5>Staff Members</h5>
            <h2><?php echo $staff; ?></h2>
        </div>
    </div>

</div>

<!-- APPLICATION STATISTICS -->
<div class="row mt-4 text-center">

    <div class="col-md-4">
        <div class="card bg-dark text-white p-3">
            <h5>Total Applications</h5>
            <h2><?php echo $total_applications; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white p-3">
            <h5>Selected Applications</h5>
            <h2><?php echo $selected; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-danger text-white p-3">
            <h5>Rejected Applications</h5>
            <h2><?php echo $rejected; ?></h2>
        </div>
    </div>

</div>

<!-- 🔥 ACTION BUTTONS -->
<div class="row mt-5 g-3 text-center">

    
    <div class="col-md-4">
        <a href="manage_student.php" class="btn btn-primary w-100">
            👨‍🎓 Manage Students
        </a>
    </div>
    
    <div class="col-md-4">
        <a href="manage_staff.php" class="btn btn-success w-100">
            🧑‍💼 Manage Staff
        </a>
    </div>
    
    <div class="col-md-4 ">
        <a href="manage_placement.php" class="btn btn-warning w-100">
        💼 Manage Placements
        </a>
    </div>

    <div class="col-md-4">
        <a href="manage_application.php" class="btn btn-danger w-100">
            📋 Manage Applications
        </a>
    </div>

</div>

</body>
</html>