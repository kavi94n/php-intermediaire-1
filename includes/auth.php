<?php
// Démarre la session et fournit les fonctions liées à l'utilisateur connecté
session_start();

function estConnecte(): bool
{
    return isset($_SESSION['user_id']);
}

// À appeler en haut des pages réservées aux utilisateurs connectés
function exigerConnexion(): void
{
    if (!estConnecte()) {
        header('Location: connexion.php');
        exit;
    }
}

// Raccourci pour afficher un texte en toute sécurité dans le HTML
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}
