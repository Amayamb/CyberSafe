# CyberSafe
## 1. Présentation du projet

CyberSafe est une application web développée en PHP et MySQL permettant aux entreprises de gérer et de suivre leurs incidents de cybersécurité.

Elle permet de centraliser les incidents, de consulter leur gravité et leur statut, et de faciliter leur suivi grâce à une interface simple.

## 2. Fonctionnalités principales

- Consultation de la liste des incidents.
- Recherche et pagination des incidents.
- Consultation des détails d'un incident.
- Ajout, modification et suppression des incidents.
- Inscription et connexion des utilisateurs.
- Déconnexion sécurisée.
- Gestion des comptes utilisateurs.
- Protection des pages d'administration.
- Tableau de bord avec statistiques des incidents.
- Graphique circulaire de répartition des incidents par gravité.

## 3. Technologies utilisées

- **HTML5** : structure des pages.
- **CSS3** : mise en forme et design.
- **PHP** : traitement des données et logique de l'application.
- **MySQL / MariaDB** : gestion de la base de données.
- **PDO** : connexion à la base de données et requêtes préparées.
- **JavaScript et Chart.js** : affichage du graphique.
- **XAMPP** : environnement de développement local.
- **Git et GitHub** : gestion et partage du projet.

## 4. Installation du projet

### Prérequis

- Installer XAMPP.
- Disposer de PHP et MySQL.
- Utiliser un navigateur web.

### Étape 1 : placer le projet

Copier le dossier `ProjetCyberSafe` dans :

```text
C:\xampp\htdocs\devWeb\
```

### Étape 2 : démarrer XAMPP

Démarrer les services suivants :
- Apache
- MySQL

### Étape 3 : créer la base de données

1. Ouvrir phpMyAdmin.
2. Créer une base de données nommée `cybersafe_db`.
3. Ouvrir la base de données.
4. Importer le fichier `sql/base.sql`.

### Étape 4 : configurer la connexion

Vérifier les paramètres de connexion dans `database.php` :

- Hôte : `localhost`
- Base de données : `cybersafe_db`
- Utilisateur : `root` (configuration XAMPP locale habituelle)
- Mot de passe : selon la configuration MySQL locale.

### Étape 5 : lancer l'application

Ouvrir le navigateur et accéder à :

```text
http://localhost/devWeb/ProjetCyberSafe/
```

## 5. Organisation du projet

```text
ProjetCyberSafe/
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── sql/
│   ├── base.sql
│   └── requetes.sql
│
├── index.php
├── liste.php
├── detail.php
├── ajouter.php
├── supprimer.php
├── inscription.php
├── connexion.php
├── deconnexion.php
├── mon_compte.php
├── dashboard.php
├── database.php
├── functions.php
├── index.css
│
├── README.md
├── JOURNAL-IA.md
├── AUDIT.md
└── .gitignore
```

## 6. Sécurité

Plusieurs mesures de sécurité ont été intégrées :

- Requêtes préparées avec PDO contre les injections SQL.
- Échappement des données affichées contre les attaques XSS.
- Hachage des mots de passe avec `password_hash()`.
- Vérification des mots de passe avec `password_verify()`.
- Protection CSRF des formulaires.
- Contrôle des accès administrateur.
- Validation des données côté serveur.
- Suppression des incidents uniquement par POST avec confirmation.

## 7. Comptes de test

Un compte administrateur est prévu pour tester les fonctionnalités de gestion.

Les identifiants de démonstration seront communiqués séparément lors de la remise du projet.

## 8. Utilisation de l'intelligence artificielle

L'intelligence artificielle a été utilisée comme outil d'accompagnement pour comprendre certains concepts PHP, SQL et de sécurité, corriger des erreurs, structurer le projet et améliorer certaines fonctionnalités.

Les modifications proposées ont été intégrées et vérifiées au cours du développement.

Le détail de cette utilisation est présenté dans le fichier `JOURNAL-IA.md`.

## 9. Auteur et contexte

Projet réalisé dans le cadre du module de développement web.

CyberSafe  
Année 2026