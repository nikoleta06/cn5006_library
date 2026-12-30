<?php

require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/response.php';
require_once __DIR__ . '/../../app/user_model.php'; 

// Registration code for each role. They exist only on the server.
const REGISTRATION_CODES = [
    ROLE_MEMBER => 'MEMB2026',
    ROLE_LIBRARIAN =>  'LIBR2026'
];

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

// 3. Check that every field exists and is a string (422)
$required_fields = [
    'username',
    'email',
    'password',
    'role_id',
    'registration_code'
];
foreach ($required_fields as $field) {
    if (!isset($data[$field]) || !is_string($data[$field])) {
        send_json(422, [
            'success' => false,
            'message' => 'Μη έγκυρο ή ελλιπές πεδίο: ' . $field
        ]);
    }
}

// 4. Clean the values: trim, lowercase email, role as int 
$username = trim($data['username']);
$email = strtolower(trim($data['email']));
$password = $data['password'];
$role_id = (int) $data['role_id'];
$registration_code = trim($data['registration_code']);

// 5. Validate username, email and password (422)
if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
    send_json(422, [
        'success' => false,
        'message' => 'Το όνομα χρήστη πρέπει να έχει 3-50 χαρακτήρες.'
    ]);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    send_json(422, [
        'success' => false,
        'message' => 'Μη έγκυρη διεύθυνση email.'
    ]);
}
if (strlen($password) < 12 || strlen($password) > 72) {
    send_json(422, [
        'success' => false,
        'message' => 'Ο κωδικός πρέπει να έχει 12-72 χαρακτήρες.'
    ]);
}

// 6. Check the role and its registration code (422).
if (!in_array($data['role_id'], ['1', '2'], true)
    || !isset(REGISTRATION_CODES[$role_id])) {
    send_json(422, [
        'success' => false,
        'message' => 'Μη έγκυρος ρόλος.'
    ]);
}
if (REGISTRATION_CODES[$role_id] !== $registration_code) {
    send_json(422, [
        'success' => false,
        'message' => 'Λανθασμένος κωδικός εγγραφής.'
    ]);
}

// 7. Hash the password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// 8. Insert the user: 201, or 409 for a duplicate, or 500
try {
    $user_model = new UserModel();
    $user_id = $user_model->insert(
        $username,
        $email,
        $password_hash,
        $role_id
    );

    send_json(201, [
        'success' => true,
        'message' => 'Η εγγραφή ολοκληρώθηκε επιτυχώς.',
        'user_id' => $user_id
    ]);
} catch (PDOException $e) {

    if ($e->getCode() === '23000') {
        send_json(409, [
            'success' => false,
            'message' => 'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.'
        ]);
    }

    error_log($e->getMessage());

    send_json(500, [
        'success' => false,
        'message' => 'Παρουσιάστηκε εσωτερικό σφάλμα στον server.'
    ]);
}


