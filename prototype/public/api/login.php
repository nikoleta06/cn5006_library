<?php

require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/response.php';
require_once __DIR__ . '/../../app/user_model.php';

// 1. Accept only POST requests (405)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    send_json(405, [
        'success' => false,
        'message' => 'Επιτρέπεται μόνο POST.'
    ]);
}
// 2. Read the JSON body (400 if it is not an array)
$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    send_json(400, [
        'success' => false,
        'message' => 'Μη έγκυρα δεδομένα JSON.'
    ]);
}
// 3. Check that email and password exist and are strings (422)
foreach (['email', 'password'] as $field) {
    if (!isset($data[$field]) || !is_string($data[$field])) {
        send_json(422, [
            'success' => false,
            'message' => 'Μη έγκυρο ή ελλιπές πεδίο: ' . $field
        ]);
    }
}
// 4. Clean the email: trim and lowercase
$email = strtolower(trim($data['email']));
$password = $data['password'];
// 5. Check the email format and that the password is not empty (422)
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    send_json(422, [
        'success' => false,
        'message' => 'Εισαγάγετε έγκυρο email και κωδικό πρόσβασης.'
    ]);
}
try {
    // 6. Find the user and verify the password (401)
    $user_model = new UserModel();
    $user = $user_model->find_by_email($email);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        send_json(401, [
            'success' => false,
            'message' => 'Λάθος email ή κωδικός.'
        ]);
    }
    // 7. Start the session with a new id
    start_app_session();
    session_regenerate_id(true);
    $_SESSION = [];
    // 8. Save user_id, username and role_id in the session
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role_id'] = (int) $user['role_id'];
    // 9. Send 200 with the redirect
    send_json(200, [
        'success' => true,
        'message' => 'Η σύνδεση ολοκληρώθηκε επιτυχώς.',
        'redirect' => 'dashboard.php'
    ]);
} catch (PDOException $e) {
    // 10. Log the error and send 500
    error_log($e->getMessage());

    send_json(500, [
        'success' => false,
        'message' => 'Παρουσιάστηκε εσωτερικό σφάλμα στον server.'
    ]);
}