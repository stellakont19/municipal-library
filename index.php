<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Αρχική';
$includeLeaflet = true;
require __DIR__ . '/includes/header.php';
?>
<main>
<section class="hero">
  <div class="hero-content">
    <span class="eyebrow">ΔΗΜΟΤΙΚΟΣ ΧΩΡΟΣ ΠΟΛΙΤΙΣΜΟΥ</span>
    <h1>Οι ιστορίες ενώνουν την πόλη.</h1>
    <p>Ανακάλυψε έναν φιλόξενο χώρο ανάγνωσης, μάθησης και δημιουργίας στη Δημοτική Βιβλιοθήκη Αθηνών.</p>
    <div class="hero-actions"><a class="button button-light" href="/library/auth/register.php">Γίνε μέλος</a><a class="button button-outline" href="#about">Μάθε περισσότερα</a></div>
  </div>
  <div class="hero-art" aria-label="Εικονογράφηση βιβλίων"><div class="book book-one"></div><div class="book book-two"></div><div class="book book-three"></div><div class="sun"></div></div>
</section>
<section class="container intro-grid" id="about">
  <div><span class="eyebrow">ΚΑΛΩΣ ΗΡΘΑΤΕ</span><h2>Μια βιβλιοθήκη ανοιχτή σε όλους</h2></div>
  <div><p>Η Δημοτική Βιβλιοθήκη Αθηνών φιλοδοξεί να αποτελέσει σημείο συνάντησης για αναγνώστες κάθε ηλικίας. Στον χώρο της, οι επισκέπτες μπορούν να αναζητήσουν νέες ιδέες, να καλλιεργήσουν τη φιλαναγνωσία και να συμμετέχουν σε πολιτιστικές δράσεις.</p><p>Η παρούσα ιστοσελίδα αποτελεί εκπαιδευτικό πρωτότυπο. Η τοποθεσία του χάρτη είναι ενδεικτική και μπορεί να προσαρμοστεί στα πραγματικά στοιχεία της βιβλιοθήκης.</p></div>
</section>
<section class="features" id="services"><div class="container"><span class="eyebrow">ΤΙ ΘΑ ΒΡΕΙΤΕ</span><h2>Ένας χώρος με πολλές δυνατότητες</h2>
  <div class="feature-grid">
    <article class="feature-card"><span class="feature-icon">▤</span><h3>Συλλογή βιβλίων</h3><p>Λογοτεχνία, επιστήμες, ιστορία και παιδικά βιβλία για κάθε ενδιαφέρον.</p></article>
    <article class="feature-card"><span class="feature-icon">◎</span><h3>Χώρος μελέτης</h3><p>Ήρεμο περιβάλλον για διάβασμα, έρευνα και προσωπική ανάπτυξη.</p></article>
    <article class="feature-card"><span class="feature-icon">✳</span><h3>Πολιτιστικές δράσεις</h3><p>Εκπαιδευτικές συναντήσεις και δράσεις που φέρνουν την κοινότητα κοντά.</p></article>
  </div></div>
</section>
<section class="container location-section" id="location"><div><span class="eyebrow">ΕΠΙΣΚΕΦΘΕΙΤΕ ΜΑΣ</span><h2>Βρείτε τη βιβλιοθήκη</h2><p>Ο χάρτης εμφανίζει ενδεικτικό σημείο στο κέντρο της Αθήνας. Η ακριβής διεύθυνση πρέπει να επιβεβαιωθεί πριν από πραγματική χρήση.</p><p><strong>Περιοχή:</strong> Αθήνα, Αττική</p></div><div id="library-map" class="map" role="application" aria-label="Χάρτης ενδεικτικής τοποθεσίας βιβλιοθήκης"></div></section>
<section class="join-band"><div class="container join-inner"><div><h2>Η επόμενη αγαπημένη σου ιστορία σε περιμένει.</h2><p>Δημιούργησε λογαριασμό για να αποκτήσεις πρόσβαση στις υπηρεσίες της εφαρμογής.</p></div><a class="button button-light" href="/library/auth/register.php">Ξεκίνα τώρα</a></div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const mapNode = document.getElementById('library-map');
  if (mapNode && window.L) {
    const map = L.map(mapNode).setView([37.9838, 23.7275], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
    L.marker([37.9838, 23.7275]).addTo(map).bindPopup('Ενδεικτική τοποθεσία Δημοτικής Βιβλιοθήκης Αθηνών');
  } else if (mapNode) mapNode.textContent = 'Ο χάρτης δεν ήταν δυνατό να φορτωθεί.';
});
</script>
