<?php
session_start();
require_once 'DBconnect.php';
// echo "<script>alert('Fired');</script>";
// echo "<script>console.log($_POST[hEmail]);</script>";
$cId = $_POST['cId'];
$time = $_POST['time'];
$dt = $_POST['dt'];
if (isset($_POST['cId']) && isset($_POST['time']) && isset($_POST['dt'])) {
    $cId = $_POST['cId'];
    $time = $_POST['time'];
    $dt = $_POST['dt'];


    $sql = "INSERT INTO `mphbookings`(`clubId`, `bookdate`, `slot`) VALUES ($cId, '$dt', '$time')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Booking sucessfull!!!.')</script>";
    } else {
        echo "<script>alert('Book unsucessfull!!!.')</script>";
    }

}
header("refresh:0;url=mphBooking.php");
?>