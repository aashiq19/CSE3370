<?php
session_start();
require_once 'DBconnect.php';

if (!isset($_POST['resourceId']) || !isset($_POST['courseId']) || !isset($_POST['cCode'])) {
    echo "<script>alert('Missing required parameters!')</script>";
    header("refresh:0;url=courseResource.php");
    exit();
}

$resourceId = $_POST['resourceId'];
$courseId = $_POST['courseId'];
$courseCode = $_POST['cCode'];

// Check if we have the enhanced schema
$checkColumns = "SHOW COLUMNS FROM resources LIKE 'title'";
$columnResult = mysqli_query($conn, $checkColumns);

if (mysqli_num_rows($columnResult) > 0) {
    // Enhanced schema - update with new fields
    if (isset($_POST['title']) && isset($_POST['category'])) {
        // Sanitize input data
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $link = mysqli_real_escape_string($conn, $_POST['link'] ?? '');
        $notes = mysqli_real_escape_string($conn, $_POST['notes'] ?? '');
        $academic_material = mysqli_real_escape_string($conn, $_POST['academic_material'] ?? '');
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        $topic = mysqli_real_escape_string($conn, $_POST['topic'] ?? '');
        
        // Verify ownership before updating
        $checkOwnership = "SELECT userId, file_path FROM resources WHERE resourceId = $resourceId";
        $ownershipResult = mysqli_query($conn, $checkOwnership);
        $owner = mysqli_fetch_array($ownershipResult);
        
        if ($_SESSION['userId'] == $owner[0] || $_SESSION['email'] == 'admin@mpw.com') {
            $updateFields = "title = '$title',
                            link = '$link',
                            notes = '$notes',
                            academic_material = '$academic_material',
                            category = '$category',
                            topic = '$topic'";
            
            // Handle file upload
            if (isset($_FILES['resource_file']) && $_FILES['resource_file']['error'] == 0) {
                $uploadDir = 'uploads/resources/';
                $fileInfo = pathinfo($_FILES['resource_file']['name']);
                $fileExtension = strtolower($fileInfo['extension']);
                
                // Validate file type
                if ($fileExtension === 'pdf') {
                    // Validate file size (10MB max)
                    if ($_FILES['resource_file']['size'] <= 10 * 1024 * 1024) {
                        // Delete old file if exists
                        if (!empty($owner[1]) && file_exists($owner[1])) {
                            unlink($owner[1]);
                        }
                        
                        // Generate unique filename
                        $fileName = $fileInfo['filename'] . '_' . time() . '.' . $fileExtension;
                        $filePath = $uploadDir . $fileName;
                        $fileType = $_FILES['resource_file']['type'];
                        $fileSize = $_FILES['resource_file']['size'];
                        
                        // Move uploaded file
                        if (move_uploaded_file($_FILES['resource_file']['tmp_name'], $filePath)) {
                            $fileName = mysqli_real_escape_string($conn, $fileName);
                            $filePath = mysqli_real_escape_string($conn, $filePath);
                            $fileType = mysqli_real_escape_string($conn, $fileType);
                            
                            $updateFields .= ", file_name = '$fileName', file_path = '$filePath', file_type = '$fileType', file_size = $fileSize";
                        } else {
                            echo "<script>alert('File upload failed!')</script>";
                            header("refresh:0;url=courseResourceView.php?courseId=$courseId&cCode=$courseCode");
                            exit();
                        }
                    } else {
                        echo "<script>alert('File size too large! Maximum 10MB allowed.')</script>";
                        header("refresh:0;url=courseResourceView.php?courseId=$courseId&cCode=$courseCode");
                        exit();
                    }
                } else {
                    echo "<script>alert('Only PDF files are allowed!')</script>";
                    header("refresh:0;url=courseResourceView.php?courseId=$courseId&cCode=$courseCode");
                    exit();
                }
            }
            
            $sql = "UPDATE resources SET $updateFields, updated_date = CURRENT_TIMESTAMP WHERE resourceId = $resourceId";
            
            $result = mysqli_query($conn, $sql);
            
            if ($result) {
                echo "<script>alert('Resource updated successfully!')</script>";
            } else {
                echo "<script>alert('Something went wrong: " . mysqli_error($conn) . "')</script>";
            }
        } else {
            echo "<script>alert('You are not authorized to edit this resource!')</script>";
        }
    } else {
        echo "<script>alert('Please fill in all required fields!')</script>";
    }
} else {
    // Fallback to old schema
    if (isset($_POST['text'])) {
        $text = mysqli_real_escape_string($conn, $_POST['text']);
        
        // Verify ownership before updating
        $checkOwnership = "SELECT userId FROM resources WHERE resourceId = $resourceId";
        $ownershipResult = mysqli_query($conn, $checkOwnership);
        $owner = mysqli_fetch_array($ownershipResult);
        
        if ($_SESSION['userId'] == $owner[0] || $_SESSION['email'] == 'admin@mpw.com') {
            $sql = "UPDATE resources SET text = '$text' WHERE resourceId = $resourceId";
            $result = mysqli_query($conn, $sql);
            
            if ($result) {
                echo "<script>alert('Resource updated successfully!')</script>";
            } else {
                echo "<script>alert('Something went wrong: " . mysqli_error($conn) . "')</script>";
            }
        } else {
            echo "<script>alert('You are not authorized to edit this resource!')</script>";
        }
    } else {
        echo "<script>alert('Please fill in all required fields!')</script>";
    }
}

header("refresh:0;url=courseResourceView.php?courseId=$courseId&cCode=$courseCode");
?>
