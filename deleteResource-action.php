<?php
session_start();
require_once 'DBconnect.php';

if (!isset($_GET['resourceId']) || !isset($_GET['courseId']) || !isset($_GET['cCode'])) {
    echo "<script>alert('Missing required parameters!')</script>";
    header("refresh:0;url=courseResource.php");
    exit();
}

$resourceId = $_GET['resourceId'];
$courseId = $_GET['courseId'];
$courseCode = $_GET['cCode'];

// Verify ownership before deleting
$checkOwnership = "SELECT userId, file_path FROM resources WHERE resourceId = $resourceId";
$ownershipResult = mysqli_query($conn, $checkOwnership);

if (mysqli_num_rows($ownershipResult) > 0) {
    $resource = mysqli_fetch_array($ownershipResult);
    $ownerId = $resource[0];
    $filePath = isset($resource[1]) ? $resource[1] : '';
    
    if ($_SESSION['userId'] == $ownerId || $_SESSION['email'] == 'admin@mpw.com') {
        // Delete the uploaded file if it exists
        if (!empty($filePath) && file_exists($filePath)) {
            unlink($filePath);
        }
        
        $sql = "DELETE FROM resources WHERE resourceId = $resourceId";
        $result = mysqli_query($conn, $sql);
        
        if ($result) {
            echo "<script>alert('Resource deleted successfully!')</script>";
        } else {
            echo "<script>alert('Something went wrong: " . mysqli_error($conn) . "')</script>";
        }
    } else {
        echo "<script>alert('You are not authorized to delete this resource!')</script>";
    }
} else {
    echo "<script>alert('Resource not found!')</script>";
}

header("refresh:0;url=courseResourceView.php?courseId=$courseId&cCode=$courseCode");
?>
