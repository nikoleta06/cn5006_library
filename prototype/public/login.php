<?php
require_once __DIR__ . '/../app/auth.php';
redirect_if_logged_in();
//Values used by header.php and navbar.php
$page_title = 'Σύνδεση';
$base_path = '';
$js_path = 'assets/js/login.js';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main>
    <section class="section">
        <div class="catalogue-card">
            <h1 class="title">Σύνδεση</h1>

            <form id="login-form" method="post" novalidate>
                
                <!-- Email-->
                <div class="field">
                    <label class="label" for="email">Email</label>
                    <div class="control">
                        <input class="input" type="email" id="email"
                        name="email" autocomplete="username" required>
                    </div>
                    <p class="help is-danger" id="email-error"></p>
                </div>

                <!--Password-->
                <div class="field">
                    <label class="label" for="password">Κωδικός πρόσβασης</label>
                    <div class="control password-field">
                        <input class="input" type="password" id="password"
                        name="password" autocomplete="current-password" required>
                        <button class="eye-button" type="button" id="show-password" aria-label="Εμφάνιση κωδικού">
                            <img id="eye-icon" src="../pictures/icons/eye.svg" alt="">
                        </button>
                    </div>
                    <p class="help is-danger" id="password-error"></p>
                </div>

                <!--Submit button-->
                <button class="button site-button" type="submit"
                id="login-button">Σύνδεση</button>

            </form>

            <!--Result message -->
            <div id="login-result"
                class="notification is-hidden mt-4" role="status"></div>
        </div>
    </section>
</main>

<!--common.js-->
<script src="assets/js/common.js" defer></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>