# AUDIT DE SÉCURITÉ — MATBAKHI

## 1. Présentation

Matbakhi est une application web de gestion et de partage de recettes développée avec PHP et MySQL selon l'architecture MVC.

Cet audit présente les principales mesures de sécurité appliquées au projet ainsi que les points à vérifier.

## 2. Authentification

### Mots de passe
- Les mots de passe sont hachés avec `password_hash()`.
- La vérification des mots de passe utilise `password_verify()`.
- Les mots de passe ne sont pas stockés en clair dans la base de données.

### Sessions
- Les sessions PHP sont utilisées pour identifier les utilisateurs connectés.
- L'identifiant de session est régénéré après une authentification réussie avec `session_regenerate_id(true)`.
- La déconnexion détruit la session utilisateur.

## 3. Gestion des autorisations

L'application distingue deux rôles :
- `user` : utilisateur standard.
- `admin` : administrateur.

La méthode `Auth::exigerConnexion()` vérifie que l'utilisateur est connecté.

La méthode `Auth::exigerAdmin()` vérifie que l'utilisateur possède le rôle administrateur.

Les pages d'administration sont protégées contre les accès non autorisés.

Un test a été réalisé avec un compte utilisateur standard : l'accès direct au contrôleur administrateur retourne une réponse HTTP 403.

## 4. Protection contre les injections SQL

Les requêtes SQL utilisent PDO et des requêtes préparées avec `prepare()` et `execute()`.

Cette approche permet de séparer les données fournies par les utilisateurs des instructions SQL.

## 5. Protection contre les attaques XSS

Les données affichées dans les pages utilisent notamment :

`htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`

Cette fonction permet d'échapper les caractères spéciaux avant leur affichage dans le HTML.

## 6. Validation des données

Les données reçues depuis les formulaires doivent être contrôlées côté serveur.

Les validations comprennent notamment :
- La vérification des champs obligatoires.
- La vérification des formats attendus.
- La validation des valeurs de visibilité (`public` ou `private`).

Les règles doivent être vérifiées pour chaque formulaire et chaque action.

## 7. Protection CSRF

Les formulaires qui modifient les données doivent être protégés contre les attaques CSRF au moyen de jetons uniques de session.

État : à vérifier dans les formulaires et les contrôleurs avant validation de cette protection.

## 8. Gestion des fichiers

Les fichiers téléversés doivent faire l'objet de contrôles :
- Vérification du type MIME réel.
- Vérification de l'extension autorisée.
- Limitation de la taille.
- Génération d'un nom de fichier sécurisé.
- Contrôle du chemin de stockage.

Les contrôles doivent être vérifiés dans le traitement des images.

## 9. Protection des données

- Les informations de connexion à la base de données ne doivent pas être publiées dans le dépôt.
- Les fichiers contenant des secrets doivent être exclus de Git.
- Les données de test ne doivent contenir aucun mot de passe personnel.

## 10. Tests de sécurité réalisés

| Test | Résultat |
|---|---|
| Connexion administrateur | Réussi |
| Connexion utilisateur standard | Réussi |
| Accès administrateur par un utilisateur standard | HTTP 403 |
| Protection contre les visiteurs non connectés | À vérifier |
| Requêtes préparées PDO | À vérifier sur toutes les requêtes |
| Échappement HTML | À vérifier sur toutes les sorties |
| Protection CSRF | À vérifier |
| Validation des fichiers uploadés | À vérifier |

## 11. Améliorations possibles

- Ajouter ou vérifier les jetons CSRF sur tous les formulaires sensibles.
- Renforcer la validation des fichiers téléversés.
- Ajouter des limitations contre les tentatives répétées de connexion.
- Vérifier la configuration sécurisée des cookies de session en production.
- Centraliser la validation des données.

## Limites et améliorations possibles

- Renforcer la validation du type MIME et de la taille des fichiers uploadés.
- Ajouter davantage de validations côté serveur.
- Ajouter des tests automatisés de sécurité.

## 12. Conclusion

L'application Matbakhi possède plusieurs mécanismes de sécurité, notamment le hachage des mots de passe, les requêtes préparées, l'échappement HTML et le contrôle des rôles.

Certaines protections doivent encore faire l'objet de tests complémentaires avant de pouvoir être considérées comme entièrement validées.

Cet audit constitue une base de vérification et doit être mis à jour après chaque correction.