<?php
$page_title = "Student Dashboard";
require_once '../includes/header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get student's enrolled classes
$query = "SELECT c.*, e.enrolled_at 
          FROM enrollments e 
          JOIN classes c ON e.class_id = c.id 
          WHERE e.student_id = :student_id 
          ORDER BY c.schedule_day, c.schedule_time";
$stmt = $db->prepare($query);
$stmt->bindParam(":student_id", $_SESSION['user_id']);
$stmt->execute();
$enrolled_classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recent grades
$query = "SELECT g.*, c.class_name 
          FROM grades g 
          JOIN classes c ON g.class_id = c.id 
          WHERE g.student_id = :student_id 
          ORDER BY g.graded_at DESC 
          LIMIT 5";
$stmt = $db->prepare($query);
$stmt->bindParam(":student_id", $_SESSION['user_id']);
$stmt->execute();
$recent_grades = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate overall average
$query = "SELECT AVG(g.grade) as overall_average 
          FROM grades g 
          WHERE g.student_id = :student_id";
$stmt = $db->prepare($query);
$stmt->bindParam(":student_id", $_SESSION['user_id']);
$stmt->execute();
$overall_avg = $stmt->fetch(PDO::FETCH_ASSOC)['overall_average'];
?>

<div class="dashboard-header">
    <h1>Student Dashboard</h1>
    <a href="enroll.php" class="btn btn-primary">Enroll in Classes</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Enrolled Classes</h3>
        <p class="stat-number"><?php echo count($enrolled_classes); ?></p>
    </div>
    <div class="stat-card">
        <h3>Overall Average</h3>
        <p class="stat-number">
            <?php echo $overall_avg ? number_format($overall_avg, 2) . '%' : 'N/A'; ?>
        </p>
    </div>
    <div class="stat-card">
        <h3>Credits</h3>
        <p class="stat-number">
            <?php 
            $total_credits = 0;
            foreach ($enrolled_classes as $class) {
                $total_credits += $class['credits'];
            }
            echo $total_credits;
            ?>
        </p>
    </div>
</div>

<div class="dashboard-sections">
    <div class="section">
        <h2>My Classes</h2>
        <?php if (empty($enrolled_classes)): ?>
            <p>You are not enrolled in any classes yet. <a href="enroll.php">Enroll in classes</a> to get started.</p>
        <?php else: ?>
            <div class="classes-grid">
                <?php foreach ($enrolled_classes as $class): ?>
                    <div class="class-card">
                        <h3><?php echo htmlspecialchars($class['class_name']); ?></h3>
                        <p class="class-code"><?php echo htmlspecialchars($class['class_code']); ?></p>
                        <p class="class-schedule"><?php echo htmlspecialchars($class['schedule_day'] . ' at ' . $class['schedule_time']); ?></p>
                        <p class="class-credits"><?php echo $class['credits']; ?> credits</p>
                        <div class="class-actions">
                            <a href="progress.php?class_id=<?php echo $class['id']; ?>" class="btn btn-sm">View Progress</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="section">
        <h2>Recent Grades</h2>
        <?php if (empty($recent_grades)): ?>
            <p>No grades recorded yet.</p>
        <?php else: ?>
            <div class="grades-list">
                <?php foreach ($recent_grades as $grade): ?>
                    <div class="grade-item">
                        <div class="grade-info">
                            <strong><?php echo htmlspecialchars($grade['class_name']); ?></strong>
                            <span><?php echo htmlspecialchars($grade['assignment_name']); ?></span>
                        </div>
                        <div class="grade-value">
                            <span class="grade-number"><?php echo number_format($grade['grade'], 2); ?>%</span>
                            <small><?php echo date('M j', strtotime($grade['graded_at'])); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>