<?php
session_start();
require_once 'DBconnect.php';
// echo "<script>alert('Fired');</script>";
// echo "<script>console.log($_POST[hEmail]);</script>";

if (isset($_POST['iReview']) && isset($_POST['courseId']) && isset($_POST['cCode'])) {
    $iReview = $_POST['iReview'];
    $cId = $_POST['courseId'];
    $cCode = $_POST['cCode'];
    $uId = $_SESSION['userId'];

    $sql = "INSERT INTO `coursereview`(`userId`, `courseId`, `text`) VALUES ($uId, $cId, '$iReview');";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Course Review Added!!!.')</script>";
    } else{
        echo "<script>alert('Something went wrong!!!.')</script>";
    }
    header("refresh:0;url=courseReview.php?courseId=$cId&cCode=$cCode");
    // easy for 1st sem students
}
?>
