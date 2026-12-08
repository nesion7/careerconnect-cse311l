<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$id = $_GET['id'] ?? '';
if (!$id) { header('Location: index.php'); exit; }

$student = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
$student->execute([$id]);
$student = $student->fetch();
if (!$student) { header('Location: index.php'); exit; }

$departments = $pdo->query("SELECT * FROM departments ORDER BY department_name")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = trim($_POST['name']          ?? '');
    $email         = trim($_POST['email']         ?? '');
    $phone         = trim($_POST['phone']         ?? '');
    $department_id = trim($_POST['department_id'] ?? '');
    $academic_year = trim($_POST['academic_year'] ?? '');
    $cgpa          = trim($_POST['cgpa']          ?? '');

    if (!$name)          $errors[] = 'Name is required.';
    if (!$email)         $errors[] = 'Email is required.';
    if (!$department_id) $errors[] = 'Department is required.';
    if (!$academic_year || $academic_year < 1 || $academic_year > 4) $errors[] = 'Academic year must be 1–4.';
    if ($cgpa === '' || $cgpa < 0 || $cgpa > 4) $errors[] = 'CGPA must be between 0.00 and 4.00.';

    // Check email not taken by another student
    if (!$errors) {
        $dup = $pdo->prepare("SELECT student_id FROM students WHERE email = ? AND student_id != ?");
        $dup->execute([$email, $id]);
        if ($dup->fetch()) $errors[] = 'Another student already uses this email.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE students SET department_id=?, name=?, email=?, phone=?, academic_year=?, cgpa=? WHERE student_id=?");
        $stmt->execute([$department_id, $name, $email, $phone ?: null, $academic_year, $cgpa, $id]);
        header('Location: index.php?msg=updated');
        exit;
    }

    // Keep posted values on error
    $student = array_merge($student, $_POST);
}

page_header('Edit Student', 'students');
?>

<div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
    <a href="index.php" class="btn-ghost">← Back</a>
    <h1 class="page-title" style="margin-bottom:0">Edit Student</h1>
</div>

<?php foreach ($errors as $e) flash($e, 'error'); ?>

<div class="form-card">
    <div style="margin-bottom:18px;padding:12px 16px;background:var(--grey-100);border-radius:var(--radius);font-size:.85rem;color:var(--grey-600)">
        <strong>Student ID:</strong> <?= htmlspecialchars($student['student_id']) ?> &nbsp;|&nbsp;
        <strong>Registered:</strong> <?= date('d M Y', strtotime($student['created_date'])) ?>
    </div>
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($student['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Department <span class="required">*</span></label>
                <select name="department_id" required>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['department_id'] ?>" <?= $student['department_id'] == $d['department_id'] ? 'selected' : '' ?>>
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
                    <?php for ($i=1;$i<=4;$i++): ?>
                    <option value="<?= $i ?>" <?= $student['academic_year'] == $i ? 'selected' : '' ?>>Year <?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group">
                <label>CGPA <span class="required">*</span></label>
                <input type="number" name="cgpa" step="0.01" min="0" max="4" value="<?= htmlspecialchars($student['cgpa']) ?>" required>
                <div class="field-hint">Between 0.00 and 4.00</div>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Update Student</button>
            <a href="index.php" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<?php page_footer(); ?>
