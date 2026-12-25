<?php
// Accès à la table users

// Renvoie l'utilisateur correspondant au login, ou null s'il n'existe pas
function trouverUtilisateurParLogin(PDO $pdo, string $login): ?array
{
    $requete = $pdo->prepare('SELECT user_id, login, mot_de_passe FROM users WHERE login = :login');
    $requete->execute(['login' => $login]);
    $utilisateur = $requete->fetch();

    return $utilisateur ?: null;
}
