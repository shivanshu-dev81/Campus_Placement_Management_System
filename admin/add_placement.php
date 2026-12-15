
<?php
include("../db/connection.php");

if(isset($_POST['submit'])) {

    $company = $_POST['company'];
    $job_role = $_POST['job_role'];
    $eligibility = $_POST['eligibility'];
    $last_date = $_POST['last_date'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO placements (company, job_role, eligibility, last_date)
         VALUES (?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "ssss",
        $company, $job_role, $eligibility, $last_date);

    if(mysqli_stmt_execute($stmt)) {
        echo "<script>
        alert('Placement Added Successfully');
        window.location='manage_placement.php';
        </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Placement</title>
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h3>Add New Placement</h3>

    <form method="POST">

        <input type="text" name="company"
        class="form-control mb-3"
        placeholder="Company Name" required>

        <input type="text" name="job_role"
        class="form-control mb-3"
        placeholder="Job Role" required>

        <input type="text" name="eligibility"
        class="form-control mb-3"
        placeholder="Eligibility" required>

        <label>Last Date</label>
        <input type="date" name="last_date"
        class="form-control mb-3" required>

        <button type="submit" name="submit"
        class="btn btn-success">Add Placement</button>

        <a href="dashboard.php" class="btn btn-secondary">Back</a>

    </form>
</div>

</body>
</html>
