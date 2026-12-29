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
    <div class="container">
      <div class="columns is-vcentered">
        <div class="column">
          <div class="home-heading">
            <img class="home-icon" src="../pictures/book.svg" alt="">
            <h1 class="title home-title">Βικελαία Δημοτική Βιβλιοθήκη</h1>
          </div>
          <p class="block">
            Είτε ψάχνετε ένα μυθιστόρημα για το βράδυ είτε ένα ήσυχο μέρος για διάβασμα,
            εδώ θα βρείτε τη θέση σας. Δημιουργήστε λογαριασμό και γίνετε μέλος
            της ψηφιακής μας κοινότητας.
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
  <section class="section" id="library">
    <div class="container">
      <h2 class="title">Η βιβλιοθήκη</h2>
      <p class="block">
        Στην καρδιά του Ηρακλείου, απέναντι από το σιντριβάνι στα Λιοντάρια,
        η Βικελαία Βιβλιοθήκη είναι ένας τόπος για όσους αγαπούν τα βιβλία και τη γνώση.
        Πήρε το όνομά της από τον Δημήτριο Βικέλα, που το 1908 άφησε την προσωπική του
        βιβλιοθήκη στον Δήμο Ηρακλείου.
      </p>

      <div class="columns">
        <div class="column">
          <figure>
            <img class="photo" src="../pictures/library_building.jpg" alt="Η πρόσοψη της Βικελαίας Βιβλιοθήκης στο Ηράκλειο">
            <figcaption class="is-size-7">
              Η Βικελαία Βιβλιοθήκη. Φωτογραφία:
              <a href="https://commons.wikimedia.org/wiki/File:Municipal_Library_-_Vikelea.JPG">Dkoukoul</a>,
              <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a>
            </figcaption>
          </figure>
        </div>
        <div class="column">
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

  <!-- Map -->
  <section class="section" id="visit">
    <div class="container">
      <h2 class="title">Πού θα μας βρείτε</h2>
      <div id="library-map"></div>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>