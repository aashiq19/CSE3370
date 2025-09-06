<?php
session_start();
require_once 'DBconnect.php';
if ($_SESSION['email'] !== 'admin@mpw.com')
    header("Location: dashboard.php");
if (isset($_POST['cCode']) && isset($_POST['cName']) && isset($_POST['cCredit']) && isset($_POST['cDescription']) && isset($_POST['Dpt'])) {
    $cCode = $_POST['cCode'];
    $cName = $_POST['cName'];
    $cCredit = $_POST['cCredit'];
    $cDes = $_POST['cDescription'];
    $dpt = $_POST['Dpt'];


    $sql = "INSERT INTO `course`(`courseCode`, `courseName`, `credit`, `description`, `department`) VALUES ('$cCode', '$cName', '$cCredit' ,'$cDes','$dpt');";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Done!!!')</script>";
    } else {
        echo "<script>alert('Something went wrong!')</script>";
    }
} else {
    echo "<script>alert('Something went!outer')</script>";
}
header("refresh:0;url=dashboard.php");
?>