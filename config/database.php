<?php
// Paramètres de connexion à MySQL (valeurs par défaut de XAMPP)
const DB_HOST = 'localhost';
const DB_NAME = 'php_intermediaire_1';
const DB_USER = 'root';
const DB_PASS = '';

// Renvoie une connexion PDO unique, réutilisée par toutes les fonctions
function getPdo(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,      // une erreur SQL lance une exception
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // résultats en tableaux associatifs
                PDO::ATTR_EMULATE_PREPARES => false,              // vraies requêtes préparées
            ]
        );
    }

    return $pdo;
}
