<!DOCTYPE html>
<html>
<head>
    <title>Create Placement</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-dark bg-success">
  <div class="container">
    <a href="dashboard.php" class="navbar-brand">← Back to Dashboard</a>
  </div>
</nav>

<div class="container mt-4">
    <h4>Create New Placement</h4>

    <form method="POST" action="create_placement.php">
        <div class="mb-3">
            <label>Company Name</label>
            <input type="text" name="company" class="form-control">
        </div>

        <div class="mb-3">
            <label>Job Role</label>
            <input type="text" name="job_role" class="form-control">
        </div>

        <div class="mb-3">
            <label>Eligibility</label>
            <input type="text" name="eligibility" class="form-control">
        </div>

        <div class="mb-3">
            <label>Last Date to Apply</label>
            <input type="date" name="last_date" class="form-control">
        </div>

        <button name="submit" class="btn btn-primary w-100">Create Placement</button>
    </form>


</div>

        <?php
include("../db/connection.php");

if(isset($_POST['submit'])){
    $company = $_POST['company'];
    $job_role = $_POST['job_role'];
    $eligibility = $_POST['eligibility'];
    $last_date = $_POST['last_date'];

    $query = "INSERT INTO placements (company, job_role, eligibility, last_date)
              VALUES ('$company','$job_role','$eligibility','$last_date')";

    if(mysqli_query($conn, $query)){
        echo "<script>alert('Placement Created Successfully');</script>";
    }
}
?>


</body>
</html>
