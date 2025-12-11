<?php
$page_title = "Enroll in Classes";
require_once '../includes/header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';

// Handle enrollment
if ($_POST && isset($_POST['class_id'])) {
    $class_id = sanitizeInput($_POST['class_id']);
    
    try {
        // Check if already enrolled
        $check_query = "SELECT * FROM enrollments WHERE student_id = :student_id AND class_id = :class_id";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(":student_id", $_SESSION['user_id']);
        $check_stmt->bindParam(":class_id", $class_id);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() > 0) {
            $error = 'You are already enrolled in this class.';
        } else {
            // Check class capacity
            $capacity_query = "SELECT c.max_students, COUNT(e.id) as current_enrollment 
                             FROM classes c 
                             LEFT JOIN enrollments e ON c.id = e.class_id 
                             WHERE c.id = :class_id 
                             GROUP BY c.id";
            $capacity_stmt = $db->prepare($capacity_query);
            $capacity_stmt->bindParam(":class_id", $class_id);
            $capacity_stmt->execute();
            $class_info = $capacity_stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($class_info && $class_info['current_enrollment'] >= $class_info['max_students']) {
                $error = 'This class has reached its maximum capacity.';
            } else {
                // Enroll student
                $enroll_query = "INSERT INTO enrollments (student_id, class_id) VALUES (:student_id, :class_id)";
                $enroll_stmt = $db->prepare($enroll_query);
                $enroll_stmt->bindParam(":student_id", $_SESSION['user_id']);
                $enroll_stmt->bindParam(":class_id", $class_id);
                $enroll_stmt->execute();
                $success = 'Successfully enrolled in class!';
            }
        }
    } catch (Exception $e) {
        $error = 'Error enrolling in class: ' . $e->getMessage();
    }
}

// Get available classes (not already enrolled in)
$query = "SELECT c.*, u.first_name, u.last_name, 
                 COUNT(e.id) as current_enrollment
          FROM classes c 
          JOIN users u ON c.lecturer_id = u.id 
          LEFT JOIN enrollments e ON c.id = e.class_id 
          WHERE c.id NOT IN (
              SELECT class_id FROM enrollments WHERE student_id = :student_id
          )
          GROUP BY c.id 
          HAVING current_enrollment < c.max_students
          ORDER BY c.class_name";
$stmt = $db->prepare($query);
$stmt->bindParam(":student_id", $_SESSION['user_id']);
$stmt->execute();
$available_classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>Enroll in Classes</h1>
    <a href="dashboard.php" class="btn btn-outline">Back to Dashboard</a>
</div>

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="enroll-container">
    <h2>Available Classes</h2>
    
    <?php if (empty($available_classes)): ?>
        <p>No available classes to enroll in, or you're already enrolled in all classes.</p>
    <?php else: ?>
        <div class="classes-grid">
            <?php foreach ($available_classes as $class): ?>
                <div class="class-card">
                    <h3><?php echo htmlspecialchars($class['class_name']); ?></h3>
                    <p class="class-code"><?php echo htmlspecialchars($class['class_code']); ?></p>
                    <p class="class-lecturer">Lecturer: <?php echo htmlspecialchars($class['first_name'] . ' ' . $class['last_name']); ?></p>
                    <p class="class-schedule"><?php echo htmlspecialchars($class['schedule_day'] . ' at ' . $class['schedule_time']); ?></p>
                    <p class="class-description"><?php echo htmlspecialchars($class['description']); ?></p>
                    <div class="class-meta">
                        <span><?php echo $class['credits']; ?> credits</span>
                        <span><?php echo $class['current_enrollment']; ?>/<?php echo $class['max_students']; ?> students</span>
                    </div>
                    <form method="POST" action="" class="enroll-form">
                        <input type="hidden" name="class_id" value="<?php echo $class['id']; ?>">
                        <button type="submit" class="btn btn-primary">Enroll</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>