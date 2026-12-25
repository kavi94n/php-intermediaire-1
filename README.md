# PHP intermédiaire (1/2) – Suivi des recherches par internaute

Un utilisateur se connecte, recherche une ville, consulte son détail et retrouve la liste des villes qu'il a déjà recherchées.

## Installation (XAMPP)

1. Démarrer **Apache** et **MySQL** dans le XAMPP Control Panel.
2. Ouvrir http://localhost/phpmyadmin, onglet **Importer**, et importer `sql/php_intermediaire_1.sql`.
   Le script crée la base `php_intermediaire_1`, les tables `users`, `villes`, `search` et des données de test.
3. Si besoin, adapter les identifiants MySQL dans `config/database.php` (par défaut : `root`, sans mot de passe).
4. Depuis le dossier du projet, lancer le serveur PHP :
   `C:\xampp\php\php.exe -S localhost:8001`
5. Ouvrir http://localhost:8001 (point d'entrée : `index.php`).

## Comptes de test

| Identifiant | Mot de passe |
|---|---|
| alice | Alice2026! |
| bruno | Bruno2026! |

## Organisation des fichiers

```
index.php            Point d'entrée : formulaire de recherche + historique
connexion.php        Formulaire et traitement de la connexion
deconnexion.php      Déconnexion
ville.php            Détail d'une ville (paramètre ville_id)
config/database.php  Connexion PDO à MySQL
includes/            Session et fonctions communes (auth.php), en-tête et pied de page
src/                 Requêtes SQL, regroupées par table
css/style.css        Styles
sql/                 Script de création de la base
```
