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