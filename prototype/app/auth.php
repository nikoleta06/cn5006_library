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