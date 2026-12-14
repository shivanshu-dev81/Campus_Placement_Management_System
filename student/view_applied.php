<?php
session_start();
include("../db/connection.php");

$student_id = $_SESSION['student_id'];

$query = "
SELECT placements.company, placements.job_role, applications.status
FROM applications
JOIN placements ON applications.placement_id = placements.id
WHERE applications.student_id='$student_id'
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Applied Jobs</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-4">
    <h4>Your Applied Jobs</h4>

    <table class="table table-bordered">
        <tr>
            <th>Company</th>
            <th>Job Role</th>
            <th>Status</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['company']; ?></td>
            <td><?php echo $row['job_role']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>