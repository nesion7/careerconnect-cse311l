<?php
require_once '../includes/db.php';
require_once '../includes/layout.php';

$id = $_GET['id'] ?? '';
if (!$id) { header('Location: index.php'); exit; }

$company = $pdo->prepare("SELECT * FROM companies WHERE company_id = ?");
$company->execute([$id]);
$company = $company->fetch();
if (!$company) { header('Location: index.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = trim($_POST['company_name'] ?? '');
    $email        = trim($_POST['email']        ?? '');
    $phone        = trim($_POST['phone']        ?? '');
    $industry     = trim($_POST['industry']     ?? '');
    $website      = trim($_POST['website']      ?? '');
    $description  = trim($_POST['description']  ?? '');

    if (!$company_name) $errors[] = 'Company name is required.';
    if (!$email)        $errors[] = 'Email is required.';

    if (!$errors) {
        $dup = $pdo->prepare("SELECT company_id FROM companies WHERE (company_name=? OR email=?) AND company_id != ?");
        $dup->execute([$company_name, $email, $id]);
        if ($dup->fetch()) $errors[] = 'Another company already uses this name or email.';
    }

    if (!$errors) {
        $pdo->prepare("UPDATE companies SET company_name=?, email=?, phone=?, industry=?, website=?, description=? WHERE company_id=?")
            ->execute([$company_name, $email, $phone ?: null, $industry ?: null, $website ?: null, $description ?: null, $id]);
        header('Location: index.php?msg=updated');
        exit;
    }

    $company = array_merge($company, $_POST);
}

page_header('Edit Company', 'companies');
?>

<div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
    <a href="index.php" class="btn-ghost">← Back</a>
    <h1 class="page-title" style="margin-bottom:0">Edit Company</h1>
</div>

<?php foreach ($errors as $e) flash($e, 'error'); ?>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Company Name <span class="required">*</span></label>
                <input type="text" name="company_name" value="<?= htmlspecialchars($company['company_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Industry</label>
                <input type="text" name="industry" value="<?= htmlspecialchars($company['industry'] ?? '') ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" value="<?= htmlspecialchars($company['email']) ?>" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($company['phone'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Website</label>
            <input type="text" name="website" value="<?= htmlspecialchars($company['website'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description"><?= htmlspecialchars($company['description'] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Update Company</button>
            <a href="index.php" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<?php page_footer(); ?>
