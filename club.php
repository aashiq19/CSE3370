<?php
session_start();
require_once 'DBconnect.php';
$sql = "SELECT * FROM club";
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

    <!-- <div class="container mt-5 pt-5">
    </div> -->
    <?php
    while ($row = mysqli_fetch_array($result)) { ?>
        <div class="card container mt-5">
            <div class="card-body">
                <h4 class="card-title"><?php echo $row[1] ?> </h4>
                <h7 class="card-subtitle text-muted">
                    Club Room: <?php echo $row[3] ?>
                    <br>
                    Member count: <?php echo $row[4] ?>
                </h7>
                <hr>
                <p class="card-text"> <?php echo $row[2] ?> </p>
                <a class="btn btn-outline-primary"
                    onclick="window.location.href='clubReview.php?clubId=<?php echo $row[0] ?>&cName=<?php echo $row[1] ?>' ">Club Review
                </a>
            </div>

        </div>
        <?php
    }
    ?>
</body>

</html>