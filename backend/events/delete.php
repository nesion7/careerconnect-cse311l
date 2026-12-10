<?php
require_once '../includes/db.php';

$id = $_GET['id'] ?? '';
if (!$id) { header('Location: index.php'); exit; }

// Cascades to event_attendance
$pdo->prepare("DELETE FROM events WHERE event_id = ?")->execute([$id]);

header('Location: index.php?msg=deleted');
exit;
