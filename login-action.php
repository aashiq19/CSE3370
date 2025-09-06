<?php
session_start();
require_once 'DBconnect.php';
// echo "<script>alert('Fired');</script>";
// echo "<script>console.log($_POST[hEmail]);</script>";

if (isset($_POST['hEmail']) && isset($_POST['hPass'])) {
    $userName = mysqli_real_escape_string($conn, $_POST['hEmail']);
    $iPass = mysqli_real_escape_string($conn, $_POST['hPass']);
    // $userName = $_POST['email'];
    // $password = $_POST['uPass'];

    $sql = "SELECT * FROM userprofile WHERE email = '$userName' AND password = '$iPass'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['userId'] = $user['userId']; 
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        // echo "welcome " . $user['name'] . " ";

        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid username or pass.')</script>";
        header("refresh:0;url=login.php");
        // header("Location: login.php");
        // echo "Invalid username or pass. <a href=\"login.php\"> click here to redirect</a> or wait for 3 seconds!!!";
    }
}
?>