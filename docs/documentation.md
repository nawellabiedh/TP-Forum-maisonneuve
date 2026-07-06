# Documentation du Projet - Forum Collège Maisonneuve

---

## 1. Informations générales

**Titre du projet :** Forum de discussion Collège Maisonneuve

**Cours :** 582-21B-MA - Programmation Web dynamique

**Étudiant :** [Votre nom]
**Numéro d'étudiant :** [Votre numéro]
**Date :** [Date de remise]

**Lien GitHub :** [https://github.com/votre-username/forum-maisonneuve](https://github.com/votre-username/forum-maisonneuve)

---

## 2. Description du projet

Forum de discussion en ligne pour les étudiants du Collège Maisonneuve, développé en PHP procédural avec une base de données MySQL. 

**Fonctionnalités principales :**
- Inscription et connexion sécurisée des utilisateurs
- Création, modification et suppression d'articles
- Page d'accueil listant tous les articles avec auteur et date (accessible sans connexion)
- Protection des mots de passe par hachage bcrypt
- Session sécurisée avec empreinte numérique
- Menu de navigation responsive
- Design CSS personnalisé (bleu, vert, blanc, gris)

---

## 3. Comptes de test

| Rôle | Nom d'utilisateur | Mot de passe |
|------|------------------|--------------|
| Administrateur | Anouar | 19900101 |
| Utilisateur | admin | admin123 |

---

## 4. Modèle de données logique (MDL)

![MDL - Diagramme pied d'oie](mdl_diagram.png)

*Le diagramme ci-dessus utilise la notation pied d'oie (crow's foot notation).*

### Relations :
- **UTILISATEUR** (1) ---< (plusieurs) **FORUM** : Un utilisateur peut écrire plusieurs articles
- **FORUM** >--- (1) **UTILISATEUR** : Chaque article est écrit par un seul utilisateur

### Contraintes :
- `nom_utilisateur` est UNIQUE
- `Utilisateur_idUtilisateur` est une clé étrangère référençant `utilisateur(idUtilisateur)` avec `ON DELETE CASCADE`
- Tous les champs sont NOT NULL

---

## 5. Script SQL

```sql
CREATE DATABASE IF NOT EXISTS forum_maisonneuve
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE forum_maisonneuve;

CREATE TABLE IF NOT EXISTS utilisateur (
    idUtilisateur INT(11) NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    nom_utilisateur VARCHAR(50) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_de_naissance DATE NOT NULL,
    PRIMARY KEY (idUtilisateur),
    UNIQUE KEY unique_username (nom_utilisateur)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS forum (
    idForum INT(11) NOT NULL AUTO_INCREMENT,
    titre VARCHAR(100) NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    article TEXT NOT NULL,
    Utilisateur_idUtilisateur INT(11) NOT NULL,
    PRIMARY KEY (idForum),
    CONSTRAINT fk_forum_utilisateur
        FOREIGN KEY (Utilisateur_idUtilisateur)
        REFERENCES utilisateur (idUtilisateur)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

---

## 6. Captures d'écran des pages

### 6.1 Page d'accueil (index.php)
*[Insérer capture d'écran ici]*

### 6.2 Page de connexion (login.php)
*[Insérer capture d'écran ici]*

### 6.3 Page d'inscription (user-store.php)
*[Insérer capture d'écran ici]*

### 6.4 Création d'un article (article-create.php)
*[Insérer capture d'écran ici]*

### 6.5 Affichage d'un article (article-show.php)
*[Insérer capture d'écran ici]*

### 6.6 Modification d'un article (article-edit.php)
*[Insérer capture d'écran ici]*

### 6.7 Liste des articles (accueil connecté)
*[Insérer capture d'écran ici]*

### 6.8 Suppression d'un article
*[Insérer capture d'écran ici]*

---

## 7. Structure des fichiers

```
forum_maisonneuve/
├── index.php              # Page d'accueil
├── login.php              # Formulaire de connexion
├── auth.php               # Traitement de la connexion
├── logout.php             # Déconnexion
├── user-create.php        # Formulaire d'inscription
├── user-store.php         # Traitement de l'inscription
├── article-create.php     # Formulaire de création d'article
├── article-store.php      # Traitement de la création
├── article-show.php       # Affichage d'un article
├── article-edit.php       # Formulaire de modification
├── article-update.php     # Traitement de la modification
├── article-delete.php     # Suppression d'un article
├── header.php             # En-tête (navigation)
├── footer.php             # Pied de page
├── css/
│   └── style.css          # Feuille de styles
├── db/
│   ├── connex.php         # Connexion à la base de données
│   └── forum_maisonneuve.sql  # Script SQL
├── library/
│   └── check-session.php  # Vérification de session
└── docs/
    └── documentation.md   # Documentation du projet
```

---

## 8. Sécurité

- **Mots de passe :** Hachés avec `password_hash()` (bcrypt) avant stockage
- **Connexion :** Vérification avec `password_verify()`
- **Session :** Empreinte numérique basée sur le User-Agent pour éviter le détournement de session
- **Injection SQL :** Utilisation de `mysqli_real_escape_string()` sur toutes les entrées utilisateur
- **XSS :** `htmlspecialchars()` sur toutes les sorties

---

## 9. Installation

1. Installer PHP 8+ et MySQL
2. Exécuter `db/forum_maisonneuve.sql` dans votre serveur MySQL
3. Configurer `db/connex.php` (hôte, utilisateur, mot de passe, port)
4. Lancer le serveur PHP : `php -S localhost:3000 -t .`
5. Ouvrir http://localhost:3000 dans un navigateur

---

*Document généré le [Date]*
