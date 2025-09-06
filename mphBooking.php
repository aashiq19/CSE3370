<?php
session_start();
require_once 'DBconnect.php';
$dt = date('Y-m-d');
$uId = $_SESSION['userId'];
$sql = "SELECT c.cName, c.clubId FROM membership m JOIN club c ON m.clubId=c.clubId WHERE userId=$uId AND endDate IS NULL;";
$result = mysqli_query($conn, $sql);
$amPm = 'AM';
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

    <div class="container mt-3">
        <form action="mphBooking-action.php" method="POST">
            <div class="form-group">
                <?php
                if (mysqli_num_rows($result) === 0) {
                    echo "<div class=\"container mt-3 text-danger\"><h4>You need to join a club to Book MPH!!</h4></div>";
                }
                ?>
                <select class="form-control" name="cId" required>
                    <option value="">
                        Select for which you want to book
                    </option>
                    <?php while ($row = mysqli_fetch_array($result)) { ?>
                        <option value="<?php echo $row[1] ?>"> <?php echo $row[0] ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <select class="form-control" name="time" id="time" required>
                    <?php
                    $sql2 = "SELECT slot FROM mphbookings WHERE bookdate='$dt'";
                    $result2 = mysqli_query($conn, $sql2);
                    if (mysqli_num_rows($result2) >= 8) {
                        echo "<div class=\"container mt-3 text-danger\"><h4>Sorry all the slot is booked!!</h4></div>";
                    }
                    $bookedArray = array_fill(0, 8, false);
                    while ($row = mysqli_fetch_array($result2)) {
                        $tmp = (int) $row[0];
                        if ($tmp >= 10)
                            $bookedArray[$tmp - 10] = true;
                        else
                            $bookedArray[$tmp + 2] = true;
                    }
                    for ($i = 0; $i < 8; $i++) {
                        if ($bookedArray[$i] === true)
                            continue;

                        if ($i <= 2) {
                            $tmp = $i + 10;
                        } else {
                            $tmp = $i - 2;
                        }
                        if ($tmp == 10 || $tmp == 11) {
                            $amPm = 'AM';
                        } else {
                            $amPm = 'PM';
                        }
                        ?>
                        <option value="<?php echo $tmp ?>"><?php echo $tmp ?>:00<?php echo $amPm ?></option>
                    <?php
                    } ?>

                </select>
                <?php {
                } ?>
                <input type="hidden" name="dt" value="<?php echo $dt; ?>">
            </div>
            <!-- <button class="btn btn-primary btn-lg" type="submit">Submit</button> -->
            <button class="btn btn-primary btn-block" type="submit" name="submit">Book</button>
        </form>
    </div>
    <div class="container mt-5">
        N.B you need to have an active membership of a club to book MPH
        <br> Booking is available for 10 AM to 5 PM
        <br> <span class="text-danger">*</span>Each slot is of 1 hours!!!
    </div>
</body>

</html>