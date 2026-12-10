<?php
require_once '../includes/db.php';

$id = $_GET['id'] ?? '';
if (!$id) { header('Location: index.php'); exit; }

// Cascades to applications, interviews, student_skills, event_attendance
$stmt = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
$stmt->execute([$id]);

header('Location: index.php?msg=deleted');
exit;
