
<?php
session_start();
include("../db/connection.php");

// Check Admin Login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Update Application Status
if (isset($_GET['id']) && isset($_GET['status'])) {

    $id = (int) $_GET['id'];
    $status = $_GET['status'];

    if (in_array($status, ['Selected', 'Rejected'])) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE applications SET status = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: manage_application.php");
    exit();
}

// Fetch Applications
$query = "
SELECT
    applications.id,
    students.name,
    students.email,
    placements.company,
    placements.job_role,
    applications.status
FROM applications
JOIN students ON applications.student_id = students.id
JOIN placements ON applications.placement_id = placements.id
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Applications</title>
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-4">

    <h3 class="mb-4">Manage Placement Applications</h3>

    <table class="table table-bordered table-striped">

        <tr>
            <th>Student Name</th>
            <th>Email</th>
            <th>Company</th>
            <th>Job Role</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['company']); ?></td>
            <td><?php echo htmlspecialchars($row['job_role']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>

            <td>
                <a class="btn btn-success btn-sm"
                   href="manage_application.php?id=<?php echo $row['id']; ?>&status=Selected">
                   Select
                </a>

                <a class="btn btn-danger btn-sm"
                   href="manage_application.php?id=<?php echo $row['id']; ?>&status=Rejected">
                   Reject
                </a>
            </td>
        </tr>

        <?php
            }
        } else {
        ?>

        <tr>
            <td colspan="6" class="text-center">
                No Applications Found
            </td>
        </tr>

        <?php } ?>

    </table>

    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>

</div>

</body>
</html>
