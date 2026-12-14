<?php
include("../db/connection.php");

$query = "
SELECT applications.id AS app_id, applications.status,
       students.name AS student_name,
       placements.company, placements.job_role
FROM applications
JOIN students ON applications.student_id = students.id
JOIN placements ON applications.placement_id = placements.id
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Result</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body {
    background: linear-gradient(135deg, #2c3e50, #4ca1af);
    color: white;
}

.table {
    background: white;
    color: black;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a href="dashboard.php" class="navbar-brand">← Back</a>
  </div>
</nav>

<div class="container mt-4">
    <h4>📊 Update Placement Result</h4>

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Student Name</th>
                <th>Company</th>
                <th>Job Role</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td><?php echo $row['student_name']; ?></td>
                <td><?php echo $row['company']; ?></td>
                <td><?php echo $row['job_role']; ?></td>

                <!-- STATUS -->
                <td>
                    <?php 
                    if($row['status'] == 'Selected'){
                        echo "<span class='text-success fw-bold'>Selected</span>";
                    } elseif($row['status'] == 'Rejected'){
                        echo "<span class='text-danger fw-bold'>Rejected</span>";
                    } else {
                        echo "<span class='text-warning fw-bold'>Pending</span>";
                    }
                    ?>
                </td>

                <!-- ACTION -->
                <td>
                    <a href="update_status.php?id=<?php echo $row['app_id']; ?>&s=Selected"
                       class="btn btn-success btn-sm">Select</a>

                    <a href="update_status.php?id=<?php echo $row['app_id']; ?>&s=Rejected"
                       class="btn btn-danger btn-sm">Reject</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>