<?php
require_once '../includes/db.php';

$id = $_GET['id'] ?? '';
if (!$id) { header('Location: index.php'); exit; }

// Check if company has placement records (RESTRICT)
$check = $pdo->prepare("SELECT COUNT(*) FROM placement_records WHERE company_id = ?");
$check->execute([$id]);
if ($check->fetchColumn() > 0) {
    header('Location: index.php?error=has_placements');
    exit;
}

// Get user_id before deleting company
$row = $pdo->prepare("SELECT user_id FROM companies WHERE company_id = ?");
$row->execute([$id]);
$row = $row->fetch();

// Delete company (cascades to jobs, applications, events)
$pdo->prepare("DELETE FROM companies WHERE company_id = ?")->execute([$id]);

// Delete associated user account
if ($row) {
    $pdo->prepare("DELETE FROM users WHERE user_id = ?")->execute([$row['user_id']]);
}

header('Location: index.php?msg=deleted');
exit;
