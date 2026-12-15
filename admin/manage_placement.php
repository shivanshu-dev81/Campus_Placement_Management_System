
<?php
include("../db/connection.php");

$result = mysqli_query($conn, "SELECT * FROM placements");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Placements</title>
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a href="dashboard.php" class="navbar-brand">
            ← Back to Dashboard
        </a>
    </div>
</nav>

<div class="container mt-4">

    <a href="add_placement.php" class="btn btn-primary mb-3">
        ➕ Add Placement
    </a>

    <h4>Placement List</h4>

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Company</th>
                <th>Job Role</th>
                <th>Eligibility</th>
                <th>Last Date</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td><?php echo htmlspecialchars($row['company']); ?></td>
                <td><?php echo htmlspecialchars($row['job_role']); ?></td>
                <td><?php echo htmlspecialchars($row['eligibility']); ?></td>
                <td><?php echo htmlspecialchars($row['last_date']); ?></td>
            </tr>
        <?php } ?>
        </tbody>

    </table>

</div>

</body>
</html>
