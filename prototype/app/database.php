<?php
/**
 * Δημιουργεί και επιστρέφει σύνδεση PDO προς τη MySQL.
 * Οι ρυθμίσεις διαβάζονται από το config.php.
 *
 * @return PDO Η σύνδεση με τη βάση δεδομένων.
 * @throws PDOException Αν η σύνδεση αποτύχει.
 */
function get_db_connection(): PDO {
    // Φορτώνει τον πίνακα ρυθμίσεων από το config.php (ίδιος φάκελος)
    $config = require __DIR__ . '/config.php';

    // DSN: τύπος βάσης, host, ΘΥΡΑ, όνομα βάσης και κωδικοποίηση
    $dsn  = 'mysql:host=' . $config['host'];
    $dsn .= ';port=' . $config['port'];       // ← εδώ μπαίνει η 3307
    $dsn .= ';dbname=' . $config['name'];
    $dsn .= ';charset=utf8mb4';

    $pdo = new PDO($dsn, $config['user'], $config['password']);
    // Τα σφάλματα SQL "πετάγονται" ως exceptions, ώστε να τα πιάνουμε με try/catch
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Πραγματικά prepared statements της MySQL (προστασία από SQL injection)
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    return $pdo;
}