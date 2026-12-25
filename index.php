<?php
// Point d'entrée du site : page de recherche (réservée aux utilisateurs connectés)
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/src/villes.php';
require __DIR__ . '/src/recherches.php';

exigerConnexion();

$pdo = getPdo();
$userId = $_SESSION['user_id'];

$recherche = '';
$resultat = null;
$message = null;

// Traitement du formulaire de recherche (envoyé en GET : la recherche apparaît dans l'adresse)
if (isset($_GET['ville']) && is_string($_GET['ville'])) {
    $recherche = trim($_GET['ville']);

    if ($recherche === '') {
        $message = 'Veuillez saisir le nom d\'une ville.';
    } else {
        $resultat = rechercherVille($pdo, $recherche);

        if ($resultat !== null) {
            // On n'enregistre que les recherches qui ont donné un résultat
            enregistrerRecherche($pdo, $userId, (int) $resultat['ville_id']);
        } else {
            $message = 'Aucune ville ne correspond à « ' . $recherche . ' ».';
        }
    }
}

// Historique lu APRÈS l'enregistrement : la nouvelle recherche y apparaît tout de suite
$historique = historiqueRecherches($pdo, $userId);

$titre = 'Recherche';
require __DIR__ . '/includes/header.php';
?>
<section class="carte">
    <h1>Rechercher une ville</h1>

    <form action="index.php" method="get" class="recherche">
        <label for="ville">Nom de la ville</label>
        <div class="ligne">
            <input type="text" id="ville" name="ville" value="<?= e($recherche) ?>" placeholder="Ex. : Paris" required>
            <button type="submit">Rechercher</button>
        </div>
    </form>

    <?php if ($resultat !== null) : ?>
        <p class="succes">
            Résultat :
            <a href="ville.php?ville_id=<?= (int) $resultat['ville_id'] ?>"><?= e($resultat['nom']) ?> (<?= e($resultat['pays']) ?>)</a>
        </p>
    <?php elseif ($message !== null) : ?>
        <p class="alerte"><?= e($message) ?></p>
    <?php endif; ?>
</section>

<section class="carte">
    <h2>Mes recherches</h2>

    <?php if ($historique === []) : ?>
        <p class="discret">Vous n'avez encore effectué aucune recherche.</p>
    <?php else : ?>
        <ul class="historique">
            <?php foreach ($historique as $ville) : ?>
                <li><a href="ville.php?ville_id=<?= (int) $ville['ville_id'] ?>"><?= e($ville['nom']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
