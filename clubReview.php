<?php
session_start();
require_once 'DBconnect.php';
if (isset($_GET['clubId']) && isset($_GET['cName'])) {
    $clubId = $_GET['clubId'];
    $cName = $_GET['cName'];
} else {
    header("Location: club.php");
}
// write sql from here

$sql = "SELECT u.name ,c.comment, c.date FROM clubreview c JOIN userprofile u ON c.userId = u.userId WHERE c.clubId=$clubId;";
// $sql = "SELECT * FROM clubreview WHERE clubId=`$clubId`";
$result = mysqli_query($conn, $sql);
// $arr = mysqli_fetch_array($result);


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
    <!-- import navbar!!! -->
    <?php require_once '_navBarDashboard.php'; ?>

    <div class="container my-5  d-flex justify-content-around row-hl">
        <h1><?php echo $cName ?> Review</h1>
        <!-- <h1 >Write Review</h1> -->

        <button onclick="document.location='addClubReview.php?clubId=<?php echo $clubId ?>&cName=<?php echo $cName ?>'"
            class="btn btn-primary">Add a
            Review</button>
        <!-- <button onclick="document.location='courses.php'" class="btn btn-primary">Join now</button> -->
    </div>

    <?php
    while ($row = mysqli_fetch_array($result)) {
        ?>
        <div class="card border-primary container mb-2">
            <div class="card-body">
                <h4 class="card-title">Resource Author: <?php echo $row[0] ?></h4>
                <p class="card-subtitle">posted on <?php echo $row[2] ?></p>

                <p class="card-text"><?php echo $row[1] ?> </p>
            </div>
        </div>
        <?php
    }
    ?>


</body>

</html>