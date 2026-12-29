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
            <p class="mt-4 mb-6">Διάλεξε ένα βιβλίο από τη στοίβα σου.</p>
            <nav class="shelf" aria-label="Ράφι επιλογών">
                <?php if ($_SESSION['role_id'] === ROLE_MEMBER): ?>
                    <a class="book book-brick" href="member/reservations.php">Οι κρατήσεις μου</a>
                    <a class="book book-leaf" href="member/loans.php">Οι δανεισμοί μου</a>
                <?php elseif ($_SESSION['role_id'] === ROLE_LIBRARIAN): ?>
                    <a class="book book-brick" href="librarian/books.php">Διαχείριση βιβλίων</a>
                    <a class="book book-leaf" href="librarian/loans.php">Διαχείριση δανεισμών</a> 
                <?php endif; ?>
            </nav>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>