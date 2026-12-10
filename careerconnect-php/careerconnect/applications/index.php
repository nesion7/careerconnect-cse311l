<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
$type   = $_GET['type']   ?? '';

$sql = "SELECT a.*, s.name AS student_name, s.cgpa,
               j.title AS job_title, j.job_type, c.company_name,
               d.department_name
        FROM applications a
        JOIN students  s ON s.student_id = a.student_id
        JOIN jobs      j ON j.job_id     = a.job_id
        JOIN companies c ON c.company_id = j.company_id
        JOIN departments d ON d.department_id = s.department_id
        WHERE 1=1";
$params = [];
if ($search) {
    $sql .= " AND (s.name LIKE ? OR j.title LIKE ? OR c.company_name LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
if ($status) { $sql .= " AND a.status = ?"; $params[] = $status; }
if ($type)   { $sql .= " AND j.job_type = ?"; $params[] = $type; }
$sql .= " ORDER BY a.applied_date DESC, a.application_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$apps = $stmt->fetchAll();

// Status summary
$statusCounts = $pdo->query("SELECT status, COUNT(*) AS n FROM applications GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);

page_header('Applications', 'applications');
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <h1 class="page-title" style="margin-bottom:0">Application Management <span class="sub"><?= count($apps) ?> applications</span></h1>
    <a href="create.php" class="btn" style="background:var(--info)">➕ New Application</a>
</div>

<!-- Status pills -->
<div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px;">
<?php
$pillMap = ['Applied'=>'b-applied','Shortlisted'=>'b-shortlisted','Interviewed'=>'b-interviewed','Hired'=>'b-hired','Rejected'=>'b-rejected'];
foreach ($pillMap as $s => $cls):
    $n = $statusCounts[$s] ?? 0;
?>
<a href="?status=<?= $s ?>" class="badge <?= $cls ?>" style="font-size:.82rem;padding:5px 14px;cursor:pointer;text-decoration:none">
    <?= $s ?>: <?= $n ?>
</a>
<?php endforeach; ?>
</div>

<form method="GET" class="filter-bar">
    <input type="text" name="search" placeholder="Search student, job or company…" value="<?= htmlspecialchars($search) ?>">
    <select name="status">
        <option value="">All Statuses</option>
        <?php foreach (array_keys($pillMap) as $s): ?>
        <option value="<?= $s ?>" <?= $status===$s ? 'selected':'' ?>><?= $s ?></option>
        <?php endforeach; ?>
    </select>
    <select name="type">
        <option value="">All Job Types</option>
        <option value="Full-Time"  <?= $type==='Full-Time'  ? 'selected':'' ?>>Full-Time</option>
        <option value="Internship" <?= $type==='Internship' ? 'selected':'' ?>>Internship</option>
    </select>
    <button type="submit" class="btn">Filter</button>
    <a href="index.php" class="btn-ghost">Clear</a>
</form>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Student</th><th>Dept</th><th>CGPA</th><th>Job Title</th><th>Company</th><th>Type</th><th>Status</th><th>Applied</th><th>Offer</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($apps)): ?>
            <tr><td colspan="11" class="empty-state">No applications found.</td></tr>
            <?php else: foreach ($apps as $a): ?>
            <tr>
                <td class="td-muted"><?= $a['application_id'] ?></td>
                <td class="td-bold"><?= htmlspecialchars($a['student_name']) ?></td>
                <td style="font-size:.78rem"><?= htmlspecialchars($a['department_name']) ?></td>
                <td class="td-center"><span class="<?= cgpa_class($a['cgpa']) ?>"><?= number_format($a['cgpa'],2) ?></span></td>
                <td><?= htmlspecialchars($a['job_title']) ?></td>
                <td><?= htmlspecialchars($a['company_name']) ?></td>
                <td><?= badge($a['job_type']) ?></td>
                <td><?= badge($a['status']) ?></td>
                <td class="td-muted"><?= date('d M Y', strtotime($a['applied_date'])) ?></td>
                <td class="td-bold" style="color:var(--success)"><?= $a['offer_salary'] ? bdt($a['offer_salary']).'/mo' : '<span class="td-muted">—</span>' ?></td>
                <td>
                    <div class="action-btns">
                        <a href="edit.php?id=<?= $a['application_id'] ?>" class="btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $a['application_id'] ?>" class="btn-danger btn-sm"
                           onclick="return confirm('Delete this application?')">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php page_footer(); ?>
