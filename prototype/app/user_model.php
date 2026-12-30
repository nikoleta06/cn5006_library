<?php
require_once __DIR__ . '/database.php';

/**
 * Handles the data of the users table.
 */
class UserModel
{
    // The database connection, used only inside this class
    private PDO $pdo;

    /**
     * Opens the database connection when the object is created.
     *
     * @throws PDOException If the connection fails.
     */
    public function __construct()
    {
        $this->pdo = get_db_connection();
    }

    /**
     * Inserts a new user and returns the new id.
     *
     * @param string $username The username.
     * @param string $email The user's email address.
     * @param string $password_hash The hashed password.
     * @param int $role_id The id of the role.
     * @return int The id of the new user.
     */
    public function insert(string $username, string $email, string $password_hash, int $role_id): int
    {
        // 1. Prepare the INSERT with named placeholders
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (username, email, password_hash, role_id)
             VALUES (:username, :email, :password_hash, :role_id)'
        );

        // 2. Execute it with the values
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $password_hash,
            ':role_id' => $role_id
        ]);

        // 3. Return the new id
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Finds a user by email. Returns the row, or false if there is none.
     *
     * @param string $email The user's email address.
     * @return array|false The user's data or false if not found.
     */
    public function find_by_email(string $email): array|false
    {
        // 1. Prepare the SELECT with a placeholder
        $stmt = $this->pdo->prepare(
            'SELECT id, username, email, password_hash, role_id
             FROM users
             WHERE email = :email'
        );

        // 2. Execute it and return one row
        $stmt->execute([':email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}