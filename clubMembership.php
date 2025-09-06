<?php
session_start();
require_once 'DBconnect.php';
$uId = $_SESSION['userId'];
$sql = "SELECT c.cName, m.joinDate, m.position FROM membership m JOIN club c ON m.clubId=c.clubId WHERE userId=$uId AND endDate IS NULL;";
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
<!-- <script>alert('');</script> -->

<body>
    <!-- import navbar!!! -->
    <?php require_once "_navBarDashboard.php" ?>

    <div class="container mt-3">
        <h2>All active club memebership</h2>
    </div>
    <?php
    if (mysqli_num_rows($result) === 0) {
        echo "<div class=\"container mt-3 text-danger\"><h4>You need to join a club to use this page!!</h4></div>";
    }
    while ($row = mysqli_fetch_array($result)) { ?>
        <div class="card container mt-5">
            <div class="card-body">
                <h4 class="card-title">
                    club Name: <?php echo $row[0] ?>
                </h4>
                <h7 class="card-subtitle text-muted">
                    Position: <?php echo $row[2] ?>
                </h7>
                <br>
                <h7 class="card-subtitle text-muted">Join date: <?php echo $row[1] ?> </h7>
            </div>
        </div>
        <?php
    }
    ?>
    <!-- SELECT c.clubId, c.cName FROM club c WHERE c.clubId is not IN (SELECT m.clubId FROM membership m WHERE userId = x); -->
    <div class="container mt-5">
        N.B you need to have an active membership to use this page!!!
    </div>

</body>

</html>