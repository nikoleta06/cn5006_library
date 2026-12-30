<?php
require_once __DIR__ . '/../app/auth.php';
start_app_session();
// Values used by header.php and navbar.php
$page_title = 'Βικελαία Δημοτική Βιβλιοθήκη';
$js_path = 'assets/js/index.js';
$use_leaflet = true;
$base_path = '';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main>
  <!-- Welcome text and bookshelf -->
  <section class="section">
    <div class="container is-max-desktop">
      <div class="columns is-variable is-6 is-vcentered">
        <div class="column">
          <div class="home-heading">
            <img class="home-icon" src="../pictures/book.svg" alt="">
            <h1 class="title home-title">Βικελαία Δημοτική Βιβλιοθήκη</h1>
          </div>
          <p class="block">
            Ένα μυθιστόρημα για το βράδυ ή ένα ήσυχο τραπέζι για διάβασμα;
            Διαλέξτε ένα βιβλίο από τη στοίβα και ξεκινήστε.
          </p>
        </div>
        <div class="column">
          <nav class="shelf" aria-label="Ράφι επιλογών">
            <a class="book book-brick" href="#library">Η βιβλιοθήκη</a>
            <a class="book book-leaf" href="#visit">Πού θα μας βρείτε</a>
            <?php if (isset($_SESSION['user_id'])): ?>
              <a class="book book-sky" href="dashboard.php">Πίνακας ελέγχου</a>
            <?php else: ?>
              <a class="book book-sky" href="login.php">Σύνδεση</a>
              <a class="book book-ink" href="register.php">Εγγραφή</a>
            <?php endif; ?>
          </nav>
        </div>
      </div>
    </div>
  </section>

    <!-- About the library -->
  <section class="section section-white" id="library">
    <div class="container is-max-desktop">
      <div class="columns is-variable is-6">
        <div class="column is-5">
          <h2 class="title">Μια δωρεά που έγινε βιβλιοθήκη</h2>
          <p class="block">
            Το 1908 ο Δημήτριος Βικέλας άφησε την προσωπική του βιβλιοθήκη
            στον Δήμο Ηρακλείου. Από τα δικά του βιβλία ξεκίνησε η Βικελαία.
          </p>
          <p class="block">
            Σήμερα θα τη βρείτε στην καρδιά της πόλης, απέναντι από το σιντριβάνι
            στα Λιοντάρια, ανοιχτή σε όσους αγαπούν το διάβασμα.
          </p>
        </div>
        <div class="column photos">
          <figure>
            <img class="photo" src="../pictures/library_building.jpg" alt="Η πρόσοψη της Βικελαίας Βιβλιοθήκης στο Ηράκλειο">
            <figcaption class="is-size-7">
              Η Βικελαία Βιβλιοθήκη. Φωτογραφία:
              <a href="https://commons.wikimedia.org/wiki/File:Municipal_Library_-_Vikelea.JPG">Dkoukoul</a>,
              <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a>
            </figcaption>
          </figure>
          <figure>
            <img class="photo" src="../pictures/reading_room.jpg" alt="Αναγνωστήριο με ράφια βιβλίων και τραπέζια μελέτης">
            <figcaption class="is-size-7">
              Ενδεικτική εικόνα: Δημοτική Βιβλιοθήκη Πάτρας. Φωτογραφία:
              <a href="https://commons.wikimedia.org/wiki/File:Municipal_Library_of_Patra_interior.jpg">Θεοδωρος</a>, public domain
            </figcaption>
          </figure>
        </div>
      </div>
    </div>
  </section>

  <!-- How to become a member -->
  <section class="section">
    <div class="container is-max-desktop">
      <h2 class="title">Γίνετε μέλος σε τρία βήματα</h2>
      <ol class="columns steps">
        <li class="column">
          <h3 class="step-title">Πάρτε τον κωδικό</h3>
          <p>Ζητήστε τον κωδικό εγγραφής από το προσωπικό της βιβλιοθήκης.</p>
        </li>
        <li class="column">
          <h3 class="step-title">Κάντε εγγραφή</h3>
          <p>Συμπληρώστε τα στοιχεία σας και τον κωδικό στη φόρμα εγγραφής.</p>
        </li>
        <li class="column">
          <h3 class="step-title">Συνδεθείτε</h3>
          <p>Μπείτε με το email σας και δείτε τη δική σας στοίβα βιβλίων.</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- Address and map -->
  <section class="section section-white" id="visit">
    <div class="container is-max-desktop">
      <div class="columns is-variable is-6 is-vcentered">
        <div class="column is-5">
          <h2 class="title">Πού θα μας βρείτε</h2>
          <p class="block">
            Πλατεία Ελευθερίου Βενιζέλου (Λιοντάρια)<br>
            Ηράκλειο Κρήτης
          </p>
          <a class="button site-button" href="https://www.openstreetmap.org/?mlat=35.33896&mlon=25.13335#map=17/35.33896/25.13335">Άνοιγμα στον χάρτη</a>
        </div>
        <div class="column">
          <div id="library-map"></div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>