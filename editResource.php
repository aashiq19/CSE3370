<?php
session_start();
require_once 'DBconnect.php';

if (!isset($_GET['resourceId']) || !isset($_GET['courseId']) || !isset($_GET['cCode'])) {
    header("Location: courseResource.php");
    exit();
}

$resourceId = $_GET['resourceId'];
$courseId = $_GET['courseId'];
$courseCode = $_GET['cCode'];

// Check if we have the enhanced schema
$checkColumns = "SHOW COLUMNS FROM resources LIKE 'title'";
$columnResult = mysqli_query($conn, $checkColumns);

if (mysqli_num_rows($columnResult) > 0) {
    // Enhanced schema - get resource details
    $sql = "SELECT r.resourceId, r.userId, r.title, r.link, r.notes, r.academic_material, r.category, r.topic, c.courseCode, r.file_name, r.file_path, r.file_type, r.file_size
            FROM resources r 
            JOIN course c ON r.courseId = c.courseId 
            WHERE r.resourceId = $resourceId";
} else {
    // Fallback to old schema
    $sql = "SELECT r.resourceId, r.userId, r.text, c.courseCode 
            FROM resources r 
            JOIN course c ON r.courseId = c.courseId 
            WHERE r.resourceId = $resourceId";
}

$result = mysqli_query($conn, $sql);
$resource = mysqli_fetch_array($result);

// Check if user owns this resource or is admin
if ($_SESSION['userId'] != $resource[1] && $_SESSION['email'] != 'admin@mpw.com') {
    header("Location: courseResourceView.php?courseId=$courseId&cCode=$courseCode");
    exit();
}

$hasEnhancedSchema = mysqli_num_rows($columnResult) > 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource - <?php echo $courseCode; ?></title>
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body>
    <!-- import navbar!!! -->
    <?php require_once '_navBarDashboard.php'; ?>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-8">
                <h1>Edit Resource - <?php echo $courseCode; ?></h1>
            </div>
            <div class="col-md-4 text-right">
                <a href="courseResourceView.php?courseId=<?php echo $courseId; ?>&cCode=<?php echo $courseCode; ?>" 
                   class="btn btn-secondary">Back to Resources</a>
            </div>
        </div>
    </div>

    <div class="container mt-3">
        <form action="editResource-action.php" method="POST" enctype="multipart/form-data">
            <?php if ($hasEnhancedSchema): ?>
                <div class="form-group">
                    <label for="title">Resource Title *</label>
                    <input type="text" class="form-control" name="title" id="title" 
                           placeholder="Enter a descriptive title for your resource" 
                           value="<?php echo htmlspecialchars($resource[2]); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="link">Resource Link</label>
                    <input type="url" class="form-control" name="link" id="link" 
                           placeholder="https://example.com (optional)"
                           value="<?php echo htmlspecialchars($resource[3]); ?>">
                    <small class="form-text text-muted">Share useful links, tutorials, or online resources</small>
                </div>
                
                <div class="form-group">
                    <label for="notes">Notes & Description</label>
                    <textarea class="form-control" name="notes" id="notes" rows="4" 
                              placeholder="Add your notes, explanations, or additional context here"><?php echo htmlspecialchars($resource[4]); ?></textarea>
                    <small class="form-text text-muted">Share your insights, study notes, or helpful explanations</small>
                </div>
                
                <div class="form-group">
                    <label for="academic_material">Academic Material</label>
                    <textarea class="form-control" name="academic_material" id="academic_material" rows="3" 
                              placeholder="Share academic materials, formulas, concepts, or study guides"><?php echo htmlspecialchars($resource[5]); ?></textarea>
                    <small class="form-text text-muted">Include formulas, concepts, study guides, or other academic content</small>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select class="form-control" name="category" id="category" required>
                                <option value="">Select a category</option>
                                <option value="Lecture Notes" <?php echo $resource[6] == 'Lecture Notes' ? 'selected' : ''; ?>>Lecture Notes</option>
                                <option value="Tutorial" <?php echo $resource[6] == 'Tutorial' ? 'selected' : ''; ?>>Tutorial</option>
                                <option value="Assignment" <?php echo $resource[6] == 'Assignment' ? 'selected' : ''; ?>>Assignment</option>
                                <option value="Exam Prep" <?php echo $resource[6] == 'Exam Prep' ? 'selected' : ''; ?>>Exam Prep</option>
                                <option value="Reference" <?php echo $resource[6] == 'Reference' ? 'selected' : ''; ?>>Reference</option>
                                <option value="Code Examples" <?php echo $resource[6] == 'Code Examples' ? 'selected' : ''; ?>>Code Examples</option>
                                <option value="Study Guide" <?php echo $resource[6] == 'Study Guide' ? 'selected' : ''; ?>>Study Guide</option>
                                <option value="Other" <?php echo $resource[6] == 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="topic">Topic/Tag</label>
                            <input type="text" class="form-control" name="topic" id="topic" 
                                   placeholder="e.g., Arrays, Functions, OOP"
                                   value="<?php echo htmlspecialchars($resource[7]); ?>">
                            <small class="form-text text-muted">Add specific topics or tags for better organization</small>
                        </div>
                    </div>
                </div>
                
                <!-- File upload section -->
                <div class="form-group">
                    <label for="resource_file">Upload New PDF File (Optional)</label>
                    <input type="file" class="form-control-file" name="resource_file" id="resource_file" accept=".pdf">
                    <small class="form-text text-muted">Upload a new PDF file to replace the current one - Max size: 10MB</small>
                    
                    <?php if (!empty($resource[9])): ?>
                        <div class="mt-2">
                            <strong>Current File:</strong>
                            <div class="mt-1">
                                <a href="<?php echo htmlspecialchars($resource[10]); ?>" target="_blank" class="btn btn-sm btn-outline-info" rel="noopener noreferrer">
                                    <i class="fas fa-file-pdf"></i> <?php echo htmlspecialchars($resource[9]); ?>
                                </a>
                                <small class="text-muted ml-2">
                                    (<?php echo round($resource[12] / 1024, 1); ?> KB)
                                </small>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Fallback for old schema -->
                <div class="form-group">
                    <label for="text">Resource Content</label>
                    <textarea class="form-control" name="text" id="text" rows="6" 
                              placeholder="Share your resources here" required><?php echo htmlspecialchars($resource[2]); ?></textarea>
                </div>
            <?php endif; ?>
            
            <input type="hidden" name="resourceId" value="<?php echo $resourceId; ?>">
            <input type="hidden" name="courseId" value="<?php echo $courseId; ?>">
            <input type="hidden" name="cCode" value="<?php echo $courseCode; ?>">
            
            <div class="form-group">
                <button class="btn btn-primary btn-block" type="submit" value="submit">
                    <i class="fas fa-save"></i> Update Resource
                </button>
            </div>
        </form>
    </div>

</body>

</html>
