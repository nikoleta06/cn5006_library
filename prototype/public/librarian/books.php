<?php
require_once __DIR__ . '/../../app/auth.php';

//  Only librarians can see this page
require_role(ROLE_LIBRARIAN, '../');
header('Cache-Control: no-store');

// Values used by header.php and navbar.php
$page_title = ' Διαχείριση βιβλίων';
$base_path = '../';

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<main>
    <section class="section">
        <div class="container">
            <h1 class="title">Διαχείριση βιβλίων</h1>
            <p>Εδώ θα διαχειρίζεσαι τον κατάλογο των βιβλίων και τα αντίτυπα της βιβλιοθήκης.</p>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>