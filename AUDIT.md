# AUDIT DE SÉCURITÉ — CYBERSAFE
## 1. Présentation
CyberSafe est une application web de gestion et de suivi des incidents de cybersécurité des entreprises.
Cet audit présente les principales vulnérabilités identifiées et les mesures de sécurité mises en place.

## 2. Vulnérabilités et corrections
### 2.1 Injection SQL
- Risque : modification ou consultation non autorisée des données.
- Correction : utilisation de requêtes préparées avec PDO.
### 2.2 Cross-Site Scripting (XSS)
- Risque : injection de scripts malveillants dans les pages.
- Correction : utilisation de la fonction `e()` basée sur `htmlspecialchars()`.
### 2.3 Mots de passe non sécurisés
- Risque : exposition des mots de passe des utilisateurs.
- Correction : utilisation de `password_hash()` et `password_verify()`.
### 2.4 Accès non autorisé
- Risque : un utilisateur normal pourrait accéder aux fonctions d'administration.
- Correction : création de la fonction `exigerAdmin()`.
### 2.5 Attaque CSRF
- Risque : déclenchement d'actions sans autorisation de l'utilisateur.
- Correction : génération et vérification d'un jeton CSRF sur les formulaires POST.
### 2.6 Session fixation
- Risque : réutilisation d'un identifiant de session.
- Correction : utilisation de `session_regenerate_id(true)` après connexion.
### 2.7 Validation des données
- Risque : enregistrement de données incorrectes ou malveillantes.
- Correction : validation côté serveur avant l'insertion ou la modification.
### 2.8 Suppression non sécurisée
- Risque : suppression d'un incident par une simple requête GET.
- Correction : suppression uniquement par POST avec confirmation et vérification CSRF.

## 3. Mesures complémentaires
- Utilisation de cookies de session HttpOnly.
- Utilisation de SameSite=Lax.
- Utilisation de requêtes préparées.
- Échappement des données affichées.
- Protection des pages réservées aux administrateurs.

## 4. Conclusion
Plusieurs mesures de sécurité ont été intégrées à CyberSafe afin de réduire les risques d'attaques courantes.
L'application applique notamment des contrôles d'accès, une validation des données, une protection CSRF et une gestion sécurisée des mots de passe.