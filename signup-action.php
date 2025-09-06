<?php
session_start();
require_once 'DBconnect.php';
// echo "<script>alert('Fired');</script>";
// echo "<script>console.log($_POST[hEmail]);</script>";

if (isset($_POST['iName']) && isset($_POST['iEmail']) && isset($_POST['iPass']) && isset($_POST['iCpass']) && isset($_POST['role'])) {
    $name = mysqli_real_escape_string($conn, $_POST['iName']);
    $email = mysqli_real_escape_string($conn, $_POST['iEmail']);
    $iPass = mysqli_real_escape_string($conn, $_POST['iPass']);
    $cPass = mysqli_real_escape_string($conn, $_POST['iCpass']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    // $userName = $_POST['email'];
    // $password = $_POST['uPass'];

    $sql = "SELECT * FROM userprofile WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($iPass !== $cPass) {
        echo "<script>alert('Password does not match!!!.')</script>";
        header("refresh:0;url=signup.php");
    } else if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Account exist on this email!!!.')</script>";
        header("refresh:0;url=signup.php");
    } else {
        $sql = "INSERT INTO userprofile(name, email, password, role) VALUES ('$name','$email','$iPass','$role')";
        $result = mysqli_query($conn, $sql);

        echo "<script>alert('Account creation sucessfull!!!.')</script>";
        header("refresh:0;url=login.php");
        // exit();
    }
}
?>