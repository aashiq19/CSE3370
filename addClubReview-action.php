<?php
session_start();
require_once 'DBconnect.php';
if (isset($_POST['clubReview']) && isset($_POST['clubId']) && isset($_POST['clubName'])) {
    $clubReview = $_POST['clubReview'];
    $cId = $_POST['clubId'];
    $cName = $_POST['clubName'];

    $uId = $_SESSION['userId'];
    $uName = $_SESSION['name'];

    $dt = date('Y-m-d');


    $sql = "INSERT INTO clubreview( `userId`, `clubId`, `comment`, `date`) VALUES ( $uId, $cId, '$clubReview','$dt');";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Done!!!')</script>";
    } else {
        echo "<script>alert('Something went wrong!')</script>";
    }
    header("refresh:0;url=clubReview.php?clubId=$cId&cName=$cName");
} else {
    echo "<script>alert('Something went!')</script>";
    header("refresh:0;url=club.php?");
}
?>