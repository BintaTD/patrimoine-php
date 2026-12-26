# Patrimoine — application PHP/MySQL

Projet universitaire : application web de gestion d'objets du patrimoine culturel guinéen (danse, musique, artisanat, costume), réalisée en PHP avec une base MySQL via PDO.

## Fonctionnalités

- Liste des objets enregistrés
- Ajout d'un objet via formulaire, avec image d'illustration
- Page de détail par objet
- Modification et suppression

## Points techniques

- Requêtes SQL préparées (PDO) pour l'insertion, la modification, la suppression et la lecture d'un objet
- Échappement systématique des données affichées (`htmlspecialchars` avec `ENT_QUOTES`) contre les injections de script (XSS)
- Téléversement d'image contrôlé côté serveur : type MIME vérifié (JPEG, PNG, GIF, WebP) et nom de fichier régénéré
- Validation de la date et des champs obligatoires côté serveur

## Structure

- `devoir/index.php` — contrôleur (actions : afficher, saisir, modifier, supprimer, détails)
- `devoir/donnees.php` — connexion PDO, classe `Patrimoine`, validation
- `devoir/formulairePatrimoine.html` — formulaire de saisie/modification
- `devoir/Patrimoine.sql` — schéma de la table

La configuration de connexion à la base est lue depuis un fichier externe non versionné.
