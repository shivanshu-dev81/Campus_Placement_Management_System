<?php
include("../db/connection.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <a href="dashboard.php" class="navbar-brand">← Back to Dashboard</a>
  </div>
</nav>

<div class="container mt-4">
    <h4>Student List</h4>

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $query = "SELECT * FROM students";
        $result = mysqli_query($conn, $query);

        while($row = mysqli_fetch_assoc($result)){
        ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['course']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td>
                    <?php if($row['status'] == 'Pending'){ ?>
                        <a href="approve_student.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-success btn-sm">
                           Approve
                        </a>
                    <?php } else { ?>
                        <button class="btn btn-secondary btn-sm" disabled>
                            Approved
                        </button>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
