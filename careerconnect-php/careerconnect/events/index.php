<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$search = $_GET['search'] ?? '';
$type   = $_GET['type']   ?? '';

$sql = "SELECT e.*, c.company_name,
               SUM(a.attended_status <> 'Cancelled') AS registered,
               e.max_attendees - SUM(a.attended_status <> 'Cancelled') AS seats_left
        FROM events e
        JOIN companies c ON c.company_id = e.company_id
        LEFT JOIN event_attendance a ON a.event_id = e.event_id
        WHERE 1=1";
$params = [];
if ($search) {
    $sql .= " AND (e.title LIKE ? OR c.company_name LIKE ? OR e.location LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
if ($type) {
    $sql .= " AND e.event_type = ?";
    $params[] = $type;
}
$sql .= " GROUP BY e.event_id ORDER BY e.event_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();

$eventTypes = ['Workshop','Seminar','Info Session','Recruitment Drive','Career Fair','Competition'];

page_header('Events', 'events');
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <h1 class="page-title" style="margin-bottom:0">Event Management <span class="sub"><?= count($events) ?> events</span></h1>
    <a href="create.php" class="btn" style="background:var(--info)">➕ Add Event</a>
</div>

<form method="GET" class="filter-bar">
    <input type="text" name="search" placeholder="Search title, company or location…" value="<?= htmlspecialchars($search) ?>">
    <select name="type">
        <option value="">All Types</option>
        <?php foreach ($eventTypes as $t): ?>
        <option value="<?= $t ?>" <?= $type === $t ? 'selected' : '' ?>><?= $t ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn">Filter</button>
    <a href="index.php" class="btn-ghost">Clear</a>
</form>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Event Title</th><th>Company</th><th>Type</th><th>Date</th><th>Location</th><th>Capacity</th><th>Registered</th><th>Seats Left</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($events)): ?>
            <tr><td colspan="10" class="empty-state">No events found.</td></tr>
            <?php else: foreach ($events as $e):
                $registered = (int)$e['registered'];
                $seatsLeft  = $e['max_attendees'] - $registered;
                $pct = $e['max_attendees'] > 0 ? round($registered / $e['max_attendees'] * 100) : 0;
                $fill = $pct >= 100 ? 'full' : ($pct >= 70 ? 'warn' : '');
            ?>
            <tr>
                <td class="td-muted"><?= $e['event_id'] ?></td>
                <td class="td-bold"><?= htmlspecialchars($e['title']) ?></td>
                <td><?= htmlspecialchars($e['company_name']) ?></td>
                <td><span class="badge b-grey"><?= htmlspecialchars($e['event_type']) ?></span></td>
                <td class="td-muted"><?= date('d M Y', strtotime($e['event_date'])) ?></td>
                <td style="font-size:.82rem"><?= htmlspecialchars($e['location'] ?? '—') ?></td>
                <td class="td-center"><?= $e['max_attendees'] ?></td>
                <td class="td-center td-bold"><?= $registered ?></td>
                <td class="td-center">
                    <?php if ($seatsLeft <= 0): ?>
                        <span class="badge b-rejected">Full</span>
                    <?php else: ?>
                        <?= $seatsLeft ?>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="action-btns">
                        <a href="edit.php?id=<?= $e['event_id'] ?>" class="btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $e['event_id'] ?>" class="btn-danger btn-sm"
                           onclick="return confirm('Delete <?= htmlspecialchars(addslashes($e['title'])) ?>? All attendance records will also be deleted.')">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php page_footer(); ?>
