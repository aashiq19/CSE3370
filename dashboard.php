<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSE 370</title>
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body>
    <!-- <nav class="navbar navbar-expand-sm navbar-light bg-light"> -->
    <!-- <nav class="navbar sticky-top navbar-expand-sm navbar-dark bg-primary mb-30">
        <div class="container">

            <a class="navbar-brand" href="dashboard.php">BRACU MPH</a>

            <ul class="navbar-nav">
                <li class="nav-item nav-link">Welcome, <?php echo $_SESSION['name'] ?> </li>
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Log out</a>
                </li>
            </ul>

        </div>
    </nav> -->
    <!-- import navbar!!! -->
    <?php require_once "_navBarDashboard.php" ?>


    <div class="container mt-5 pt-5">
        <button onclick="document.location='courses.php'" class="btn btn-lg btn-outline-primary m-2">Course
            Review</button>
        <button onclick="document.location='courseResource.php'" class="btn btn-lg btn-outline-primary m-2">Course
            Resources</button>
        <button onclick="document.location='mphBooking.php'" class="btn btn-lg btn-outline-primary m-2">MPH
            Booking</button>
        <button onclick="document.location='club.php'" class="btn btn-lg btn-outline-primary m-2">Club
            Information</button>
        <button onclick="document.location='clubReviewlist.php'" class="btn btn-lg btn-outline-primary m-2">Club
            Review</button>
        <button onclick="document.location='joinClub.php'" class="btn btn-lg btn-outline-primary m-2">Join a
            club</button>
        <button onclick="document.location='clubMembership.php'" class="btn btn-lg btn-outline-primary m-2">Club
            memebership</button>
        <?php
        if ($_SESSION["email"] == "admin@mpw.com")
            require_once "adminDash.php";
        ?>
    </div>
</body>

</html>