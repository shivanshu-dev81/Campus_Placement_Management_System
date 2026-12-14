<?php
include("../db/connection.php");

$result = mysqli_query($conn, "SELECT * FROM staff");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Placement Staff</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-dark bg-success">
  <div class="container">
    <a href="dashboard.php" class="navbar-brand">← Back to Dashboard</a>
  </div>
</nav>

<div class="container mt-4">
    <a href="add_staff.php" class="btn btn-primary mb-3">➕ Add Staff</a>
    <h4>Placement Staff List</h4>

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td>
                    <a href="delete_staff.php?id=<?php echo $row['id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete?')">
                       Remove
                    </a>
                    
                </td>
            </tr>
        <?php } ?>
        </tbody>

    </table>
</div>

</body>
</html>