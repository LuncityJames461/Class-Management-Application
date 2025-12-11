<?php
$page_title = "Create New Class";
require_once '../includes/header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$error = '';
$success = '';

if ($_POST) {
    $class_code = sanitizeInput($_POST['class_code']);
    $class_name = sanitizeInput($_POST['class_name']);
    $description = sanitizeInput($_POST['description']);
    $schedule_day = sanitizeInput($_POST['schedule_day']);
    $schedule_time = sanitizeInput($_POST['schedule_time']);
    $credits = sanitizeInput($_POST['credits']);
    $max_students = sanitizeInput($_POST['max_students']);

    // Validate inputs
    if (empty($class_code) || empty($class_name) || empty($schedule_day) || empty($schedule_time)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $query = "INSERT INTO classes (lecturer_id, class_code, class_name, description, schedule_day, schedule_time, credits, max_students) 
                      VALUES (:lecturer_id, :class_code, :class_name, :description, :schedule_day, :schedule_time, :credits, :max_students)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":lecturer_id", $_SESSION['user_id']);
            $stmt->bindParam(":class_code", $class_code);
            $stmt->bindParam(":class_name", $class_name);
            $stmt->bindParam(":description", $description);
            $stmt->bindParam(":schedule_day", $schedule_day);
            $stmt->bindParam(":schedule_time", $schedule_time);
            $stmt->bindParam(":credits", $credits);
            $stmt->bindParam(":max_students", $max_students);
            
            if ($stmt->execute()) {
                $success = 'Class created successfully!';
                $_POST = array(); // Clear form
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'Class code already exists. Please choose a different one.';
            } else {
                $error = 'Error creating class: ' . $e->getMessage();
            }
        }
    }
}
?>

<div class="page-header">
    <h1>Create New Class</h1>
    <a href="dashboard.php" class="btn btn-outline">Back to Dashboard</a>
</div>

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<form method="POST" action="" class="class-form">
    <div class="form-row">
        <div class="form-group">
            <label for="class_code">Class Code *</label>
            <input type="text" id="class_code" name="class_code" value="<?php echo $_POST['class_code'] ?? ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="class_name">Class Name *</label>
            <input type="text" id="class_name" name="class_name" value="<?php echo $_POST['class_name'] ?? ''; ?>" required>
        </div>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3"><?php echo $_POST['description'] ?? ''; ?></textarea>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="schedule_day">Day *</label>
            <select id="schedule_day" name="schedule_day" required>
                <option value="">Select Day</option>
                <option value="Monday" <?php echo ($_POST['schedule_day'] ?? '') == 'Monday' ? 'selected' : ''; ?>>Monday</option>
                <option value="Tuesday" <?php echo ($_POST['schedule_day'] ?? '') == 'Tuesday' ? 'selected' : ''; ?>>Tuesday</option>
                <option value="Wednesday" <?php echo ($_POST['schedule_day'] ?? '') == 'Wednesday' ? 'selected' : ''; ?>>Wednesday</option>
                <option value="Thursday" <?php echo ($_POST['schedule_day'] ?? '') == 'Thursday' ? 'selected' : ''; ?>>Thursday</option>
                <option value="Friday" <?php echo ($_POST['schedule_day'] ?? '') == 'Friday' ? 'selected' : ''; ?>>Friday</option>
                <option value="Saturday" <?php echo ($_POST['schedule_day'] ?? '') == 'Saturday' ? 'selected' : ''; ?>>Saturday</option>
                <option value="Sunday" <?php echo ($_POST['schedule_day'] ?? '') == 'Sunday' ? 'selected' : ''; ?>>Sunday</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="schedule_time">Time *</label>
            <input type="time" id="schedule_time" name="schedule_time" value="<?php echo $_POST['schedule_time'] ?? ''; ?>" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="credits">Credits</label>
            <input type="number" id="credits" name="credits" value="<?php echo $_POST['credits'] ?? 3; ?>" min="1" max="6">
        </div>
        
        <div class="form-group">
            <label for="max_students">Max Students</label>
            <input type="number" id="max_students" name="max_students" value="<?php echo $_POST['max_students'] ?? 30; ?>" min="1" max="100">
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Create Class</button>
</form>

<?php require_once '../includes/footer.php'; ?>