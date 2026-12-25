
# Matbakhi - Recipe Manager

Matbakhi est une application web de gestion et de partage de recettes culinaires destinée aux passionnés de cuisine souhaitant découvrir, créer et organiser leurs recettes.

**Groupe :** Recipe_Manager

**Dépôt GitHub :** https://github.com/wissalaitihya/recipe_manager.git

## Équipe

- Wissal Ait ihya — Développement backend, configuration de la base de données, authentification, CRUD des recettes, gestion des images et espace administrateur.
- Riyad Lahlimi — Routage, interface utilisateur, structure commune des pages, gestion des favoris, page d'accueil et documentation du projet.

## Fonctionnalités

- **Visiteur :** consulter les recettes publiques, rechercher des recettes, consulter leurs détails, créer un compte et se connecter.

- **Membre connecté :** accéder à son espace personnel, ajouter, modifier et supprimer ses propres recettes, choisir leur visibilité publique ou privée, gérer ses favoris et se déconnecter.

- **Administrateur (en cours de finalisation) :** accéder à un espace d'administration protégé, consulter les statistiques, gérer les utilisateurs, les recettes publiques et les catégories.

## Installation (XAMPP)

1. Télécharger ou cloner le dépôt GitHub.
2. Copier le dossier `Recipe_M` dans `C:/xampp/htdocs/`.
3. Démarrer Apache et MySQL depuis XAMPP.
4. Dans phpMyAdmin, créer la base `matbakhi_db` (interclassement `utf8mb4_unicode_ci`), puis importer `sql/base.sql` (export final à ajouter).
5. Vérifier les paramètres de connexion dans `config/db.php`.
6. Ouvrir http://localhost/Recipe_M/

## Comptes de test

| Rôle | Email | Mot de passe |
|user |test@matbakhi.com|123456789|
|admin |admin@matbakhi.com|admin123|
| Administrateur | 
| Membre |

## Structure de la base de données

- `users` : contient les informations des utilisateurs, leurs mots de passe hachés et leurs rôles. Un utilisateur peut créer plusieurs recettes (relation 1-N avec `recette`).

- `recette` : contient les titres, les ingrédients, les instructions, les temps de préparation, les portions, les images et la visibilité des recettes. Chaque recette appartient à un utilisateur et à une catégorie.

- `categories` : contient les différentes catégories de recettes. Une catégorie peut contenir plusieurs recettes (relation 1-N avec `recette`).

- `favorites` : table associative permettant aux utilisateurs d'enregistrer leurs recettes favorites (relation N-N entre `users` et `recette`).

## Sécurité

Mesures mises en place :

- Utilisation de PDO et de requêtes préparées pour l'authentification.
- Hachage des mots de passe avec `password_hash()`.
- Vérification des mots de passe avec `password_verify()`.
- Gestion de l'authentification par sessions PHP.
- Attribution du rôle utilisateur par défaut lors de l'inscription.

Mesures en cours de finalisation ou de vérification :

- Échappement des données affichées contre les attaques XSS.
- Protection des formulaires par des jetons CSRF.
- Validation des données côté serveur.
- Contrôle des droits d'accès et des rôles.
- Vérification des droits de modification et de suppression des recettes.

Voir `AUDIT.md` après finalisation de l'audit.

## Usage de l'IA

- **Outils utilisés :** ChatGPT.

- **Pour quoi faire :** comprendre le fonctionnement de PHP et MySQL, améliorer l'architecture MVC, identifier les erreurs, améliorer la sécurité et rédiger la documentation.

- **Exemples d'erreurs repérées et corrections proposées :** problème de mise à jour de la visibilité des recettes, incohérence des variables de session et erreur de syntaxe dans la classe User.

- **Ce que nous avons appris :** utiliser les requêtes préparées, gérer les sessions PHP, comprendre le hachage des mots de passe, gérer les rôles, organiser une application selon l'architecture MVC et diagnostiquer les erreurs PHP.

Les détails seront présentés dans `JOURNAL-IA.md`.

## Limites et améliorations possibles

- Finaliser les fonctionnalités de l'espace administrateur.
- Ajouter ou améliorer la pagination des recettes.
- Renforcer la sécurité des formulaires.
- Améliorer l'interface sur les appareils mobiles.
- Ajouter un système de commentaires et de notation des recettes.
- Ajouter des filtres de recherche avancés.
- Permettre le partage des recettes sur les réseaux sociaux.
