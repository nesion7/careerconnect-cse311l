<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$search = $_GET['search'] ?? '';
$type   = $_GET['type']   ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT j.*, c.company_name,
               (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.job_id) AS app_count
        FROM jobs j JOIN companies c ON c.company_id = j.company_id
        WHERE 1=1";
$params = [];
if ($search) {
    $sql .= " AND (j.title LIKE ? OR c.company_name LIKE ? OR j.location LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
if ($type)   { $sql .= " AND j.job_type = ?";  $params[] = $type; }
if ($status) { $sql .= " AND j.status = ?";    $params[] = $status; }
$sql .= " ORDER BY j.created_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$jobs = $stmt->fetchAll();

page_header('Jobs', 'jobs');
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <h1 class="page-title" style="margin-bottom:0">Job Management <span class="sub"><?= count($jobs) ?> listings</span></h1>
    <a href="create.php" class="btn" style="background:var(--purple)">➕ Post Job</a>
</div>

<form method="GET" class="filter-bar">
    <input type="text" name="search" placeholder="Search title, company or location…" value="<?= htmlspecialchars($search) ?>">
    <select name="type">
        <option value="">All Types</option>
        <option value="Full-Time"  <?= $type==='Full-Time'  ? 'selected':'' ?>>Full-Time</option>
        <option value="Internship" <?= $type==='Internship' ? 'selected':'' ?>>Internship</option>
    </select>
    <select name="status">
        <option value="">All Status</option>
        <option value="Open"   <?= $status==='Open'   ? 'selected':'' ?>>Open</option>
        <option value="Closed" <?= $status==='Closed' ? 'selected':'' ?>>Closed</option>
        <option value="Draft"  <?= $status==='Draft'  ? 'selected':'' ?>>Draft</option>
    </select>
    <button type="submit" class="btn">Filter</button>
    <a href="index.php" class="btn-ghost">Clear</a>
</form>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Job Title</th><th>Company</th><th>Type</th><th>Min CGPA</th><th>Min Year</th><th>Salary</th><th>Deadline</th><th>Status</th><th>Apps</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($jobs)): ?>
            <tr><td colspan="11" class="empty-state">No jobs found.</td></tr>
            <?php else: foreach ($jobs as $j): ?>
            <tr>
                <td class="td-muted"><?= $j['job_id'] ?></td>
                <td class="td-bold"><?= htmlspecialchars($j['title']) ?></td>
                <td><?= htmlspecialchars($j['company_name']) ?></td>
                <td><?= badge($j['job_type']) ?></td>
                <td class="td-center"><?= number_format($j['min_cgpa'],1) ?></td>
                <td class="td-center">Year <?= $j['min_year'] ?>+</td>
                <td class="td-bold" style="color:var(--success)"><?= $j['salary'] ? bdt($j['salary']).'/mo' : '—' ?></td>
                <td class="td-muted"><?= $j['deadline'] ? date('d M Y', strtotime($j['deadline'])) : '—' ?></td>
                <td>
                    <span class="dot <?= $j['status']==='Open' ? 'dot-open':'dot-closed' ?>"></span>
                    <?= badge($j['status']) ?>
                </td>
                <td class="td-center"><?= $j['app_count'] ?></td>
                <td>
                    <div class="action-btns">
                        <a href="edit.php?id=<?= $j['job_id'] ?>" class="btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $j['job_id'] ?>" class="btn-danger btn-sm"
                           onclick="return confirm('Delete this job posting? All applications for it will also be deleted.')">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php page_footer(); ?>
