<?php
/**
 * Configuration de la base de données
 * Utilise PDO avec des options sécurisées
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'GestionRestaurant');
define('DB_USER', 'root');         // Modifier pour la production
define('DB_PASS', '');             // Modifier pour la production
define('DB_CHARSET', 'utf8mb4');

// Configuration de l'application
define('APP_NAME', 'Mon Resto');
define('APP_URL', 'http://localhost/restaurant');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', APP_URL . '/uploads/');
define('DEFAULT_IMG', APP_URL . '/assets/images/no-image.png');

/**
 * Classe Database - Singleton PDO
 */
class Database {
    private static ?PDO $instance = null;

    /**
     * Retourne l'instance PDO unique
     */
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
                ];
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // En production, logger l'erreur et afficher un message générique
                error_log("Erreur DB: " . $e->getMessage());
                die(json_encode(['error' => 'Connexion à la base de données impossible.']));
            }
        }
        return self::$instance;
    }

    // Empêcher clonage et instanciation directe
    private function __construct() {}
    private function __clone() {}
}