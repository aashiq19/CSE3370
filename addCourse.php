<?php
session_start();
require_once 'DBconnect.php';
if ($_SESSION['email'] !== 'admin@mpw.com')
    header("Location: dashboard.php");
$sql = "SELECT * FROM course";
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

    <div class="container mt-3">
        <form action="addCourse-action.php" method="POST">
            <div class="form-group">
                <label for="name">Course Code</label>
                <input class="form-control" name="cCode" placeholder="Course Code" required>
            </div>
            <div class="form-group">
                <label for="email">Course Name</label>
                <input class="form-control" name="cName" placeholder="Course Name" required>
            </div>
            <div class="form-group">
                <label for="email">Course Credit</label>
                <input class="form-control" name="cCredit" placeholder="Course Credit" required>
            </div>
            <div class="form-group">
                <label for="email">Course Description</label>
                <textarea class="form-control" name="cDescription" placeholder="Course Description" required></textarea>
            </div>
            <div class="form-group">
                <label for="email">Course Department</label>
                <input class="form-control" name="Dpt" placeholder="Course Department" required>
            </div>
            <button class="btn btn-primary btn-block" name="submit">Add</button>
        </form>

    </div>

</body>

</html>