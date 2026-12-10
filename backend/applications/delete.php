<?php
require_once '../includes/db.php';

$id = $_GET['id'] ?? '';
if (!$id) { header('Location: index.php'); exit; }

// Cascades to interviews
$pdo->prepare("DELETE FROM applications WHERE application_id = ?")->execute([$id]);

header('Location: index.php?msg=deleted');
exit;
