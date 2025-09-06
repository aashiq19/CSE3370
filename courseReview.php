<?php
session_start();
require_once 'DBconnect.php';
if (isset($_GET['courseId']) && isset($_GET['cCode'])) {
    $cId = $_GET['courseId'];
    $cCode = $_GET['cCode'];
} else {
    // header("Location: courses.php");
}
// write sql from here
$sql =  "SELECT u.name, c.text FROM coursereview c JOIN userprofile u ON c.userId = u.userId WHERE courseId=$cId;";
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
        <h1><?php echo $cCode ?> Review</h1>
        <!-- <h1 >Write Review</h1> -->

        <button onclick="document.location='addCourseReview.php?courseId=<?php echo $cId ?>&cCode=<?php echo $cCode ?>'"
            class="btn btn-primary">Add a Review</button>
    </div>

    <?php
    while ($row = mysqli_fetch_array($result)) {
        ?>
        <div class="card border-primary container mb-2">
            <div class="card-body">
                <h4 class="card-title">Reviewer: <?php echo $row[0] ?></h4>
                <p class="card-text"><?php echo $row[1] ?></p>
            </div>
        </div>
        <?php
    }
    ?>


</body>

</html>