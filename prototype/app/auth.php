<?php

// Role ids, same as in the roles table
const ROLE_MEMBER = 1;
const ROLE_LIBRARIAN = 2;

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

/**
 * Ελέγχει αν ο χρήστης είναι συνδεδεμένος και έχει
 * τον απαιτούμενο ρόλο για πρόσβαση στη σελίδα.
 * Αν δεν έχει τον κατάλληλο ρόλο, επιστρέφει
 * σφάλμα 403 και τερματίζει την εκτέλεση του script.
 *
 * @param int $role_id Το αναγνωριστικό του απαιτούμενου ρόλου.
 * @param string $base_path Η σχετική διαδρομή προς τον φάκελο public.
 * @return void
 */
function require_role(int $role_id, string $base_path = ''): void
{
    // 1. The user must be logged in first
    require_login($base_path);

    // 2. If the user has the required role, allow access
    if (isset($_SESSION['role_id']) && $_SESSION['role_id'] === $role_id) {
        return;
    }

    // 3. Otherwise send status 403, show "Forbidden Action" and stop
    http_response_code(403);
    
    $page_title = 'Forbidden Action';
    require __DIR__ . '/../includes/forbidden.php';

    exit;
}

/**
 * Creates a secure random CSRF token if one does not already exist
 * in the session and returns it.
 *
 * @return string
 */
function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validates the CSRF token submitted with the request.
 * Rejects the request if the token is missing or invalid.
 * @return void
 */
function require_csrf(): void
{
    // 1. Read the token from POST
    $token = $_POST['csrf_token'] ?? '';

    // 2. Validate the token
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        send_json(403, [
            'success' => false,
            'message' => 'Μη έγκυρο CSRF token.'
        ]);
    }
}
/**
 * Sends users who are already logged in to the dashboard.
 *
 * @return void
 */
function redirect_if_logged_in(): void
{
    start_app_session();

    if (isset($_SESSION['user_id'])) {
        header('Location: dashboard.php');
        exit;
    }
}