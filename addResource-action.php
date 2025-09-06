<?php
session_start();
require_once 'DBconnect.php';

if (isset($_POST['title']) && isset($_POST['cId']) && isset($_POST['cCode'])) {
    // Sanitize input data
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $link = mysqli_real_escape_string($conn, $_POST['link'] ?? '');
    $notes = mysqli_real_escape_string($conn, $_POST['notes'] ?? '');
    $academic_material = mysqli_real_escape_string($conn, $_POST['academic_material'] ?? '');
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $topic = mysqli_real_escape_string($conn, $_POST['topic'] ?? '');
    $cId = $_POST['cId'];
    $cCode = $_POST['cCode'];
    $uId = $_SESSION['userId'];
    $uName = $_SESSION['name'];
    
    // Handle file upload
    $fileName = '';
    $filePath = '';
    $fileType = '';
    $fileSize = 0;
    
    if (isset($_FILES['resource_file']) && $_FILES['resource_file']['error'] == 0) {
        $uploadDir = 'uploads/resources/';
        $fileInfo = pathinfo($_FILES['resource_file']['name']);
        $fileExtension = strtolower($fileInfo['extension']);
        
        // Validate file type
        if ($fileExtension === 'pdf') {
            // Validate file size (10MB max)
            if ($_FILES['resource_file']['size'] <= 10 * 1024 * 1024) {
                // Generate unique filename
                $fileName = $fileInfo['filename'] . '_' . time() . '.' . $fileExtension;
                $filePath = $uploadDir . $fileName;
                $fileType = $_FILES['resource_file']['type'];
                $fileSize = $_FILES['resource_file']['size'];
                
                // Move uploaded file
                if (!move_uploaded_file($_FILES['resource_file']['tmp_name'], $filePath)) {
                    echo "<script>alert('File upload failed!')</script>";
                    header("refresh:0;url=courseResourceView.php?courseId=$cId&cCode=$cCode");
                    exit();
                }
            } else {
                echo "<script>alert('File size too large! Maximum 10MB allowed.')</script>";
                header("refresh:0;url=courseResourceView.php?courseId=$cId&cCode=$cCode");
                exit();
            }
        } else {
            echo "<script>alert('Only PDF files are allowed!')</script>";
            header("refresh:0;url=courseResourceView.php?courseId=$cId&cCode=$cCode");
            exit();
        }
    }

    // Check if we have the enhanced schema or need to use the old one
    $checkColumns = "SHOW COLUMNS FROM resources LIKE 'title'";
    $columnResult = mysqli_query($conn, $checkColumns);
    
    if (mysqli_num_rows($columnResult) > 0) {
        // Check if file columns exist
        $checkFileColumns = "SHOW COLUMNS FROM resources LIKE 'file_name'";
        $fileColumnResult = mysqli_query($conn, $checkFileColumns);
        
        if (mysqli_num_rows($fileColumnResult) > 0) {
            // Enhanced schema with file support
            $fileName = mysqli_real_escape_string($conn, $fileName);
            $filePath = mysqli_real_escape_string($conn, $filePath);
            $fileType = mysqli_real_escape_string($conn, $fileType);
            
            $sql = "INSERT INTO resources (`userId`, `courseId`, `title`, `link`, `notes`, `academic_material`, `category`, `topic`, `file_name`, `file_path`, `file_type`, `file_size`) 
                    VALUES ($uId, $cId, '$title', '$link', '$notes', '$academic_material', '$category', '$topic', '$fileName', '$filePath', '$fileType', $fileSize)";
        } else {
            // Enhanced schema without file support
            $sql = "INSERT INTO resources (`userId`, `courseId`, `title`, `link`, `notes`, `academic_material`, `category`, `topic`) 
                    VALUES ($uId, $cId, '$title', '$link', '$notes', '$academic_material', '$category', '$topic')";
        }
    } else {
        // Fallback to old schema - combine all fields into text
        $combinedText = "Title: $title\n";
        if (!empty($link)) $combinedText .= "Link: $link\n";
        if (!empty($notes)) $combinedText .= "Notes: $notes\n";
        if (!empty($academic_material)) $combinedText .= "Academic Material: $academic_material\n";
        if (!empty($category)) $combinedText .= "Category: $category\n";
        if (!empty($topic)) $combinedText .= "Topic: $topic\n";
        if (!empty($fileName)) $combinedText .= "File: $fileName\n";
        
        $combinedText = mysqli_real_escape_string($conn, $combinedText);
        $sql = "INSERT INTO resources (`userId`, `courseId`, `text`) VALUES ($uId, $cId, '$combinedText')";
    }
    
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Resource shared successfully!')</script>";
    } else {
        echo "<script>alert('Something went wrong: " . mysqli_error($conn) . "')</script>";
    }
    header("refresh:0;url=courseResourceView.php?courseId=$cId&cCode=$cCode");
} else {
    echo "<script>alert('Please fill in all required fields!')</script>";
    header("refresh:0;url=courseResourceView.php?");
}
?>