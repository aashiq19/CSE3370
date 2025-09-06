<?php
session_start();
require_once 'DBconnect.php';
if (isset($_GET['clubId']) && isset($_GET['cName'])) {
    $clubId = $_GET['clubId'];
    $cName = $_GET['cName'];
} else {
    // header("Location: courses.php");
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
    </div>

    <div class="container mt-3">
        <form action="addClubReview-action.php" method="POST">
            <div class="form-group">
                <label for="r">Share your thoughts</label>
                <textarea class="form-control" name="clubReview" placeholder="Write your review here"></textarea>
            </div>
            <input type="hidden" name="clubId" value="<?php echo $clubId; ?>">
            <input type="hidden" name="clubName" value="<?php echo $cName; ?>">

            <!-- <button class="btn btn-primary btn-lg" type="submit">Submit</button> -->
            <button class="btn btn-primary btn-block" type="submit" name="Submit">Post</button>
        </form>
    </div>

</body>

</html>