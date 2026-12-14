<!DOCTYPE html>
<html>
<head>
    <title>Welcome Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1') no-repeat center center/cover;
            height: 100vh;
            color: white;
        }

        .overlay {
            background: rgba(0,0,0,0.7);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
        }

        h1 {
            font-size: 60px;
            font-weight: bold;
        }

        h2 {
            font-size: 22px;
            margin-top: 10px;
            text-transform: uppercase;
            

        }

        .btn-custom {
            margin-top: 30px;
            font-size: 20px;
            padding: 10px 30px;
        }

        .bg{
            width: 100%;
            height: 100vh;
            position: absolute;
            z-index: -1;
            opacity: 0.9;

        }
    </style>
</head>

<body>
    <img class="bg" src="bg.jpg" alt="VBSPU">

<div class="overlay">

     <h2>
        VEER BAHADUR SINGH PURVANCHAL UNIVERSITY - JAUNPUR <br>
        (UTTAR PRADESH) 222001
    </h2>

    <h1>WELCOME</h1>
    <h2><u> CAMPUS PLACEMENT </u></h2>

   

    <a href="home.php" class="btn btn-warning btn-custom">
        New Registration
    </a>

    <a href="home.php" class="btn btn-warning btn-custom">
        login
    </a>
</div>

</body>
</html>