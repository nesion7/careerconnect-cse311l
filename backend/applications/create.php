<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$students = $pdo->query("SELECT student_id, name FROM students ORDER BY name")->fetchAll();
$jobs     = $pdo->query("SELECT j.job_id, j.title, j.job_type, c.company_name
                          FROM jobs j JOIN companies c ON c.company_id = j.company_id
                          WHERE j.status = 'Open' ORDER BY j.title")->fetchAll();

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old        = $_POST;
    $student_id = trim($_POST['student_id'] ?? '');
    $job_id     = trim($_POST['job_id']     ?? '');
    $status     = trim($_POST['status']     ?? 'Applied');
    $applied_date = trim($_POST['applied_date'] ?? date('Y-m-d'));
    $offer_salary = trim($_POST['offer_salary'] ?? '');

    if (!$student_id) $errors[] = 'Student is required.';
    if (!$job_id)     $errors[] = 'Job is required.';
    if (!$applied_date) $errors[] = 'Applied date is required.';
    if ($offer_salary !== '' && $status !== 'Hired') $errors[] = 'Offer salary can only be set when status is Hired.';

    // Check duplicate application
    if (!$errors) {
        $dup = $pdo->prepare("SELECT application_id FROM applications WHERE student_id = ? AND job_id = ?");
        $dup->execute([$student_id, $job_id]);
        if ($dup->fetch()) $errors[] = 'This student has already applied to this job.';
    }

    if (!$errors) {
        $pdo->prepare("INSERT INTO applications (student_id, job_id, status, applied_date, offer_salary)
                       VALUES (?,?,?,?,?)")
            ->execute([$student_id, $job_id, $status, $applied_date,
                       ($offer_salary !== '' && $status === 'Hired') ? $offer_salary : null]);
        header('Location: index.php?msg=created');
        exit;
    }
}

page_header('New Application', 'applications');
?>

<div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
    <a href="index.php" class="btn-ghost">← Back</a>
    <h1 class="page-title" style="margin-bottom:0">New Application</h1>
</div>

<?php foreach ($errors as $e) flash($e, 'error'); ?>

<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label>Student <span class="required">*</span></label>
            <select name="student_id" required>
                <option value="">— Select Student —</option>
                <?php foreach ($students as $s): ?>
                <option value="<?= $s['student_id'] ?>" <?= ($old['student_id'] ?? '') == $s['student_id'] ? 'selected':'' ?>>
                    <?= htmlspecialchars($s['name']) ?> (<?= $s['student_id'] ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Job <span class="required">*</span></label>
            <select name="job_id" required>
                <option value="">— Select Job —</option>
                <?php foreach ($jobs as $j): ?>
                <option value="<?= $j['job_id'] ?>" <?= ($old['job_id'] ?? '') == $j['job_id'] ? 'selected':'' ?>>
                    <?= htmlspecialchars($j['title']) ?> — <?= htmlspecialchars($j['company_name']) ?> (<?= $j['job_type'] ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Status</label>
                <select name="status" id="app-status" onchange="toggleOffer()">
                    <?php foreach (['Applied','Shortlisted','Interviewed','Hired','Rejected'] as $s): ?>
                    <option value="<?= $s ?>" <?= ($old['status'] ?? 'Applied')===$s ? 'selected':'' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Applied Date <span class="required">*</span></label>
                <input type="date" name="applied_date" value="<?= htmlspecialchars($old['applied_date'] ?? date('Y-m-d')) ?>" required>
            </div>
        </div>
        <div class="form-group" id="offer-group" style="display:none">
            <label>Offer Salary (BDT/month)</label>
            <input type="number" name="offer_salary" min="0" value="<?= htmlspecialchars($old['offer_salary'] ?? '') ?>" placeholder="e.g. 55000">
            <div class="field-hint">Only required when status is Hired</div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn" style="background:var(--info)">Submit Application</button>
            <a href="index.php" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<script>
function toggleOffer() {
    const s = document.getElementById('app-status').value;
    document.getElementById('offer-group').style.display = s === 'Hired' ? 'block' : 'none';
}
toggleOffer();
</script>

<?php page_footer(); ?>
