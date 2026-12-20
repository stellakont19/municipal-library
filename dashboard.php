<?php
require_once __DIR__ . '/includes/bootstrap.php';
$user = require_login();
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<main class="container dashboard">
  <div class="dashboard-heading"><div><span class="eyebrow">ΠΡΟΣΩΠΙΚΟΣ ΧΩΡΟΣ</span><h1>Καλώς ήρθες, <?= e($user['username']) ?>!</h1><p>Έχετε συνδεθεί ως <?= $user['role']==='member'?'Μέλος':'Βιβλιοθηκονόμος' ?>.</p></div><span class="role-pill"><?= $user['role']==='member'?'ΜΕΛΟΣ':'ΒΙΒΛΙΟΘΗΚΟΝΟΜΟΣ' ?></span></div>
  <div class="dashboard-grid">
  <?php if ($user['role']==='member'): ?>
    <a class="dash-card" href="/library/member/catalog.php"><span>▤</span><h2>Κατάλογος βιβλίων</h2><p>Placeholder για αναζήτηση και προβολή βιβλίων.</p></a>
    <a class="dash-card" href="/library/member/reservations.php"><span>◷</span><h2>Οι κρατήσεις μου</h2><p>Placeholder για τη διαχείριση κρατήσεων.</p></a>
    <a class="dash-card" href="/library/member/loans.php"><span>▣</span><h2>Οι δανεισμοί μου</h2><p>Placeholder για την προβολή δανεισμών.</p></a>
  <?php else: ?>
    <a class="dash-card" href="/library/librarian/catalog.php"><span>▤</span><h2>Διαχείριση καταλόγου</h2><p>Placeholder για προσθήκη και ενημέρωση βιβλίων.</p></a>
    <a class="dash-card" href="/library/librarian/reservations.php"><span>◷</span><h2>Κρατήσεις</h2><p>Placeholder για εποπτεία κρατήσεων.</p></a>
    <a class="dash-card" href="/library/librarian/loans.php"><span>▣</span><h2>Δανεισμοί</h2><p>Placeholder για διαχείριση δανεισμών.</p></a>
  <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
