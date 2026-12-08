<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$id = $_GET['id'] ?? '';
if (!$id) { header('Location: index.php'); exit; }

$job = $pdo->prepare("SELECT j.*, ft.benefits, ft.probation_months, it.duration_months, it.conversion_possible
                       FROM jobs j
                       LEFT JOIN fulltime_jobs   ft ON ft.job_id = j.job_id
                       LEFT JOIN internship_jobs it ON it.job_id = j.job_id
                       WHERE j.job_id = ?");
$job->execute([$id]);
$job = $job->fetch();
if (!$job) { header('Location: index.php'); exit; }

$companies   = $pdo->query("SELECT company_id, company_name FROM companies ORDER BY company_name")->fetchAll();
$departments = $pdo->query("SELECT department_name FROM departments ORDER BY department_name")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id  = trim($_POST['company_id']  ?? '');
    $title       = trim($_POST['title']       ?? '');
    $description = trim($_POST['description'] ?? '');
    $department  = trim($_POST['department']  ?? 'Any');
    $min_cgpa    = trim($_POST['min_cgpa']    ?? '');
    $min_year    = trim($_POST['min_year']    ?? '');
    $salary      = trim($_POST['salary']      ?? '');
    $location    = trim($_POST['location']    ?? '');
    $deadline    = trim($_POST['deadline']    ?? '');
    $status      = trim($_POST['status']      ?? 'Open');

    $benefits         = trim($_POST['benefits']         ?? '');
    $probation_months = trim($_POST['probation_months'] ?? '3');
    $duration_months  = trim($_POST['duration_months']  ?? '');
    $conversion       = isset($_POST['conversion_possible']) ? 1 : 0;

    if (!$company_id) $errors[] = 'Company is required.';
    if (!$title)      $errors[] = 'Job title is required.';
    if ($min_cgpa === '' || $min_cgpa < 0 || $min_cgpa > 4) $errors[] = 'Min CGPA must be 0–4.';
    if (!$min_year || $min_year < 1 || $min_year > 4) $errors[] = 'Min year must be 1–4.';

    if (!$errors) {
        $pdo->prepare("UPDATE jobs SET company_id=?, title=?, description=?, department=?, min_cgpa=?, min_year=?, salary=?, location=?, deadline=?, status=? WHERE job_id=?")
            ->execute([$company_id, $title, $description ?: null, $department, $min_cgpa, $min_year,
                       $salary !== '' ? $salary : null, $location ?: null, $deadline ?: null, $status, $id]);

        if ($job['job_type'] === 'Full-Time') {
            $pdo->prepare("UPDATE fulltime_jobs SET benefits=?, probation_months=? WHERE job_id=?")
                ->execute([$benefits ?: null, $probation_months ?: 3, $id]);
        } else {
            $pdo->prepare("UPDATE internship_jobs SET duration_months=?, conversion_possible=? WHERE job_id=?")
                ->execute([$duration_months ?: 3, $conversion, $id]);
        }

        header('Location: index.php?msg=updated');
        exit;
    }
    $job = array_merge($job, $_POST);
}

page_header('Edit Job', 'jobs');
?>

<div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
    <a href="index.php" class="btn-ghost">← Back</a>
    <h1 class="page-title" style="margin-bottom:0">Edit Job &nbsp;<?= badge($job['job_type']) ?></h1>
</div>

<?php foreach ($errors as $e) flash($e, 'error'); ?>

<div class="form-card" style="max-width:800px">
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Job Title <span class="required">*</span></label>
                <input type="text" name="title" value="<?= htmlspecialchars($job['title']) ?>" required>
            </div>
            <div class="form-group">
                <label>Company <span class="required">*</span></label>
                <select name="company_id" required>
                    <?php foreach ($companies as $c): ?>
                    <option value="<?= $c['company_id'] ?>" <?= $job['company_id'] == $c['company_id'] ? 'selected':'' ?>>
                        <?= htmlspecialchars($c['company_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <?php foreach (['Open','Closed','Draft'] as $s): ?>
                    <option value="<?= $s ?>" <?= $job['status']===$s ? 'selected':'' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Target Department</label>
                <select name="department">
                    <option value="Any" <?= ($job['department'] ?? '')==='Any' ? 'selected':'' ?>>Any Department</option>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= htmlspecialchars($d['department_name']) ?>" <?= ($job['department'] ?? '')===$d['department_name'] ? 'selected':'' ?>>
                        <?= htmlspecialchars($d['department_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Min CGPA <span class="required">*</span></label>
                <input type="number" name="min_cgpa" step="0.01" min="0" max="4" value="<?= htmlspecialchars($job['min_cgpa']) ?>" required>
            </div>
            <div class="form-group">
                <label>Min Year <span class="required">*</span></label>
                <select name="min_year" required>
                    <?php for ($i=1;$i<=4;$i++): ?>
                    <option value="<?= $i ?>" <?= $job['min_year']==$i ? 'selected':'' ?>>Year <?= $i ?>+</option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Salary / Stipend (BDT/month)</label>
                <input type="number" name="salary" min="0" value="<?= htmlspecialchars($job['salary'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" value="<?= htmlspecialchars($job['location'] ?? '') ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Application Deadline</label>
                <input type="date" name="deadline" value="<?= htmlspecialchars($job['deadline'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Job Description</label>
            <textarea name="description"><?= htmlspecialchars($job['description'] ?? '') ?></textarea>
        </div>

        <?php if ($job['job_type'] === 'Full-Time'): ?>
        <div style="border-top:1px solid var(--grey-200);padding-top:18px;margin-top:4px">
            <div style="font-size:.82rem;font-weight:700;color:var(--grey-600);margin-bottom:14px;text-transform:uppercase;letter-spacing:.04em">Full-Time Details</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Benefits</label>
                    <input type="text" name="benefits" value="<?= htmlspecialchars($job['benefits'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Probation Period (months)</label>
                    <input type="number" name="probation_months" min="0" max="12" value="<?= htmlspecialchars($job['probation_months'] ?? 3) ?>">
                </div>
            </div>
        </div>
        <?php else: ?>
        <div style="border-top:1px solid var(--grey-200);padding-top:18px;margin-top:4px">
            <div style="font-size:.82rem;font-weight:700;color:var(--grey-600);margin-bottom:14px;text-transform:uppercase;letter-spacing:.04em">Internship Details</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Duration (months)</label>
                    <input type="number" name="duration_months" min="1" max="12" value="<?= htmlspecialchars($job['duration_months'] ?? 3) ?>">
                </div>
                <div class="form-group" style="display:flex;align-items:center;padding-top:28px">
                    <label style="display:flex;align-items:center;gap:8px;text-transform:none;font-size:.9rem;cursor:pointer">
                        <input type="checkbox" name="conversion_possible" <?= !empty($job['conversion_possible']) ? 'checked':'' ?> style="width:auto">
                        Can convert to full-time offer
                    </label>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="form-actions">
            <button type="submit" class="btn" style="background:var(--purple)">Update Job</button>
            <a href="index.php" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<?php page_footer(); ?>
