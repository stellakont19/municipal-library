<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (current_user()) redirect('/library/dashboard.php');
$errors = [];
$username = $email = $role = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $role = (string)($_POST['role'] ?? '');
    $code = trim((string)($_POST['registration_code'] ?? ''));
    if (mb_strlen($username) < 3 || mb_strlen($username) > 40) $errors[] = 'Το username πρέπει να έχει 3–40 χαρακτήρες.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Πληκτρολογήστε έγκυρη διεύθυνση email.';
    if (strlen($password) < 8) $errors[] = 'Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
    if (!in_array($role, ['member','librarian'], true)) $errors[] = 'Επιλέξτε έγκυρο ρόλο.';
    $expected = $role === 'member' ? MEMBER_CODE : ($role === 'librarian' ? LIBRARIAN_CODE : '');
    if ($expected === '' || !hash_equals($expected, $code)) $errors[] = 'Ο ειδικός κωδικός εγγραφής δεν είναι σωστός.';
    if (!$errors) {
        try {
            $stmt = db()->prepare('INSERT INTO users (username,email,password_hash,role_id) SELECT ?,?,?,id FROM roles WHERE role_key=?');
            $stmt->execute([$username, strtolower($email), password_hash($password, PASSWORD_DEFAULT), $role]);
            redirect('/library/auth/login.php?registered=1');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') $errors[] = 'Το username ή το email χρησιμοποιείται ήδη.';
            else $errors[] = 'Παρουσιάστηκε σφάλμα κατά την εγγραφή. Δοκιμάστε ξανά.';
        }
    }
}
$pageTitle = 'Εγγραφή';
require __DIR__ . '/../includes/header.php';
?>
<main class="auth-wrap"><section class="auth-card"><span class="eyebrow">ΔΗΜΙΟΥΡΓΙΑ ΛΟΓΑΡΙΑΣΜΟΥ</span><h1>Εγγραφή χρήστη</h1><p>Συμπληρώστε τα στοιχεία σας για να αποκτήσετε πρόσβαση.</p>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<form id="register-form" method="post" novalidate>
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Username<input name="username" required minlength="3" maxlength="40" value="<?= e($username) ?>" autocomplete="username"></label>
<label>Email<input type="email" name="email" required value="<?= e($email) ?>" autocomplete="email"></label>
<label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
<label>Ρόλος<select name="role" required><option value="">Επιλέξτε ρόλο</option><option value="member" <?= $role==='member'?'selected':'' ?>>Μέλος</option><option value="librarian" <?= $role==='librarian'?'selected':'' ?>>Βιβλιοθηκονόμος</option></select></label>
<label>Ειδικός κωδικός εγγραφής<input name="registration_code" required autocomplete="off"></label>
<button class="button button-primary full" type="submit">Δημιουργία λογαριασμού</button>
</form><p class="form-bottom">Έχετε ήδη λογαριασμό; <a href="/library/auth/login.php">Συνδεθείτε</a>.</p></section></main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
