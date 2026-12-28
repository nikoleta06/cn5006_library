<?php
require_once __DIR__ . '/../app/auth.php';

// Only logged-in users can see this page
require_login();
header('Cache-control: no-store');

// Values used by header.php and navbar.php
$page_title = "Πίνακας ελέγχου";
$base_path = '';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="section">
        <div class="container">
            <h1 class="title">Πίνακας ελέγχου</h1>
            <p>Καλώς ήρθες, <?=
            htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>.</p>
            <p class="mt-4">Από το μενού μπορείς να δεις τις διαθέσιμες επιλογές για τον λογαριασμό σου.</p>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

