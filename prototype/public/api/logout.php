<?php

require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/response.php';

//1. Accept only POST requests (405)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    send_json(405, [
        'success' => false,
        'message' => 'Επιτρέπεται μόνο POST.'
    ]);
}

//2. Find the current session
start_app_session();

//3.Empty the session data
$_SESSION = [];

//4. Delete the session cookie from the browser
$params = session_get_cookie_params();
setcookie(
    session_name(),
    '',
    time() - 3600,
    $params['path'],
    $params['domain'],
    $params['secure'],
    $params['httponly']
);

//5. Destroy the session on the server
session_destroy();

//6.Go back to the public page
header('Location: ../index.php');
exit();