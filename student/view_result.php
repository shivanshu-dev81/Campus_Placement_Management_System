<?php
session_start();
include("../db/connection.php");

$student_id = $_SESSION['student_id'];

$query = "
SELECT placements.company, placements.job_role, applications.status
FROM applications
JOIN placements ON applications.placement_id = placements.id
WHERE applications.student_id='$student_id'
AND applications.status != 'Pending'
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Placement Result</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-4">
    <h4>Your Placement Result</h4>

    <table class="table table-bordered">
        <tr>
            <th>Company</th>
            <th>Job Role</th>
            <th>Status</th>
        </tr>

        <?php 
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
        ?>
        <tr>
            <td><?php echo $row['company']; ?></td>
            <td><?php echo $row['job_role']; ?></td>
            <td>
                <?php 
                if($row['status'] == 'Selected'){
                    echo "<span class='text-success fw-bold'>Selected</span>";
                } else {
                    echo "<span class='text-danger fw-bold'>Rejected</span>";
                }
                ?>
            </td>
        </tr>
        <?php }} else { ?>
        <tr>
            <td colspan="3" class="text-center">No Results Found</td>
        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>