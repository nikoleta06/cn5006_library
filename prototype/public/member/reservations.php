<?php
require_once __DIR__ . '/../../app/auth.php';

//Only members can see this page
require_role(ROLE_MEMBER, '../');
header('Cache-Control: no-store');

//Values used by header.php and navbar.php
$page_title = 'Οι κρατήσεις μου';
$base_path = '../';

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<main>
    <section class="section">
        <div class="container">
            <h1 class="title">Οι κρατήσεις μου</h1>
            <p>Εδώ θα βρίσκεις τα βιβλία που έχεις κρατήσει και την κατάσταση κάθε κράτησης.</p>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>