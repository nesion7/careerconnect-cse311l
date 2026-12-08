<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$companies   = $pdo->query("SELECT company_id, company_name FROM companies ORDER BY company_name")->fetchAll();
$departments = $pdo->query("SELECT department_name FROM departments ORDER BY department_name")->fetchAll();

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old        = $_POST;
    $company_id = trim($_POST['company_id'] ?? '');
    $title      = trim($_POST['title']      ?? '');
    $description= trim($_POST['description']?? '');
    $job_type   = trim($_POST['job_type']   ?? '');
    $department = trim($_POST['department'] ?? '');
    $min_cgpa   = trim($_POST['min_cgpa']   ?? '');
    $min_year   = trim($_POST['min_year']   ?? '');
    $salary     = trim($_POST['salary']     ?? '');
    $location   = trim($_POST['location']   ?? '');
    $deadline   = trim($_POST['deadline']   ?? '');
    $status     = trim($_POST['status']     ?? 'Open');

    // ISA fields
    $benefits         = trim($_POST['benefits']          ?? '');
    $probation_months = trim($_POST['probation_months']  ?? '3');
    $duration_months  = trim($_POST['duration_months']   ?? '');
    $conversion       = isset($_POST['conversion_possible']) ? 1 : 0;

    if (!$company_id) $errors[] = 'Company is required.';
    if (!$title)      $errors[] = 'Job title is required.';
    if (!$job_type)   $errors[] = 'Job type is required.';
    if ($min_cgpa === '' || $min_cgpa < 0 || $min_cgpa > 4) $errors[] = 'Min CGPA must be 0–4.';
    if (!$min_year || $min_year < 1 || $min_year > 4) $errors[] = 'Min year must be 1–4.';
    if ($job_type === 'Internship' && (!$duration_months || $duration_months < 1 || $duration_months > 12)) {
        $errors[] = 'Internship duration must be 1–12 months.';
    }

    if (!$errors) {
        $pdo->prepare("INSERT INTO jobs (company_id, title, description, job_type, department, min_cgpa, min_year, salary, location, deadline, status)
                       VALUES (?,?,?,?,?,?,?,?,?,?,?)")
            ->execute([$company_id, $title, $description ?: null, $job_type,
                       $department ?: 'Any', $min_cgpa, $min_year,
                       $salary !== '' ? $salary : null,
                       $location ?: null, $deadline ?: null, $status]);
        $jobId = $pdo->lastInsertId();

        if ($job_type === 'Full-Time') {
            $pdo->prepare("INSERT INTO fulltime_jobs (job_id, benefits, probation_months) VALUES (?,?,?)")
                ->execute([$jobId, $benefits ?: null, $probation_months ?: 3]);
        } else {
            $pdo->prepare("INSERT INTO internship_jobs (job_id, duration_months, conversion_possible) VALUES (?,?,?)")
                ->execute([$jobId, $duration_months, $conversion]);
        }

        header('Location: index.php?msg=created');
        exit;
    }
}

page_header('Post Job', 'jobs');
?>

<div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
    <a href="index.php" class="btn-ghost">← Back</a>
    <h1 class="page-title" style="margin-bottom:0">Post New Job</h1>
</div>

<?php foreach ($errors as $e) flash($e, 'error'); ?>

<div class="form-card" style="max-width:800px">
    <form method="POST" id="job-form">
        <div class="form-row">
            <div class="form-group">
                <label>Job Title <span class="required">*</span></label>
                <input type="text" name="title" value="<?= htmlspecialchars($old['title'] ?? '') ?>" placeholder="e.g. Junior Software Engineer" required>
            </div>
            <div class="form-group">
                <label>Company <span class="required">*</span></label>
                <select name="company_id" required>
                    <option value="">— Select Company —</option>
                    <?php foreach ($companies as $c): ?>
                    <option value="<?= $c['company_id'] ?>" <?= ($old['company_id'] ?? '') == $c['company_id'] ? 'selected':'' ?>>
                        <?= htmlspecialchars($c['company_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Job Type <span class="required">*</span></label>
                <select name="job_type" id="job_type" onchange="toggleISA()" required>
                    <option value="">— Select Type —</option>
                    <option value="Full-Time"  <?= ($old['job_type'] ?? '')==='Full-Time'  ? 'selected':'' ?>>Full-Time</option>
                    <option value="Internship" <?= ($old['job_type'] ?? '')==='Internship' ? 'selected':'' ?>>Internship</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <?php foreach (['Open','Closed','Draft'] as $s): ?>
                    <option value="<?= $s ?>" <?= ($old['status'] ?? 'Open')===$s ? 'selected':'' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Target Department</label>
                <select name="department">
                    <option value="Any">Any Department</option>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= htmlspecialchars($d['department_name']) ?>" <?= ($old['department'] ?? '')===$d['department_name'] ? 'selected':'' ?>>
                        <?= htmlspecialchars($d['department_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" value="<?= htmlspecialchars($old['location'] ?? '') ?>" placeholder="e.g. Dhaka (Gulshan)">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Min CGPA <span class="required">*</span></label>
                <input type="number" name="min_cgpa" step="0.01" min="0" max="4" value="<?= htmlspecialchars($old['min_cgpa'] ?? '2.5') ?>" required>
            </div>
            <div class="form-group">
                <label>Min Year <span class="required">*</span></label>
                <select name="min_year" required>
                    <?php for ($i=1;$i<=4;$i++): ?>
                    <option value="<?= $i ?>" <?= ($old['min_year'] ?? 3)==$i ? 'selected':'' ?>>Year <?= $i ?>+</option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Salary / Stipend (BDT/month)</label>
                <input type="number" name="salary" min="0" value="<?= htmlspecialchars($old['salary'] ?? '') ?>" placeholder="e.g. 55000">
            </div>
            <div class="form-group">
                <label>Application Deadline</label>
                <input type="date" name="deadline" value="<?= htmlspecialchars($old['deadline'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Job Description</label>
            <textarea name="description" placeholder="Describe the role, responsibilities…"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
        </div>

        <!-- Full-Time fields -->
        <div id="fulltime-fields" style="display:none;border-top:1px solid var(--grey-200);padding-top:18px;margin-top:4px">
            <div style="font-size:.82rem;font-weight:700;color:var(--grey-600);margin-bottom:14px;text-transform:uppercase;letter-spacing:.04em">Full-Time Details</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Benefits</label>
                    <input type="text" name="benefits" value="<?= htmlspecialchars($old['benefits'] ?? '') ?>" placeholder="e.g. Health insurance, performance bonus">
                </div>
                <div class="form-group">
                    <label>Probation Period (months)</label>
                    <input type="number" name="probation_months" min="0" max="12" value="<?= htmlspecialchars($old['probation_months'] ?? '3') ?>">
                </div>
            </div>
        </div>

        <!-- Internship fields -->
        <div id="internship-fields" style="display:none;border-top:1px solid var(--grey-200);padding-top:18px;margin-top:4px">
            <div style="font-size:.82rem;font-weight:700;color:var(--grey-600);margin-bottom:14px;text-transform:uppercase;letter-spacing:.04em">Internship Details</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Duration (months) <span class="required">*</span></label>
                    <input type="number" name="duration_months" min="1" max="12" value="<?= htmlspecialchars($old['duration_months'] ?? '3') ?>">
                </div>
                <div class="form-group" style="display:flex;align-items:center;padding-top:28px">
                    <label style="display:flex;align-items:center;gap:8px;text-transform:none;font-size:.9rem;cursor:pointer">
                        <input type="checkbox" name="conversion_possible" <?= !empty($old['conversion_possible']) ? 'checked':'' ?> style="width:auto">
                        Can convert to full-time offer
                    </label>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn" style="background:var(--purple)">Post Job</button>
            <a href="index.php" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<script>
function toggleISA() {
    const t = document.getElementById('job_type').value;
    document.getElementById('fulltime-fields').style.display   = t === 'Full-Time'  ? 'block' : 'none';
    document.getElementById('internship-fields').style.display = t === 'Internship' ? 'block' : 'none';
}
toggleISA();
</script>

<?php page_footer(); ?>
