<?php
session_start();
require_once 'DBconnect.php';
if (isset($_GET['courseId']) && isset($_GET['cCode'])) {
    $cId = $_GET['courseId'];
    $cCode = $_GET['cCode'];
} else {
    // header("Location: courses.php");
}
// write sql from here
$sql = "SELECT * FROM Resources";
$result = mysqli_query($conn, $sql);
// $arr = mysqli_fetch_array($result);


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

     <div class="container my-5  d-flex justify-content-around row-hl">
        <h1><?php echo $cCode ?> Resources</h1>
        <!-- <h1 >Write Review</h1> -->
    </div>

    <div class="container mt-3">
        <form action="addResource-action.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Resource Title *</label>
                <input type="text" class="form-control" name="title" id="title" placeholder="Enter a descriptive title for your resource" required>
            </div>
            
            <div class="form-group">
                <label for="link">Resource Link</label>
                <input type="url" class="form-control" name="link" id="link" placeholder="https://example.com (optional)">
                <small class="form-text text-muted">Share useful links, tutorials, or online resources</small>
            </div>
            
            <div class="form-group">
                <label for="notes">Notes & Description</label>
                <textarea class="form-control" name="notes" id="notes" rows="4" placeholder="Add your notes, explanations, or additional context here"></textarea>
                <small class="form-text text-muted">Share your insights, study notes, or helpful explanations</small>
            </div>
            
            <div class="form-group">
                <label for="academic_material">Academic Material</label>
                <textarea class="form-control" name="academic_material" id="academic_material" rows="3" placeholder="Share academic materials, formulas, concepts, or study guides"></textarea>
                <small class="form-text text-muted">Include formulas, concepts, study guides, or other academic content</small>
            </div>
            
            <div class="form-group">
                <label for="resource_file">Upload PDF File</label>
                <input type="file" class="form-control-file" name="resource_file" id="resource_file" accept=".pdf">
                <small class="form-text text-muted">Upload PDF files (lecture notes, assignments, study guides, etc.) - Max size: 10MB</small>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select class="form-control" name="category" id="category" required>
                            <option value="">Select a category</option>
                            <option value="Lecture Notes">Lecture Notes</option>
                            <option value="Tutorial">Tutorial</option>
                            <option value="Assignment">Assignment</option>
                            <option value="Exam Prep">Exam Prep</option>
                            <option value="Reference">Reference</option>
                            <option value="Code Examples">Code Examples</option>
                            <option value="Study Guide">Study Guide</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="topic">Topic/Tag</label>
                        <input type="text" class="form-control" name="topic" id="topic" placeholder="e.g., Arrays, Functions, OOP">
                        <small class="form-text text-muted">Add specific topics or tags for better organization</small>
                    </div>
                </div>
            </div>
            
            <input type="hidden" name="cId" value="<?php echo $cId; ?>">
            <input type="hidden" name="cCode" value="<?php echo $cCode; ?>">
            
            <div class="form-group">
                <button class="btn btn-primary btn-block" type="submit" value="submit">
                    <i class="fas fa-share"></i> Share Resource
                </button>
            </div>
        </form>
    </div>


</body>

</html>