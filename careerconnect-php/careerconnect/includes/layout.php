<?php
function page_header($title, $active) {
    $nav = [
        'index'        => ['Dashboard',    'index.php'],
        'students'     => ['Students',     'students/index.php'],
        'companies'    => ['Companies',    'companies/index.php'],
        'jobs'         => ['Jobs',         'jobs/index.php'],
        'applications' => ['Applications', 'applications/index.php'],
        'events'       => ['Events',       'events/index.php'],
    ];
    $root = str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2);
    echo '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CareerConnect — ' . htmlspecialchars($title) . '</title>
  <link rel="stylesheet" href="' . $root . 'style.css">
</head>
<body>
<header class="site-header">
  <div class="header-inner">
    <a href="' . $root . 'index.php" class="logo">
      <span class="logo-icon">&#9670;</span> CareerConnect
    </a>
    <nav class="main-nav">';
    foreach ($nav as $id => [$label, $href]) {
        $cls = ($id === $active) ? ' class="active"' : '';
        echo '<a href="' . $root . $href . '"' . $cls . '>' . $label . '</a>';
    }
    echo '  </nav>
  </div>
</header>
<main class="main-content">';
}

function page_footer() {
    echo '</main>
<footer class="site-footer">
  <div class="footer-inner">
    CareerConnect &mdash; CSE311L Database Systems Lab &middot; Group 7 &middot; Section 3 &middot; North South University
  </div>
</footer>
</body>
</html>';
}

function flash($msg, $type = 'success') {
    if (!$msg) return;
    $colors = [
        'success' => ['#dcfce7', '#15803d', '#bbf7d0'],
        'error'   => ['#fee2e2', '#991b1b', '#fecaca'],
    ];
    [$bg, $color, $border] = $colors[$type] ?? $colors['success'];
    echo '<div style="background:' . $bg . ';color:' . $color . ';border:1px solid ' . $border . ';border-radius:8px;padding:12px 18px;margin-bottom:20px;font-weight:600;">'
        . htmlspecialchars($msg) . '</div>';
}

function badge($status) {
    $map = [
        'Applied'     => 'b-applied',
        'Shortlisted' => 'b-shortlisted',
        'Interviewed' => 'b-interviewed',
        'Hired'       => 'b-hired',
        'Rejected'    => 'b-rejected',
        'Full-Time'   => 'b-fulltime',
        'Internship'  => 'b-internship',
        'Open'        => 'b-open',
        'Closed'      => 'b-closed',
        'Draft'       => 'b-draft',
        'Active'      => 'b-open',
        'Inactive'    => 'b-closed',
    ];
    $cls = $map[$status] ?? 'b-grey';
    return '<span class="badge ' . $cls . '">' . htmlspecialchars($status) . '</span>';
}

function cgpa_class($v) {
    if ($v >= 3.5) return 'cgpa-high';
    if ($v >= 3.0) return 'cgpa-mid';
    return 'cgpa-low';
}

function bdt($n) {
    if (!$n) return '—';
    return '৳' . number_format($n);
}
?>
