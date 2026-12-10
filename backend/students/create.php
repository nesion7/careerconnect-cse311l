<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$departments = $pdo->query("SELECT * FROM departments ORDER BY department_name")->fetchAll();
$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    $student_id    = trim($_POST['student_id']    ?? '');
    $department_id = trim($_POST['department_id'] ?? '');
    $name          = trim($_POST['name']          ?? '');
    $email         = trim($_POST['email']         ?? '');
    $phone         = trim($_POST['phone']         ?? '');
    $academic_year = trim($_POST['academic_year'] ?? '');
    $cgpa          = trim($_POST['cgpa']          ?? '');

    // Validation
    if (!$student_id || !is_numeric($student_id)) $errors[] = 'Student ID must be a number.';
    if (!$name)          $errors[] = 'Name is required.';
    if (!$email)         $errors[] = 'Email is required.';
    if (!$department_id) $errors[] = 'Department is required.';
    if (!$academic_year || $academic_year < 1 || $academic_year > 4) $errors[] = 'Academic year must be 1–4.';
    if ($cgpa === '' || $cgpa < 0 || $cgpa > 4) $errors[] = 'CGPA must be between 0.00 and 4.00.';

    // Check duplicate ID / email
    if (!$errors) {
        $dup = $pdo->prepare("SELECT student_id FROM students WHERE student_id = ? OR email = ?");
        $dup->execute([$student_id, $email]);
        if ($dup->fetch()) $errors[] = 'A student with this ID or email already exists.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO students (student_id, department_id, name, email, phone, academic_year, cgpa)
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$student_id, $department_id, $name, $email, $phone ?: null, $academic_year, $cgpa]);
        header('Location: index.php?msg=created');
        exit;
    }
}

page_header('Add Student', 'students');
?>

<div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
    <a href="index.php" class="btn-ghost">← Back</a>
    <h1 class="page-title" style="margin-bottom:0">Add New Student</h1>
</div>

<?php foreach ($errors as $e) flash($e, 'error'); ?>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Student ID <span class="required">*</span></label>
                <input type="number" name="student_id" value="<?= htmlspecialchars($old['student_id'] ?? '') ?>" placeholder="e.g. 2111578642" required>
                <div class="field-hint">University ID number</div>
            </div>
            <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>" placeholder="e.g. Tanvir Ahmed" required>
            </div>
        </div>
        <div class="form-group">
            <label>Email <span class="required">*</span></label>
            <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="student@example.com" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" placeholder="+8801XXXXXXXXX">
            </div>
            <div class="form-group">
                <label>Department <span class="required">*</span></label>
                <select name="department_id" required>
                    <option value="">— Select Department —</option>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['department_id'] ?>" <?= ($old['department_id'] ?? '') == $d['department_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['department_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Academic Year <span class="required">*</span></label>
                <select name="academic_year" required>
                    <option value="">— Select Year —</option>
                    <?php for ($i=1;$i<=4;$i++): ?>
                    <option value="<?= $i ?>" <?= ($old['academic_year'] ?? '') == $i ? 'selected' : '' ?>>Year <?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group">
                <label>CGPA <span class="required">*</span></label>
                <input type="number" name="cgpa" step="0.01" min="0" max="4" value="<?= htmlspecialchars($old['cgpa'] ?? '') ?>" placeholder="e.g. 3.75" required>
                <div class="field-hint">Between 0.00 and 4.00</div>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Save Student</button>
            <a href="index.php" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<?php page_footer(); ?>
