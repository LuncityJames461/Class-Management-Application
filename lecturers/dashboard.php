<?php
$page_title = "Lecturer Dashboard";
require_once '../includes/header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get lecturer's classes
$query = "SELECT c.*, COUNT(e.id) as student_count 
          FROM classes c 
          LEFT JOIN enrollments e ON c.id = e.class_id 
          WHERE c.lecturer_id = :lecturer_id 
          GROUP BY c.id 
          ORDER BY c.created_at DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(":lecturer_id", $_SESSION['user_id']);
$stmt->execute();
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard-header">
    <h1>Lecturer Dashboard</h1>
    <a href="create_class.php" class="btn btn-primary">Create New Class</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Classes</h3>
        <p class="stat-number"><?php echo count($classes); ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Students</h3>
        <p class="stat-number">
            <?php 
            $total_students = 0;
            foreach ($classes as $class) {
                $total_students += $class['student_count'];
            }
            echo $total_students;
            ?>
        </p>
    </div>
</div>

<div class="classes-section">
    <h2>My Classes</h2>
    <?php if (empty($classes)): ?>
        <p>No classes created yet. <a href="create_class.php">Create your first class</a>.</p>
    <?php else: ?>
        <div class="classes-grid">
            <?php foreach ($classes as $class): ?>
                <div class="class-card">
                    <h3><?php echo htmlspecialchars($class['class_name']); ?></h3>
                    <p class="class-code"><?php echo htmlspecialchars($class['class_code']); ?></p>
                    <p class="class-schedule"><?php echo htmlspecialchars($class['schedule_day'] . ' at ' . $class['schedule_time']); ?></p>
                    <p class="class-students"><?php echo $class['student_count']; ?> students enrolled</p>
                    <div class="class-actions">
                        <a href="attendance.php?class_id=<?php echo $class['id']; ?>" class="btn btn-sm">Attendance</a>
                        <a href="grades.php?class_id=<?php echo $class['id']; ?>" class="btn btn-sm">Grades</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>