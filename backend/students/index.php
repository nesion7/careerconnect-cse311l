<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$search = $_GET['search'] ?? '';
$dept   = $_GET['dept']   ?? '';
$year   = $_GET['year']   ?? '';

$sql  = "SELECT s.*, d.department_name,
                (SELECT COUNT(*) FROM applications a WHERE a.student_id = s.student_id) AS app_count,
                (SELECT COUNT(*) FROM placement_records p WHERE p.student_id = s.student_id) AS placed
         FROM students s
         JOIN departments d ON d.department_id = s.department_id
         WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (s.name LIKE ? OR s.email LIKE ? OR CAST(s.student_id AS CHAR) LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
if ($dept) { $sql .= " AND s.department_id = ?"; $params[] = $dept; }
if ($year) { $sql .= " AND s.academic_year = ?"; $params[] = $year; }
$sql .= " ORDER BY s.student_id";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$departments = $pdo->query("SELECT * FROM departments ORDER BY department_name")->fetchAll();

$flash = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);
session_start() ?: null;
$flash = $_COOKIE['flash'] ?? '';
if ($flash) { setcookie('flash', '', time()-1); }

page_header('Students', 'students');
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <h1 class="page-title" style="margin-bottom:0">Student Management <span class="sub"><?= count($students) ?> students</span></h1>
    <a href="create.php" class="btn">➕ Add Student</a>
</div>

<!-- Filter -->
<form method="GET" class="filter-bar">
    <input type="text" name="search" placeholder="Search name, ID or email…" value="<?= htmlspecialchars($search) ?>">
    <select name="dept">
        <option value="">All Departments</option>
        <?php foreach ($departments as $d): ?>
        <option value="<?= $d['department_id'] ?>" <?= $dept == $d['department_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($d['department_name']) ?>
        </option>
        <?php endforeach; ?>
    </select>
    <select name="year">
        <option value="">All Years</option>
        <?php for ($i=1;$i<=4;$i++): ?>
        <option value="<?= $i ?>" <?= $year == $i ? 'selected' : '' ?>>Year <?= $i ?></option>
        <?php endfor; ?>
    </select>
    <button type="submit" class="btn">Filter</button>
    <a href="index.php" class="btn-ghost">Clear</a>
</form>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Student ID</th><th>Name</th><th>Department</th><th>Year</th>
                    <th>CGPA</th><th>Email</th><th>Phone</th><th>Apps</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($students)): ?>
            <tr><td colspan="10" class="empty-state">No students found.</td></tr>
            <?php else: foreach ($students as $s): ?>
            <tr>
                <td class="td-muted"><?= $s['student_id'] ?></td>
                <td class="td-bold"><?= htmlspecialchars($s['name']) ?></td>
                <td style="font-size:.82rem"><?= htmlspecialchars($s['department_name']) ?></td>
                <td class="td-center">Year <?= $s['academic_year'] ?></td>
                <td class="td-center"><span class="<?= cgpa_class($s['cgpa']) ?>"><?= number_format($s['cgpa'],2) ?></span></td>
                <td class="td-muted" style="font-size:.8rem"><?= htmlspecialchars($s['email']) ?></td>
                <td class="td-muted"><?= htmlspecialchars($s['phone'] ?? '—') ?></td>
                <td class="td-center"><?= $s['app_count'] ?></td>
                <td><?= $s['placed'] > 0 ? '<span class="badge b-placed">Placed</span>' : '<span class="td-muted">—</span>' ?></td>
                <td>
                    <div class="action-btns">
                        <a href="edit.php?id=<?= $s['student_id'] ?>" class="btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $s['student_id'] ?>" class="btn-danger btn-sm"
                           onclick="return confirm('Delete <?= htmlspecialchars(addslashes($s['name'])) ?>? This will also delete their applications.')">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php page_footer(); ?>
