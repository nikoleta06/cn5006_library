<?php
require_once __DIR__ . '/../app/auth.php';
redirect_if_logged_in();
// Values used by header.php and navbar.php
$page_title = "Εγγραφή";
$base_path = '';
$js_path = 'assets/js/register.js';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="section">
        <div class="catalogue-card">
            <h1 class="title">Εγγραφή</h1>

            <form id="register-form" method="post" novalidate>
                <!--Username field-->
                <div class="field">
                    <label class="label" for="username">Όνομα Χρήστη</label>
                    <div class="control">
                        <input class="input" type="text" name="username"
                          id="username" maxlength="50" autocomplete="username" required>
                    </div>
                    <p class="help is-danger" id="username-error"></p>
                </div>
                <!--Email field-->
                <div class="field">
                    <label class="label" for="email">Email</label>
                    <div class="control">
                        <input class="input" type="email" name="email"
                          id="email" maxlength="190" autocomplete="email" required>
                    </div>
                    <p class="help is-danger" id="email-error"></p>
                </div>
                <!--Password field-->
                <div class="field">
                    <label class="label" for="password">Κωδικός Πρόσβασης</label>
                    <div class="control password-field">
                        <input class="input" type="password" name="password"
                          id="password" autocomplete="new-password" required>
                        <button class="eye-button" type="button" id="show-password" aria-label="Εμφάνιση κωδικού">
                            <img id="eye-icon" src="../pictures/icons/eye.svg" alt="">
                        </button>
                    </div>
                    <p class="help is-danger" id="password-error"></p>
                </div>
                <!--Role field-->
                <div class="field">
                    <label class="label" for="role_id">Ρόλος</label>
                    <div class="control">
                        <div class="select">
                            <select name="role_id" id="role_id" required>
                                <option value="">Επιλέξτε ρόλο</option>
                                <option value="1">Μέλος</option>
                                <option value="2">Βιβλιοθηκονόμος</option>
                            </select>
                        </div>
                    </div>
                    <p class="help is-danger" id="role_id-error"></p>
                </div>
                <!--Registration code -->
                <div class="field">
                    <label class="label" for="registration_code">Κωδικός Εγγραφής</label>
                    <div class="control">
                        <input class="input" type="password" name="registration_code"
                          id="registration_code" autocomplete="off" required>
                    </div>
                    <p class="help is-danger" id="registration_code-error"></p>
                </div>
                <!--Submit button-->
                <button class="button site-button" type="submit" 
                  id="register-button">Εγγραφή</button>
            </form>
            <div id="register-result" class="notification is-hidden mt-4"
                role="status"></div>
        </div>
    </section>
</main>
<script src="assets/js/common.js" defer></script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>