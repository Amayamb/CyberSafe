# INSTRUCTIONS DU PROJET — CYBERSAFE
## 1. Présentation du projet
CyberSafe est une application web destinée aux entreprises pour gérer, suivre et consulter les incidents de cybersécurité.

## 2. Technologies utilisées
- HTML
- CSS
- PHP
- MySQL
- PDO
- XAMPP

## 3. Structure du projet
- `index.php` : page d'accueil.
- `liste.php` : liste des incidents.
- `detail.php` : détails d'un incident.
- `ajouter.php` : ajout et modification d'un incident.
- `supprimer.php` : suppression d'un incident.
- `connexion.php` : authentification.
- `inscription.php` : création d'un compte.
- `mon_compte.php` : informations du compte.
- `database.php` : connexion à la base de données.
- `functions.php` : fonctions communes.
- `includes/` : éléments partagés.
- `sql/` : fichiers SQL.

## 4. Règles de développement
- Utiliser PDO et les requêtes préparées.
- Valider les données côté serveur.
- Échapper les données affichées avec `e()`.
- Sécuriser les mots de passe avec `password_hash()`.
- Protéger les formulaires POST avec un jeton CSRF.
- Réserver les opérations d'administration aux administrateurs.
- Conserver une structure de code claire et organisée.

## 5. Objectif du fil rouge
Améliorer CyberSafe avec une fonctionnalité utile, documenter le code avec PHPDoc et tenir un journal des interventions réalisées avec l'assistant IA.