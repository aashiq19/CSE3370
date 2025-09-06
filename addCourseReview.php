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
$sql = "SELECT * FROM ";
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
    </div>

    <div class="container mt-3">
        <form action="addCourseReview-action.php" method="POST">
            <div class="form-group">
                <label for="r">Share your experinces</label>
                <textarea class="form-control" name="iReview" placeholder="Write your review here"></textarea>
            </div>
            <input type="hidden" name="courseId" value="<?php echo $cId; ?>">
            <input type="hidden" name="cCode" value="<?php echo $cCode; ?>">

            <!-- <button class="btn btn-primary btn-lg" type="submit">Submit</button> -->
            <button class="btn btn-primary btn-block" type="submit" name="submit">Add</button>
        </form>
    </div>


</body>

</html>