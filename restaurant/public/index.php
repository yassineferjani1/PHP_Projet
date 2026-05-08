<?php
/**
 * Point d'entrée principal de l'application
 * Tout passe par ce fichier (Front Controller Pattern)
 */

// Définir la constante racine
define('ROOT_PATH', __DIR__);

// Charger le routeur (qui charge config/app.php)
require_once __DIR__ . '/routes/web.php';