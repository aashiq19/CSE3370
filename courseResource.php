<?php
session_start();
require_once 'DBconnect.php';
$sql = "SELECT * FROM course";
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

    <!-- <div class="container mt-5 pt-5">
    </div> -->
    <?php
    while ($row = mysqli_fetch_array($result)) { 
        $courseId = $row[0];
        $courseCode = $row[1];
        $courseName = $row[2];
        $credit = $row[3];
        $description = $row[4];
        $department = $row[5];
        
        // Get resource count for this course
        $resourceCountSql = "SELECT COUNT(*) as resource_count FROM resources WHERE courseId = $courseId";
        $resourceCountResult = mysqli_query($conn, $resourceCountSql);
        $resourceCount = mysqli_fetch_array($resourceCountResult)[0];
        
        // Get recent resources for preview
        $recentResourcesSql = "SELECT r.title, r.category, u.name, r.created_date 
                              FROM resources r 
                              JOIN userprofile u ON r.userId = u.userId 
                              WHERE r.courseId = $courseId 
                              ORDER BY r.created_date DESC 
                              LIMIT 3";
        $recentResourcesResult = mysqli_query($conn, $recentResourcesSql);
        ?>
        <div class="card container mt-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="card-title text-primary"><?php echo htmlspecialchars($courseCode); ?>: <?php echo htmlspecialchars($courseName); ?></h4>
                        <p class="text-muted mb-2">
                            <strong>Department:</strong> <?php echo htmlspecialchars($department); ?> | 
                            <strong>Credits:</strong> <?php echo $credit; ?> | 
                            <strong>Resources:</strong> <span class="badge badge-info"><?php echo $resourceCount; ?></span>
                        </p>
                        <?php if (!empty($description)): ?>
                            <p class="card-text"><?php echo htmlspecialchars(substr($description, 0, 200)) . (strlen($description) > 200 ? '...' : ''); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4 text-right">
                        <a class="btn btn-primary btn-lg" 
                           onclick="window.location.href='courseResourceView.php?courseId=<?php echo $courseId ?>&cCode=<?php echo $courseCode ?>'">
                            View Resources
                        </a>
                    </div>
                </div>
                
                <?php if ($resourceCount > 0 && mysqli_num_rows($recentResourcesResult) > 0): ?>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="text-muted">Recent Resources:</h6>
                            <div class="row">
                                <?php while ($recentResource = mysqli_fetch_array($recentResourcesResult)): ?>
                                    <div class="col-md-4">
                                        <div class="card border-light">
                                            <div class="card-body p-2">
                                                <h6 class="card-title small mb-1"><?php echo htmlspecialchars($recentResource[0]); ?></h6>
                                                <p class="card-text small text-muted mb-1">
                                                    <span class="badge badge-secondary"><?php echo htmlspecialchars($recentResource[1]); ?></span>
                                                </p>
                                                <p class="card-text small text-muted mb-0">
                                                    by <?php echo htmlspecialchars($recentResource[2]); ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
    ?>
</body>

</html>