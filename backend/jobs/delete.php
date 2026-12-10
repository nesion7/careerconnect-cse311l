<?php
require_once '../includes/db.php';

$id = $_GET['id'] ?? '';
if (!$id) { header('Location: index.php'); exit; }

// Delete from ISA tables first (cascade should handle applications too)
$pdo->prepare("DELETE FROM fulltime_jobs   WHERE job_id = ?")->execute([$id]);
$pdo->prepare("DELETE FROM internship_jobs WHERE job_id = ?")->execute([$id]);
$pdo->prepare("DELETE FROM jobs WHERE job_id = ?")->execute([$id]);

header('Location: index.php?msg=deleted');
exit;
