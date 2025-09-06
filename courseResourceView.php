<?php
session_start();
require_once 'DBconnect.php';
if (isset($_GET['courseId']) && isset($_GET['cCode'])) {
    $cId = $_GET['courseId'];
    $cCode = $_GET['cCode'];
} else {
    echo "<script>alert('Missing course parameters!')</script>";
    header("refresh:0;url=courseResource.php");
    exit();
}
// Get search and filter parameters
$search = $_GET['search'] ?? '';
$category_filter = $_GET['category_filter'] ?? '';
$topic_filter = $_GET['topic_filter'] ?? '';

// Check if we have the enhanced schema
$checkColumns = "SHOW COLUMNS FROM resources LIKE 'title'";
$columnResult = mysqli_query($conn, $checkColumns);

if (!$columnResult) {
    echo "<script>alert('Database schema check failed: " . mysqli_error($conn) . "')</script>";
    header("refresh:0;url=courseResource.php");
    exit();
}

if (mysqli_num_rows($columnResult) > 0) {
    // Enhanced schema - use new columns with search and filters
    $sql = "SELECT r.resourceId, r.userId, r.title, r.link, r.notes, r.academic_material, r.category, r.topic, r.created_date, u.name, r.file_name, r.file_path, r.file_type, r.file_size
            FROM resources r 
            JOIN userprofile u ON r.userId = u.userId 
            WHERE r.courseId=$cId";
    
    // Add search conditions
    if (!empty($search)) {
        $search = mysqli_real_escape_string($conn, $search);
        $sql .= " AND (r.title LIKE '%$search%' OR r.notes LIKE '%$search%' OR r.topic LIKE '%$search%' OR r.academic_material LIKE '%$search%')";
    }
    
    // Add category filter
    if (!empty($category_filter)) {
        $category_filter = mysqli_real_escape_string($conn, $category_filter);
        $sql .= " AND r.category = '$category_filter'";
    }
    
    // Add topic filter
    if (!empty($topic_filter)) {
        $topic_filter = mysqli_real_escape_string($conn, $topic_filter);
        $sql .= " AND r.topic LIKE '%$topic_filter%'";
    }
    
    $sql .= " ORDER BY r.created_date DESC";
} else {
    // Fallback to old schema with basic search
    $sql = "SELECT r.resourceId, r.text, u.name 
            FROM resources r 
            JOIN userprofile u ON r.userId = u.userId 
            WHERE r.courseId=$cId";
    
    if (!empty($search)) {
        $search = mysqli_real_escape_string($conn, $search);
        $sql .= " AND r.text LIKE '%$search%'";
    }
    
    $sql .= " ORDER BY r.resourceId DESC";
}
$result = mysqli_query($conn, $sql);

if (!$result) {
    echo "<script>alert('Database error: " . mysqli_error($conn) . "')</script>";
    header("refresh:0;url=courseResource.php");
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSE 370</title>
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body>
    <!-- import navbar!!! -->
    <?php require_once '_navBarDashboard.php'; ?>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-8">
                <h1><?php echo $cCode ?> Resources</h1>
            </div>
            <div class="col-md-4 text-right">
                <button onclick="document.location='addResource.php?courseId=<?php echo $cId ?>&cCode=<?php echo $cCode ?>'"
                    class="btn btn-primary">Add a Resource</button>
            </div>
        </div>
        
        <!-- Search and Filter Section -->
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="">
                            <input type="hidden" name="courseId" value="<?php echo $cId; ?>">
                            <input type="hidden" name="cCode" value="<?php echo $cCode; ?>">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="search">Search Resources</label>
                                        <input type="text" class="form-control" name="search" id="search" 
                                               placeholder="Search by title, notes, or topic..." 
                                               value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="category_filter">Filter by Category</label>
                                        <select class="form-control" name="category_filter" id="category_filter">
                                            <option value="">All Categories</option>
                                            <option value="Lecture Notes" <?php echo ($_GET['category_filter'] ?? '') == 'Lecture Notes' ? 'selected' : ''; ?>>Lecture Notes</option>
                                            <option value="Tutorial" <?php echo ($_GET['category_filter'] ?? '') == 'Tutorial' ? 'selected' : ''; ?>>Tutorial</option>
                                            <option value="Assignment" <?php echo ($_GET['category_filter'] ?? '') == 'Assignment' ? 'selected' : ''; ?>>Assignment</option>
                                            <option value="Exam Prep" <?php echo ($_GET['category_filter'] ?? '') == 'Exam Prep' ? 'selected' : ''; ?>>Exam Prep</option>
                                            <option value="Reference" <?php echo ($_GET['category_filter'] ?? '') == 'Reference' ? 'selected' : ''; ?>>Reference</option>
                                            <option value="Code Examples" <?php echo ($_GET['category_filter'] ?? '') == 'Code Examples' ? 'selected' : ''; ?>>Code Examples</option>
                                            <option value="Study Guide" <?php echo ($_GET['category_filter'] ?? '') == 'Study Guide' ? 'selected' : ''; ?>>Study Guide</option>
                                            <option value="Other" <?php echo ($_GET['category_filter'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="topic_filter">Filter by Topic</label>
                                        <input type="text" class="form-control" name="topic_filter" id="topic_filter" 
                                               placeholder="Enter topic/tag..." 
                                               value="<?php echo htmlspecialchars($_GET['topic_filter'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button type="submit" class="btn btn-outline-primary btn-block">Search</button>
                                            <a href="courseResourceView.php?courseId=<?php echo $cId; ?>&cCode=<?php echo $cCode; ?>" 
                                               class="btn btn-outline-secondary btn-block mt-1">Clear</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    // Check if we have enhanced schema
    $checkColumns = "SHOW COLUMNS FROM resources LIKE 'title'";
    $columnResult = mysqli_query($conn, $checkColumns);
    $hasEnhancedSchema = mysqli_num_rows($columnResult) > 0;
    
    if ($hasEnhancedSchema) {
        // Enhanced display
        while ($row = mysqli_fetch_array($result)) {
            $resourceId = $row[0];
            $resourceUserId = $row[1];
            $title = $row[2];
            $link = $row[3];
            $notes = $row[4];
            $academic_material = $row[5];
            $category = $row[6];
            $topic = $row[7];
            $created_date = $row[8];
            $author = $row[9];
            $fileName = isset($row[10]) ? $row[10] : '';
            $filePath = isset($row[11]) ? $row[11] : '';
            $fileType = isset($row[12]) ? $row[12] : '';
            $fileSize = isset($row[13]) ? $row[13] : 0;
            ?>
            <div class="card border-primary container mb-3">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($title); ?></h5>
                        <span class="badge badge-light"><?php echo htmlspecialchars($category); ?></span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <?php if (!empty($link)): ?>
                                <div class="mb-2">
                                    <strong>Link:</strong> 
                                    <a href="<?php echo htmlspecialchars($link); ?>" target="_blank" class="text-primary" rel="noopener noreferrer">
                                        <i class="fas fa-external-link-alt"></i> <?php echo htmlspecialchars($link); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($fileName) && !empty($filePath)): ?>
                                <div class="mb-2">
                                    <strong>Attached File:</strong>
                                    <div class="mt-1">
                                        <a href="<?php echo htmlspecialchars($filePath); ?>" target="_blank" class="btn btn-sm btn-outline-success" rel="noopener noreferrer">
                                            <i class="fas fa-file-pdf"></i> <?php echo htmlspecialchars($fileName); ?>
                                        </a>
                                        <small class="text-muted ml-2">
                                            (<?php echo round($fileSize / 1024, 1); ?> KB)
                                        </small>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($notes)): ?>
                                <div class="mb-2">
                                    <strong>Notes:</strong>
                                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($notes)); ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($academic_material)): ?>
                                <div class="mb-2">
                                    <strong>Academic Material:</strong>
                                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($academic_material)); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">
                                <div><strong>Author:</strong> <?php echo htmlspecialchars($author); ?></div>
                                <div><strong>Date:</strong> <?php echo date('M j, Y', strtotime($created_date)); ?></div>
                                <?php if (!empty($topic)): ?>
                                    <div><strong>Topic:</strong> <?php echo htmlspecialchars($topic); ?></div>
                                <?php endif; ?>
                                
                                <!-- Resource management buttons for owners -->
                                <?php 
                                // Check if current user is the resource owner or admin
                                if ($_SESSION['userId'] == $resourceUserId || $_SESSION['email'] == 'admin@mpw.com'): 
                                ?>
                                    <div class="mt-2">
                                        <a href="editResource.php?resourceId=<?php echo $resourceId; ?>&courseId=<?php echo $cId; ?>&cCode=<?php echo $cCode; ?>" 
                                           class="btn btn-sm btn-outline-warning">Edit</a>
                                        <a href="deleteResource-action.php?resourceId=<?php echo $resourceId; ?>&courseId=<?php echo $cId; ?>&cCode=<?php echo $cCode; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Are you sure you want to delete this resource?')">Delete</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        // Fallback to old display
        while ($row = mysqli_fetch_array($result)) {
            ?>
            <div class="card border-primary container mb-2">
                <div class="card-body">
                    <h4 class="card-title">Resource Author: <?php echo htmlspecialchars($row[2]); ?></h4>
                    <p class="card-text"><?php echo nl2br(htmlspecialchars($row[1])); ?></p>
                </div>
            </div>
            <?php
        }
    }
    ?>


</body>

</html>