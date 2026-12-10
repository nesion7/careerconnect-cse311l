<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old          = $_POST;
    $company_name = trim($_POST['company_name'] ?? '');
    $email        = trim($_POST['email']        ?? '');
    $phone        = trim($_POST['phone']        ?? '');
    $industry     = trim($_POST['industry']     ?? '');
    $website      = trim($_POST['website']      ?? '');
    $description  = trim($_POST['description']  ?? '');
    $username     = trim($_POST['username']     ?? '');

    if (!$company_name) $errors[] = 'Company name is required.';
    if (!$email)        $errors[] = 'Email is required.';
    if (!$username)     $errors[] = 'Username is required.';

    if (!$errors) {
        $dup = $pdo->prepare("SELECT company_id FROM companies WHERE company_name=? OR email=?");
        $dup->execute([$company_name, $email]);
        if ($dup->fetch()) $errors[] = 'A company with this name or email already exists.';
    }
    if (!$errors) {
        $dupU = $pdo->prepare("SELECT user_id FROM users WHERE username=? OR email=?");
        $dupU->execute([$username, $email]);
        if ($dupU->fetch()) $errors[] = 'Username or email already taken for user account.';
    }

    if (!$errors) {
        // Create user account first (password = Company@123 bcrypt)
        $hash = password_hash('Company@123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?,?,?)")->execute([$username, $email, $hash]);
        $userId = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO companies (user_id, company_name, email, phone, industry, website, description)
                       VALUES (?,?,?,?,?,?,?)")
            ->execute([$userId, $company_name, $email, $phone ?: null, $industry ?: null, $website ?: null, $description ?: null]);

        header('Location: index.php?msg=created');
        exit;
    }
}

page_header('Add Company', 'companies');
?>

<div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
    <a href="index.php" class="btn-ghost">← Back</a>
    <h1 class="page-title" style="margin-bottom:0">Add New Company</h1>
</div>

<?php foreach ($errors as $e) flash($e, 'error'); ?>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Company Name <span class="required">*</span></label>
                <input type="text" name="company_name" value="<?= htmlspecialchars($old['company_name'] ?? '') ?>" placeholder="e.g. Nexora Technologies" required>
            </div>
            <div class="form-group">
                <label>Industry</label>
                <input type="text" name="industry" value="<?= htmlspecialchars($old['industry'] ?? '') ?>" placeholder="e.g. Software & IT Services">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="careers@company.com" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" placeholder="+8801XXXXXXXXX">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Website</label>
                <input type="text" name="website" value="<?= htmlspecialchars($old['website'] ?? '') ?>" placeholder="www.company.com">
            </div>
            <div class="form-group">
                <label>Username (for login) <span class="required">*</span></label>
                <input type="text" name="username" value="<?= htmlspecialchars($old['username'] ?? '') ?>" placeholder="e.g. nexora_hr" required>
                <div class="field-hint">Default password will be: Company@123</div>
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" placeholder="Brief description of the company…"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-success">Save Company</button>
            <a href="index.php" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<?php page_footer(); ?>
