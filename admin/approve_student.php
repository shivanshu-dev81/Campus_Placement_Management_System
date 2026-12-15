
<?php
include("../db/connection.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = (int) $_GET['id'];

    $stmt = mysqli_prepare($conn,
        "UPDATE students SET status='Approved' WHERE id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: manage_student.php");
exit();
?>
