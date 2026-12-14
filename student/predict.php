<?php
$result = "";

if(isset($_POST['predict'])){
    $skills = strtolower($_POST['skills']);
    $course = strtolower($_POST['course']);
    $percentage = $_POST['percentage'];

    // Simple AI Logic
    if($percentage >= 75 && (strpos($skills, 'java') !== false || strpos($skills, 'python') !== false)){
        $result = "🎯 High Chance of Placement";
    }
    else if($percentage >= 60){
        $result = "👍 Medium Chance of Placement";
    }
    else{
        $result = "⚠️ Low Chance of Placement";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>AI Placement Prediction</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">
    <h3 class="text-center">🤖 AI Placement Prediction</h3>

    <form method="POST">
        <input type="text" name="course" class="form-control mb-2" placeholder="Enter Course (BCA, BTech etc)" required>

        <input type="text" name="skills" class="form-control mb-2" placeholder="Enter Skills (Java, Python etc)" required>

        <input type="number" name="percentage" class="form-control mb-2" placeholder="Enter Percentage" required>

        <button name="predict" class="btn btn-dark w-100">Predict</button>
    </form>

    <?php if($result != ""){ ?>
        <div class="alert alert-info mt-3 text-center">
            <strong><?php echo $result; ?></strong>
        </div>
    <?php } ?>

</div>

</body>
</html>