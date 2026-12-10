<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$search = $_GET['search'] ?? '';
$sql = "SELECT c.*,
               (SELECT COUNT(*) FROM jobs j WHERE j.company_id = c.company_id) AS total_jobs,
               (SELECT COUNT(*) FROM jobs j WHERE j.company_id = c.company_id AND j.status='Open') AS open_jobs,
               (SELECT COUNT(*) FROM jobs j JOIN applications a ON a.job_id=j.job_id WHERE j.company_id=c.company_id) AS total_apps,
               (SELECT COUNT(*) FROM placement_records p WHERE p.company_id = c.company_id) AS placements
        FROM companies c WHERE 1=1";
$params = [];
if ($search) {
    $sql .= " AND (c.company_name LIKE ? OR c.industry LIKE ? OR c.email LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
$sql .= " ORDER BY c.company_name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$companies = $stmt->fetchAll();

page_header('Companies', 'companies');
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <h1 class="page-title" style="margin-bottom:0">Company Management <span class="sub"><?= count($companies) ?> companies</span></h1>
    <a href="create.php" class="btn btn-success">➕ Add Company</a>
</div>

<form method="GET" class="filter-bar">
    <input type="text" name="search" placeholder="Search company, industry or email…" value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn">Search</button>
    <a href="index.php" class="btn-ghost">Clear</a>
</form>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Company</th><th>Industry</th><th>Email</th><th>Phone</th><th>Jobs</th><th>Open</th><th>Apps</th><th>Placed</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($companies)): ?>
            <tr><td colspan="10" class="empty-state">No companies found.</td></tr>
            <?php else: foreach ($companies as $c): ?>
            <tr>
                <td class="td-muted"><?= $c['company_id'] ?></td>
                <td>
                    <div class="td-bold"><?= htmlspecialchars($c['company_name']) ?></div>
                    <div class="td-muted" style="font-size:.78rem"><?= htmlspecialchars($c['website'] ?? '') ?></div>
                </td>
                <td style="font-size:.82rem"><?= htmlspecialchars($c['industry'] ?? '—') ?></td>
                <td class="td-muted" style="font-size:.8rem"><?= htmlspecialchars($c['email']) ?></td>
                <td class="td-muted"><?= htmlspecialchars($c['phone'] ?? '—') ?></td>
                <td class="td-center"><?= $c['total_jobs'] ?></td>
                <td class="td-center"><?= $c['open_jobs'] > 0 ? '<span class="badge b-open">'.$c['open_jobs'].'</span>' : '0' ?></td>
                <td class="td-center"><?= $c['total_apps'] ?></td>
                <td class="td-center"><?= $c['placements'] > 0 ? '<span class="badge b-placed">'.$c['placements'].'</span>' : '0' ?></td>
                <td>
                    <div class="action-btns">
                        <a href="edit.php?id=<?= $c['company_id'] ?>" class="btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $c['company_id'] ?>" class="btn-danger btn-sm"
                           onclick="return confirm('Delete <?= htmlspecialchars(addslashes($c['company_name'])) ?>? This will delete all their jobs and applications too.')">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php page_footer(); ?>
