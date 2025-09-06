<?php
session_start();

require_once 'DBconnect.php';
if ($_SESSION['email'] !== 'admin@mpw.com')
    header("Location: dashboard.php");
if (isset($_POST['cName']) && isset($_POST['cDes']) && isset($_POST['cRoom'])) {
    $cName = $_POST['cName'];
    $cDes = $_POST['cDes'];
    $cRoom = $_POST['cRoom'];


    $sql = "INSERT INTO `club`(`cName`, `description`, `clubRoom` ) VALUES ('$cName','$cDes','$cDes');";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Done!!!')</script>";
    } else {
        echo "<script>alert('Something went wrong!')</script>";
    }
} else {
    echo "<script>alert('Something went!')</script>";
}
header("refresh:0;url=dashboard.php");
?>