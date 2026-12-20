<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (current_user()) redirect('/library/dashboard.php');
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') $error = 'Συμπληρώστε σωστά το email και τον κωδικό πρόσβασης.';
    else {
        $stmt = db()->prepare('SELECT u.id,u.username,u.email,u.password_hash,u.role_id,r.role_key FROM users u JOIN roles r ON r.id=u.role_id WHERE u.email=? AND u.is_active=1 LIMIT 1');
        $stmt->execute([$email]);
        $record = $stmt->fetch();
        if ($record && password_verify($password, $record['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$record['id'];
            $_SESSION['username'] = $record['username'];
            $_SESSION['role_id'] = (int)$record['role_id'];
            $_SESSION['role'] = $record['role_key'];
            redirect('/library/dashboard.php');
        }
        $error = 'Τα στοιχεία σύνδεσης δεν είναι σωστά.';
    }
}
$pageTitle = 'Σύνδεση';
require __DIR__ . '/../includes/header.php';
?>
<main class="auth-wrap"><section class="auth-card"><span class="eyebrow">ΚΑΛΩΣ ΗΡΘΑΤΕ ΠΙΣΩ</span><h1>Σύνδεση</h1><p>Συνδεθείτε για να συνεχίσετε στην εφαρμογή.</p>
<?php if (isset($_GET['registered'])): ?><div class="alert success">Η εγγραφή ολοκληρώθηκε. Μπορείτε τώρα να συνδεθείτε.</div><?php endif; ?>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Email<input type="email" name="email" required value="<?= e($email) ?>" autocomplete="email"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="button button-primary full" type="submit">Σύνδεση</button>
</form><p class="form-bottom">Δεν έχετε λογαριασμό; <a href="/library/auth/register.php">Εγγραφείτε</a>.</p></section></main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
