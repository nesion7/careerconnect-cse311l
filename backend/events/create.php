<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$companies  = $pdo->query("SELECT company_id, company_name FROM companies ORDER BY company_name")->fetchAll();
$eventTypes = ['Workshop','Seminar','Info Session','Recruitment Drive','Career Fair','Competition'];
$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old           = $_POST;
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
        $pdo->prepare("INSERT INTO events (company_id, title, description, event_type, event_date, location, max_attendees)
                       VALUES (?,?,?,?,?,?,?)")
            ->execute([$company_id, $title, $description ?: null, $event_type, $event_date, $location ?: null, $max_attendees]);
        header('Location: index.php?msg=created');
        exit;
    }
}

page_header('Add Event', 'events');
?>

<div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
    <a href="index.php" class="btn-ghost">← Back</a>
    <h1 class="page-title" style="margin-bottom:0">Add New Event</h1>
</div>

<?php foreach ($errors as $e) flash($e, 'error'); ?>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Event Title <span class="required">*</span></label>
                <input type="text" name="title" value="<?= htmlspecialchars($old['title'] ?? '') ?>" placeholder="e.g. NSU Career Fair 2026" required>
            </div>
            <div class="form-group">
                <label>Company <span class="required">*</span></label>
                <select name="company_id" required>
                    <option value="">— Select Company —</option>
                    <?php foreach ($companies as $c): ?>
                    <option value="<?= $c['company_id'] ?>" <?= ($old['company_id'] ?? '') == $c['company_id'] ? 'selected' : '' ?>>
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
                    <option value="">— Select Type —</option>
                    <?php foreach ($eventTypes as $t): ?>
                    <option value="<?= $t ?>" <?= ($old['event_type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Event Date &amp; Time <span class="required">*</span></label>
                <input type="datetime-local" name="event_date" value="<?= htmlspecialchars($old['event_date'] ?? '') ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" value="<?= htmlspecialchars($old['location'] ?? '') ?>" placeholder="e.g. NSU Auditorium">
            </div>
            <div class="form-group">
                <label>Max Attendees <span class="required">*</span></label>
                <input type="number" name="max_attendees" min="1" value="<?= htmlspecialchars($old['max_attendees'] ?? '') ?>" placeholder="e.g. 100" required>
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" placeholder="Brief description of the event…"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn" style="background:var(--info)">Save Event</button>
            <a href="index.php" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<?php page_footer(); ?>
