<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$id = $_GET['id'] ?? '';
if (!$id) { header('Location: index.php'); exit; }

$app = $pdo->prepare("SELECT a.*, s.name AS student_name, j.title AS job_title, c.company_name
                       FROM applications a
                       JOIN students  s ON s.student_id = a.student_id
                       JOIN jobs      j ON j.job_id     = a.job_id
                       JOIN companies c ON c.company_id = j.company_id
                       WHERE a.application_id = ?");
$app->execute([$id]);
$app = $app->fetch();
if (!$app) { header('Location: index.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status       = trim($_POST['status']       ?? '');
    $applied_date = trim($_POST['applied_date'] ?? '');
    $offer_salary = trim($_POST['offer_salary'] ?? '');
    $interview_notes = trim($_POST['interview_notes'] ?? '');

    if (!$status)       $errors[] = 'Status is required.';
    if (!$applied_date) $errors[] = 'Applied date is required.';
    if ($offer_salary !== '' && $status !== 'Hired') $errors[] = 'Offer salary can only be set when status is Hired.';

    if (!$errors) {
        $pdo->prepare("UPDATE applications SET status=?, applied_date=?, offer_salary=?, interview_notes=? WHERE application_id=?")
            ->execute([
                $status,
                $applied_date,
                ($offer_salary !== '' && $status === 'Hired') ? $offer_salary : null,
                $interview_notes ?: null,
                $id
            ]);
        header('Location: index.php?msg=updated');
        exit;
    }
    $app = array_merge($app, $_POST);
}

page_header('Edit Application', 'applications');
?>

<div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
    <a href="index.php" class="btn-ghost">← Back</a>
    <h1 class="page-title" style="margin-bottom:0">Edit Application</h1>
</div>

<?php foreach ($errors as $e) flash($e, 'error'); ?>

<div class="form-card">
    <div style="margin-bottom:18px;padding:14px 16px;background:var(--grey-100);border-radius:var(--radius);font-size:.875rem;">
        <div style="margin-bottom:4px"><strong>Student:</strong> <?= htmlspecialchars($app['student_name']) ?> (ID: <?= $app['student_id'] ?>)</div>
        <div style="margin-bottom:4px"><strong>Job:</strong> <?= htmlspecialchars($app['job_title']) ?></div>
        <div><strong>Company:</strong> <?= htmlspecialchars($app['company_name']) ?></div>
    </div>
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Status <span class="required">*</span></label>
                <select name="status" id="app-status" onchange="toggleOffer()" required>
                    <?php foreach (['Applied','Shortlisted','Interviewed','Hired','Rejected'] as $s): ?>
                    <option value="<?= $s ?>" <?= $app['status']===$s ? 'selected':'' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Applied Date <span class="required">*</span></label>
                <input type="date" name="applied_date" value="<?= htmlspecialchars($app['applied_date']) ?>" required>
            </div>
        </div>
        <div class="form-group" id="offer-group">
            <label>Offer Salary (BDT/month)</label>
            <input type="number" name="offer_salary" min="0" value="<?= htmlspecialchars($app['offer_salary'] ?? '') ?>" placeholder="e.g. 55000">
            <div class="field-hint">Only valid when status is Hired</div>
        </div>
        <div class="form-group">
            <label>Interview Notes</label>
            <textarea name="interview_notes" placeholder="Notes from the interview process…"><?= htmlspecialchars($app['interview_notes'] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn" style="background:var(--info)">Update Application</button>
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
