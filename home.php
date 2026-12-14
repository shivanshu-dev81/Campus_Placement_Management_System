<!DOCTYPE html>
<html>
<head>
    <title>Login Selection</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        .bg{
            width: 100%;
            height: 100vh;
            position: absolute;
            z-index: -1;
            opacity: 0.9;

      }

      .col-md-3 a {
          font-size: 18px;
          padding: 15px 0;
          margin-bottom: 20px;
      }
      .navbar-brand {
          font-size: 24px;
          font-weight: bold;
          
            
      }
      .container1 {
          /* margin-top: 8px; */
          background: rgba(188, 55, 55, 0.8);
          /* text-align: center; */
          justify-content: center;
          /* padding: 10px; */
      }
      .container {
          
          padding: 40px;
          /* border-radius: 10px; */
      }
    </style>
</head>

<body>
    <img class="bg" src="bg.jpg" alt="VBSPU">

<nav class="navbar navbar-dark bg-orange">
  <div class="container1">
    
        <div class="navbar-brand">Campus Placement </div>
        
  </div>
</nav>

<div class="container mt-5">
    <!-- <h3 class="text-center">Choose Option</h3> -->

    <div class="row text-center mt-4">

        <!-- Student Registration -->
        <div class="col-md-3">
            <a href="student/registration.php" class="btn btn-primary w-100">
                Student Registration
            </a>
        </div>

        <!-- Student Login (NEW) -->
        <div class="col-md-3">
            <a href="student/login.php" class="btn btn-info w-100">
                Student Login
            </a>
        </div>

        <!-- Admin Login -->
        <div class="col-md-3">
            <a href="admin/login.php" class="btn btn-success w-100">
                Admin Login
            </a>
        </div>

        <!-- Staff Login -->
        <div class="col-md-3">
            <a href="staff/login.php" class="btn btn-warning w-100">
                Placement Staff Login
            </a>
        </div>

    </div>
</div>

</body>
</html>