<?php
require_once __DIR__ . '/database.php';

/**
 * Εισάγει έναν νέο χρήστη στον πίνακα users
 * χρησιμοποιώντας prepared statement και επιστρέφει το id του.
 * 
 * @param string $username Το όνομα χρήστη
 * @param string $email Η διεύθυνση email του χρήστη. 
 * @param string $password_hash Ο κατακερματισμένος κωδικός πρόσβασης. 
 * @param int $role_id Το αναγνωριστικό του ρόλου. 
 * @return int Το id του νέου χρήστη. 
 */
function insert_user(string $username, string $email, string $password_hash, int $role_id): int
{
    // 1. Get the database connection 
    $pdo = get_db_connection();

    //2. Prepare the INSERT with named placeholders
    $stmt = $pdo->prepare(
        'INSERT INTO users (username, email, password_hash, role_id)
         VALUES (:username, :email, :password_hash, :role_id)'      
    );

    // 3. Execute it with the values
    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password_hash' => $password_hash,
        ':role_id' => $role_id
    ]);

    // 4. Return the new id 
    return (int) $pdo->lastInsertId();
}

/**
 * Finds a user by email. Returns the row, or false if there is none.
 *
 * @param string $email The user's email address.
 * @return array|false The user's data or false if not found.
 */
function find_user_by_email(string $email): array|false
{
    // 1. Get the connection
    $pdo = get_db_connection();

    // 2. Prepare the SELECT with a placeholder
    $stmt = $pdo->prepare(
        'SELECT id, username, email, password_hash, role_id
         FROM users
         WHERE email = :email'
    );

    // 3. Execute it and return one row
    $stmt->execute([
        'email' => $email
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}