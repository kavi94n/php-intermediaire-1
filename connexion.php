<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/src/utilisateurs.php';

// Déjà connecté : direction la page de recherche
if (estConnecte()) {
    header('Location: index.php');
    exit;
}

$login = '';
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($login === '' || $motDePasse === '') {
        $erreur = 'Veuillez remplir les deux champs.';
    } else {
        $utilisateur = trouverUtilisateurParLogin(getPdo(), $login);

        // password_verify compare le mot de passe tapé avec le mot de passe haché en base
        if ($utilisateur !== null && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            session_regenerate_id(true); // nouvel identifiant de session : protège contre le vol de session
            $_SESSION['user_id'] = (int) $utilisateur['user_id'];
            $_SESSION['login'] = $utilisateur['login'];
            header('Location: index.php');
            exit;
        }

        // Même message dans les deux cas : on ne révèle pas si le login existe
        $erreur = 'Identifiant ou mot de passe incorrect.';
    }
}

$titre = 'Connexion';
require __DIR__ . '/includes/header.php';
?>
<section class="carte etroite">
    <h1>Connexion</h1>

    <?php if ($erreur !== null) : ?>
        <p class="alerte"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form action="connexion.php" method="post">
        <label for="login">Identifiant</label>
        <input type="text" id="login" name="login" value="<?= e($login) ?>" autocomplete="username" required>

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password" required>

        <button type="submit">Se connecter</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
