<?php

/**
 * Δημιουργεί ή ανακτά ένα υπάρχον session
 * με ασφαλείς ρυθμίσεις.
 *
 * @return void
 */
function start_app_session(): void
{
    // 1. Stop if a session is already active
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    // 2. Strict mode and cookies only
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    // 3. Session name
    session_name('LIBRARYSESSID');

    // 4. Cookie settings
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    // 5. Start the session
    session_start();
}

/**
 * Ελέγχει αν ο χρήστης είναι συνδεδεμένος.
 * Αν δεν είναι, τον ανακατευθύνει στη σελίδα σύνδεσης
 * και τερματίζει την εκτέλεση του script.
 *
 * @param string $base_path Η σχετική διαδρομή προς τον φάκελο public.
 * @return void
 */
function require_login(string $base_path = ''): void
{
    // 1. Start or resume the session
    start_app_session();

    // 2. If the user is logged in, stop here (allow access)
    if (isset($_SESSION['user_id'])) {
        return;
    }

    // 3. Otherwise redirect to login.php and stop the script
    header('Location: ' . $base_path . 'login.php');
    exit;
}

