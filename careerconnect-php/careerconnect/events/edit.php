<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$id = $_GET['id'] ?? '';
if (!$id) { header('Location: index.php'); exit; }

$event = $pdo->prepare("SELECT * FROM events WHERE event_id = ?");
$event->execute([$id]);
$event = $event->fetch();
if (!$event) { header('Location: index.php'); exit; }

$companies  = $pdo->query("SELECT company_id, company_name FROM companies ORDER BY company_name")->fetchAll();
$eventTypes = ['Workshop','Seminar','Info Session','Recruitment Drive','Career Fair','Competition'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id    = trim($_POST['company_id']    ?? '');
    $title         = trim($_POST['title']         ?? '');
    $description   = trim($_POST['description']   ?? '');
    $event_type    = trim($_POST['event_type']     ?? '');
    $event_date    = trim($_POST['event_date']     ?? '');
    $location      = trim($_POST['location']       ?? '');
    $max_attendees = trim($_POST['max_attendees']  ?? '');

    if (!$company_id)    $errors[] = 'Company is required.';
    if (!$title)         $errors[] = 'Event title is required.';
    if (!$event_type)    $errors[] = 'Event type is required.';
    if (!$event_date)    $errors[] = 'Event date is required.';
    if (!$max_attendees || $max_attendees < 1) $errors[] = 'Capacity must be at least 1.';

    if (!$errors) {
        $pdo->prepare("UPDATE events SET company_id=?, title=?, description=?, event_type=?, event_date=?, location=?, max_attendees=? WHERE event_id=?")
            ->execute([$company_id, $title, $description ?: null, $event_type, $event_date, $location ?: null, $max_attendees, $id]);
        header('Location: index.php?msg=updated');
        exit;
    }
    $event = array_merge($event, $_POST);
}

// Format datetime for input
$eventDateForInput = $event['event_date'] ? date('Y-m-d\TH:i', strtotime($event['event_date'])) : '';

page_header('Edit Event', 'events');
?>

<div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
    <a href="index.php" class="btn-ghost">← Back</a>
    <h1 class="page-title" style="margin-bottom:0">Edit Event</h1>
</div>

<?php foreach ($errors as $e) flash($e, 'error'); ?>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Event Title <span class="required">*</span></label>
                <input type="text" name="title" value="<?= htmlspecialchars($event['title']) ?>" required>
            </div>
            <div class="form-group">
                <label>Company <span class="required">*</span></label>
                <select name="company_id" required>
                    <?php foreach ($companies as $c): ?>
                    <option value="<?= $c['company_id'] ?>" <?= $event['company_id'] == $c['company_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['company_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Event Type <span class="required">*</span></label>
                <select name="event_type" required>
                    <?php foreach ($eventTypes as $t): ?>
                    <option value="<?= $t ?>" <?= $event['event_type'] === $t ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Event Date &amp; Time <span class="required">*</span></label>
                <input type="datetime-local" name="event_date" value="<?= htmlspecialchars($eventDateForInput) ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" value="<?= htmlspecialchars($event['location'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Max Attendees <span class="required">*</span></label>
                <input type="number" name="max_attendees" min="1" value="<?= htmlspecialchars($event['max_attendees']) ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description"><?= htmlspecialchars($event['description'] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn" style="background:var(--info)">Update Event</button>
            <a href="index.php" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<?php page_footer(); ?>
