<?php
// Accès à la table villes

// Recherche une ville par son nom exact (sans tenir compte des majuscules)
function rechercherVille(PDO $pdo, string $nom): ?array
{
    $requete = $pdo->prepare('SELECT ville_id, nom, pays FROM villes WHERE LOWER(nom) = LOWER(:nom)');
    $requete->execute(['nom' => $nom]);
    $ville = $requete->fetch();

    return $ville ?: null;
}

// Renvoie tous les détails d'une ville grâce à son identifiant
function trouverVilleParId(PDO $pdo, int $villeId): ?array
{
    $requete = $pdo->prepare(
        'SELECT ville_id, nom, pays, population, description FROM villes WHERE ville_id = :id'
    );
    $requete->execute(['id' => $villeId]);
    $ville = $requete->fetch();

    return $ville ?: null;
}
