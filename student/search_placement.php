<?php
include("../db/connection.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Placement</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-dark bg-success">
  <div class="container">
    <a href="dashboard.php" class="navbar-brand">← Back to Dashboard</a>
  </div>
</nav>

<div class="container mt-4">
    <h4>Available Placements</h4>

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Company</th>
                <th>Job Role</th>
                <th>Eligibility</th>
                <th>Last Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $query = "SELECT * FROM placements";
        $result = mysqli_query($conn, $query);

        while($row = mysqli_fetch_assoc($result)){
        ?>
            <tr>
                <td><?php echo $row['company']; ?></td>
                <td><?php echo $row['job_role']; ?></td>
                <td><?php echo $row['eligibility']; ?></td>
                <td><?php echo $row['last_date']; ?></td>
                <td>
                   <a href="apply.php?pid=<?php echo $row['id']; ?>" 
   class="btn btn-primary btn-sm">
   Apply
</a>

                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
