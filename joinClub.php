<?php
session_start();
require_once 'DBconnect.php';
$uId = $_SESSION['userId'];
$sql = "SELECT c.clubId, c.cName FROM club c WHERE c.clubId NOT IN (SELECT m.clubId FROM membership m WHERE userId = $uId);";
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
    <?php require_once "_navBarDashboard.php" ?>

    <div class="container mt-3">
        <h4>Club joining portal</h4>
        <form action="joinClub-action.php" method="POST">
            <div class="form-group">
                <select class="form-control" name="clubId" required>
                    <option value="">Select club you want to join</option>
                    <?php
                    while ($row = mysqli_fetch_array($result)) {
                        ?>
                        <option value="<?php echo $row[0] ?>"><?php echo $row[1] ?></option>
                        <?php
                    }
                    ?>
                </select>
            </div>
            <button class="btn btn-primary btn-block" type="submit" name="submit">Join</button>
        </form>

    </div>

</body>
</html>