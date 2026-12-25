<?php
// Accès à la table search (suivi des recherches)

// Enregistre qu'un utilisateur a recherché une ville
function enregistrerRecherche(PDO $pdo, int $userId, int $villeId): void
{
    $requete = $pdo->prepare('INSERT INTO search (user_id, ville_id) VALUES (:user_id, :ville_id)');
    $requete->execute(['user_id' => $userId, 'ville_id' => $villeId]);
}

// Liste des villes déjà recherchées par un utilisateur, de la plus récente à la plus ancienne.
// La jointure (JOIN) relie chaque recherche à sa ville pour récupérer son nom.
function historiqueRecherches(PDO $pdo, int $userId): array
{
    $requete = $pdo->prepare(
        'SELECT villes.ville_id, villes.nom, villes.pays
         FROM search
         INNER JOIN villes ON villes.ville_id = search.ville_id
         WHERE search.user_id = :user_id
         GROUP BY villes.ville_id, villes.nom, villes.pays
         ORDER BY MAX(search.search_id) DESC'
    );
    $requete->execute(['user_id' => $userId]);

    return $requete->fetchAll();
}
