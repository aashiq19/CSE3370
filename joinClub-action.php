<?php
session_start();
require_once 'DBconnect.php';
if (isset($_POST['clubId'])) {
    $club = $_POST['clubId'];

    $uId = $_SESSION['userId'];
    $uName = $_SESSION['name'];

    $dt = date('Y-m-d');

    $sql = "INSERT INTO membership(`userId`, `clubId`, `joinDate`) VALUES ($uId, $club, '$dt');";
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        $sql = "UPDATE `club` SET `totalMember` = totalMember + 1 WHERE clubId = $club";
        $result = mysqli_query($conn, $sql);
        echo "<script>alert('Done!!!')</script>";
    } else {
        echo "<script>alert('Something went wrong!')</script>";
    }
} else {
    echo "<script>alert('Something went!')</script>";
}
header("refresh:0;url=joinClub.php?");
?>