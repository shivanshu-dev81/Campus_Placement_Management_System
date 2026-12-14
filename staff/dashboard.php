<?php
include("../db/connection.php");

// Total Placements
$placements = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM placements"))['total'];

// Total Applications
$applications = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM applications"))['total'];

// Selected
$selected = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM applications WHERE status='Selected'"))['total'];

// Rejected
$rejected = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM applications WHERE status='Rejected'"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Staff Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
    background: linear-gradient(135deg, #42275a, #734b6d);
    color: white;
}

.card {
    border-radius: 15px;
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.05);
}
</style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand">🏢 Staff Dashboard</span>
    <a href="../index.php" class="btn btn-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-4">

<h4>👋 Welcome Placement Officer</h4>

<!-- STATS -->
<div class="row mt-4 text-center">

    <div class="col-md-3">
        <div class="card bg-primary p-3">
            <h5>Total Placements</h5>
            <h2><?php echo $placements; ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info p-3">
            <h5>Total Applications</h5>
            <h2><?php echo $applications; ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success p-3">
            <h5>Selected</h5>
            <h2><?php echo $selected; ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-danger p-3">
            <h5>Rejected</h5>
            <h2><?php echo $rejected; ?></h2>
        </div>
    </div>
    <!-- <div class="mt-5">
        <canvas id="myChart"></canvas>
    </div>

    <script>
        const ctx = document.getElementById('myChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Selected', 'Rejected'],
                datasets: [{
                    label: 'Placement Result',
                    data: 
                    borderWidth: 1
                }]
            }
        });
    </script> -->

        <div class="mt-5">
            <canvas id="myChart"></canvas>
        </div>

    <script>
    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Selected', 'Rejected'],
            datasets: [{
                label: 'Placement Result',
                data: [<?php echo $selected; ?>, <?php echo $rejected; ?>],
                borderWidth: 1
            }]
        }
    });
    </script>

    

</div>

<!-- ACTIONS -->
<div class="row mt-5 text-center">

    <div class="col-md-4">
        <a href="create_placement.php" class="btn btn-success w-100">➕ Create Placement</a>
    </div>

    <div class="col-md-4">
        <a href="view_application.php" class="btn btn-dark w-100">📄 View Applications</a>
    </div>

    <div class="col-md-4">
        <a href="update_result.php" class="btn btn-warning w-100">🏆 Update Result</a>
    </div>

</div>

</div>

</body>
</html>