<?php
require_once __DIR__ . '/../app/auth.php';
start_app_session();
// Values used by header.php and navbar.php
$page_title = 'Βικελαία Δημοτική Βιβλιοθήκη';
$css_path = 'assets/css/style.css';
$js_path = 'assets/js/index.js';
$use_leaflet = true;
$base_path = '';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main>
  <section class="section">
    <div class="container">
      <h1 class="title">Βικελαία Δημοτική Βιβλιοθήκη</h1>
      <p class="block">
        Στην καρδιά του Ηρακλείου, απέναντι από το σιντριβάνι στα Λιοντάρια,
        η Βικελαία Βιβλιοθήκη είναι ένας τόπος για όσους αγαπούν τα βιβλία και τη γνώση.
        Πήρε το όνομά της από τον Δημήτριο Βικέλα, που το 1908 άφησε την προσωπική του
        βιβλιοθήκη στον Δήμο Ηρακλείου.
      </p>
      <p class="block">
        Είτε ψάχνετε ένα μυθιστόρημα για το βράδυ είτε ένα ήσυχο μέρος για διάβασμα,
        εδώ θα βρείτε τη θέση σας. Δημιουργήστε λογαριασμό και γίνετε μέλος
        της ψηφιακής μας κοινότητας.
      </p>

      <div class="columns">
        <div class="column">
          <figure>
            <img src="../pictures/library_building.jpg" alt="Η πρόσοψη της Βικελαίας Βιβλιοθήκης στο Ηράκλειο">
            <figcaption class="is-size-7">
              Η Βικελαία Βιβλιοθήκη. Φωτογραφία:
              <a href="https://commons.wikimedia.org/wiki/File:Municipal_Library_-_Vikelea.JPG">Dkoukoul</a>,
              <a href="https://creativecommons.org/licenses/by-sa/3.0/">CC BY-SA 3.0</a>
            </figcaption>
          </figure>
        </div>
        <div class="column">
          <figure>
            <img src="../pictures/reading_room.jpg" alt="Αναγνωστήριο με ράφια βιβλίων και τραπέζια μελέτης">
            <figcaption class="is-size-7">
              Ενδεικτική εικόνα: Δημοτική Βιβλιοθήκη Πάτρας. Φωτογραφία:
              <a href="https://commons.wikimedia.org/wiki/File:Municipal_Library_of_Patra_interior.jpg">Θεοδωρος</a>, public domain
            </figcaption>
          </figure>
        </div>
      </div>

      <h2 class="title is-4">Πού θα μας βρείτε</h2>
      <div id="library-map"></div>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>