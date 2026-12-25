<?php
require __DIR__ . '/includes/auth.php';

// On vide la session, on la détruit, puis retour à la connexion
$_SESSION = [];
session_destroy();

header('Location: connexion.php');
exit;
