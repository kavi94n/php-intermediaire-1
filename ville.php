<?php
// Détail d'une ville, retrouvée grâce au paramètre ville_id de l'adresse (ex. ville.php?ville_id=1)
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/src/villes.php';

exigerConnexion();

$ville = null;
$villeId = filter_input(INPUT_GET, 'ville_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($villeId !== null && $villeId !== false) {
    $ville = trouverVilleParId(getPdo(), $villeId);
}

if ($ville === null) {
    http_response_code(404);
}

$titre = $ville !== null ? $ville['nom'] : 'Ville introuvable';
require __DIR__ . '/includes/header.php';
?>
<section class="carte">
    <a href="index.php" class="retour">← Retour à la recherche</a>

    <?php if ($ville === null) : ?>
        <h1>Ville introuvable</h1>
        <p class="alerte">Cette ville n'existe pas.</p>
    <?php else : ?>
        <h1><?= e($ville['nom']) ?></h1>
        <dl class="details">
            <dt>Pays</dt>
            <dd><?= e($ville['pays']) ?></dd>
            <dt>Population</dt>
            <dd><?= number_format((int) $ville['population'], 0, ',', ' ') ?> habitants</dd>
            <dt>Description</dt>
            <dd><?= e($ville['description']) ?></dd>
        </dl>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
