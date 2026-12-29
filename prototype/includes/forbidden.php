<?php
// Shown by require_role(), which sets $page_title and $base_path
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';
?>
<main>
    <section class="section">
        <div class="catalogue-card">
            <h1 class="title">Forbidden Action</h1>
            <p class="mb-5">Δεν έχεις δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>
            <a class="button site-button" href="<?= $base_path ?>dashboard.php">Πίνακας ελέγχου</a>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/footer.php'; ?>