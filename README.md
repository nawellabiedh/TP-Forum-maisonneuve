# Forum Collège Maisonneuve

Projet de forum de discussion pour les étudiants du Collège Maisonneuve,
développé en PHP procédural dans le cadre du cours Programmation Web Dynamique (582-21B-MA).

## Auteur

- **Nom :** [Votre nom]
- **Numéro d'étudiant :** [Votre numéro]
- **Cours :** 582-21B-MA - Programmation Web Dynamique

## Fonctionnalités

- Inscription et connexion des utilisateurs
- Création, modification et suppression d'articles (réservé à l'auteur)
- Page d'accueil listant tous les articles avec auteur et date
- Protection des mots de passe (hash bcrypt)
- Navigation intuitive

## Technologies utilisées

- PHP 8.5 (procédural)
- MySQL / MariaDB
- CSS3

## Installation

1. Importer `db/forum_maisonneuve.sql` dans votre serveur MySQL
2. Configurer la connexion dans `db/connex.php`
3. Lancer le serveur PHP : `php -S localhost:3000 -t .`

## Compte de test

- **Nom d'utilisateur :** admin
- **Mot de passe :** admin123
