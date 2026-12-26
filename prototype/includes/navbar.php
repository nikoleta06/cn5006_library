<?php // $base_path is '' or '../', depending on the folder of the page. ?>
<nav class="navbar is-dark" aria-label="Κύρια πλοήγηση">
  <div class="navbar-brand">
    <a class="navbar-item" href="<?= $base_path ?>index.php">Βικελαία Βιβλιοθήκη</a>
    <button type="button" class="navbar-burger" aria-label="Μενού" aria-expanded="false" aria-controls="main-menu">
      <span></span><span></span><span></span><span></span>
    </button>
  </div>
  <div id="main-menu" class="navbar-menu">
    <div class="navbar-end">
      <a class="navbar-item" href="<?= $base_path ?>login.php">Σύνδεση</a>
      <a class="navbar-item" href="<?= $base_path ?>register.php">Εγγραφή</a>
    </div>
  </div>
</nav>
<script src="<?= $base_path ?>assets/js/navbar.js" defer></script>