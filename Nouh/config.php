<?php
// Configuration de la base de données — Nouh Store
$host     = 'localhost';
$dbname   = 'nouhstore_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log("DB Connection Error: " . $e->getMessage());
    die("Erreur de connexion à la base de données. Veuillez configurer XAMPP correctement.");
}

// Constantes globales du site
define('SITE_NAME',     'Nouh Store');
define('SITE_OWNER',    'Nouh Atanan');
define('CURRENCY',      'MAD');
define('TAX_RATE',      0.20);
define('SHIPPING_FEE',  40.00);
define('FREE_SHIPPING', 500.00);
?>
