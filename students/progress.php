<?php
$page_title = "Class Progress";
require_once '../includes/header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$class_id = $_GET['class_id'] ?? 0;

// Verify student is enrolled in this class
$query = "SELECT c.* 
          FROM enrollments e 
          JOIN classes c ON e.class_id = c.id 
          WHERE e.student_id = :student_id AND e.class_id = :class_id";
$stmt = $db->prepare($query);
$stmt->bindParam(":student_id", $_SESSION['user_id']);
$stmt->bindParam(":class_id", $class_id);
$stmt->execute();
$class = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$class) {
    header("Location: dashboard.php");
    exit;
}

// Get grades for this class
$query = "SELECT * FROM grades 
          WHERE student_id = :student_id AND class_id = :class_id 
          ORDER BY graded_at DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(":student_id", $_SESSION['user_id']);
$stmt->bindParam(":class_id", $class_id);
$stmt->execute();
$grades = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get attendance for this class
$query = "SELECT * FROM attendance 
          WHERE student_id = :student_id AND class_id = :class_id 
          ORDER BY attendance_date DESC 
          LIMIT 20";
$stmt = $db->prepare($query);
$stmt->bindParam(":student_id", $_SESSION['user_id']);
$stmt->bindParam(":class_id", $class_id);
$stmt->execute();
$attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate statistics
$average_grade = 0;
if (!empty($grades)) {
    $total_grade = 0;
    foreach ($grades as $grade) {
        $total_grade += $grade['grade'];
    }
    $average_grade = $total_grade / count($grades);
}

$attendance_stats = ['present' => 0, 'absent' => 0, 'late' => 0];
foreach ($attendance as $record) {
    $attendance_stats[$record['status']]++;
}
$attendance_total = count($attendance);
$attendance_rate = $attendance_total > 0 ? ($attendance_stats['present'] / $attendance_total) * 100 : 0;
?>

<div class="page-header">
    <h1>Progress - <?php echo htmlspecialchars($class['class_name']); ?></h1>
    <a href="dashboard.php" class="btn btn-outline">Back to Dashboard</a>
</div>

<div class="progress-stats">
    <div class="stat-card">
        <h3>Average Grade</h3>
        <p class="stat-number"><?php echo number_format($average_grade, 2); ?>%</p>
    </div>
    <div class="stat-card">
        <h3>Attendance Rate</h3>
        <p class="stat-number"><?php echo number_format($attendance_rate, 1); ?>%</p>
    </div>
    <div class="stat-card">
        <h3>Assignments</h3>
        <p class="stat-number"><?php echo count($grades); ?></p>
    </div>
</div>

<div class="progress-sections">
    <div class="section">
        <h2>Grades</h2>
        <?php if (empty($grades)): ?>
            <p>No grades recorded for this class.</p>
        <?php else: ?>
            <div class="grades-table">
                <table>
                    <thead>
                        <tr>
                            <th>Assignment</th>
                            <th>Grade</th>
                            <th>Max Grade</th>
                            <th>Weight</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($grades as $grade): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($grade['assignment_name']); ?></td>
                                <td><?php echo number_format($grade['grade'], 2); ?>%</td>
                                <td><?php echo number_format($grade['max_grade'], 2); ?>%</td>
                                <td><?php echo number_format($grade['weight'], 1); ?>%</td>
                                <td><?php echo date('M j, Y', strtotime($grade['graded_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="section">
        <h2>Attendance History</h2>
        <?php if (empty($attendance)): ?>
            <p>No attendance records for this class.</p>
        <?php else: ?>
            <div class="attendance-history">
                <?php foreach ($attendance as $record): ?>
                    <div class="attendance-item <?php echo $record['status']; ?>">
                        <span class="attendance-date"><?php echo date('M j, Y', strtotime($record['attendance_date'])); ?></span>
                        <span class="attendance-status"><?php echo ucfirst($record['status']); ?></span>
                        <?php if ($record['notes']): ?>
                            <span class="attendance-notes"><?php echo htmlspecialchars($record['notes']); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>