<?php // $base_path is '' or '../', depending on the folder of the page. ?>
<nav class="navbar is-dark" aria-label="Κύρια πλοήγηση">
  
  <div class="navbar-brand">
    <a class="navbar-item" href="<?= $base_path ?>index.php"><img class="menu-icon" src="<?= $base_path ?>../pictures/icons/logo.svg" alt="">Βικελαία Βιβλιοθήκη</a>
    <button type="button" class="navbar-burger" aria-label="Μενού" aria-expanded="false" aria-controls="main-menu">
      <span></span><span></span><span></span><span></span>
    </button>
  </div>

  <div id="main-menu" class="navbar-menu">
    <div class="navbar-end">
      <?php if (isset($_SESSION['user_id'])): ?>
        <!-- Logged-in users -->
        <a class="navbar-item" href="<?= $base_path ?>dashboard.php"><img class="menu-icon" src="<?= $base_path ?>../pictures/icons/dashboard.svg" alt="">Πίνακας ελέγχου</a>

        <?php if ($_SESSION['role_id'] === ROLE_MEMBER): ?>
          <!-- Member menu -->
          <a class="navbar-item" href="<?= $base_path ?>member/reservations.php"><img class="menu-icon" src="<?= $base_path ?>../pictures/icons/reservations.svg" alt="">Οι κρατήσεις μου</a>
          <a class="navbar-item" href="<?= $base_path ?>member/loans.php"><img class="menu-icon" src="<?= $base_path ?>../pictures/icons/loans.svg" alt="">Οι δανεισμοί μου</a>

        <?php elseif ($_SESSION['role_id'] === ROLE_LIBRARIAN): ?>
          <!-- Librarian menu -->
          <a class="navbar-item" href="<?= $base_path ?>librarian/books.php"><img class="menu-icon" src="<?= $base_path ?>../pictures/icons/books.svg" alt="">Διαχείριση βιβλίων</a>
          <a class="navbar-item" href="<?= $base_path ?>librarian/loans.php"><img class="menu-icon" src="<?= $base_path ?>../pictures/icons/loans.svg" alt="">Διαχείριση δανεισμών</a>
        <?php endif; ?>
        <form class="navbar-item" action="<?= $base_path ?>api/logout.php" method="post">
          <input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
          <button class="button is-light" type="submit">Αποσύνδεση</button>
        </form>
      <?php else: ?>
        <!-- Visitors -->
        <a class="navbar-item" href="<?= $base_path ?>index.php"><img class="menu-icon" src="<?= $base_path ?>../pictures/icons/home.svg" alt="">Αρχική</a>
        <a class="navbar-item" href="<?= $base_path ?>login.php"><img class="menu-icon" src="<?= $base_path ?>../pictures/icons/login.svg" alt="">Σύνδεση</a>
        <a class="navbar-item" href="<?= $base_path ?>register.php"><img class="menu-icon" src="<?= $base_path ?>../pictures/icons/register.svg" alt="">Εγγραφή</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<script src="<?= $base_path ?>assets/js/navbar.js" defer></script>