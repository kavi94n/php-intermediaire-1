<?php /** @var string $titre */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre) ?> – Recherche de villes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="entete">
        <a href="index.php" class="logo">Recherche de villes</a>
        <?php if (estConnecte()) : ?>
            <span class="utilisateur">
                Connecté : <strong><?= e($_SESSION['login']) ?></strong>
                · <a href="deconnexion.php">Se déconnecter</a>
            </span>
        <?php endif; ?>
    </header>
    <main>
