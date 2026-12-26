# JOURNAL D'UTILISATION DE L'INTELLIGENCE ARTIFICIELLE

## 1. Outils utilisés

- ChatGPT : assistance à la compréhension du code, résolution des erreurs, amélioration de la sécurité et rédaction de la documentation.
- Visual Studio Code : environnement de développement et de correction du code.

## 2. Objectifs de l'utilisation de l'IA

L'intelligence artificielle a été utilisée comme outil d'assistance pendant le développement de l'application Matbakhi.

Elle nous a aidés à :
- Comprendre l'architecture MVC du projet.
- Identifier et corriger des erreurs PHP et SQL.
- Améliorer le fonctionnement de l'authentification.
- Mettre en place la gestion des rôles utilisateur et administrateur.
- Développer et protéger le tableau de bord administrateur.
- Comprendre les requêtes SQL et les relations entre les tables.
- Préparer la documentation technique du projet.

## 3. Exemples de demandes effectuées

| Demande | Résultat obtenu |
|---|---|
| Comprendre les erreurs de connexion | Analyse du fonctionnement du modèle User et de l'AuthController. |
| Corriger les problèmes de rôle | Mise en place de la récupération du rôle et de la redirection selon le profil. |
| Ajouter un espace administrateur | Assistance à la création du tableau de bord administrateur. |
| Corriger une erreur de fonction inconnue | Identification de la méthode statique Auth::exigerAdmin(). |
| Protéger les pages administrateur | Mise en place du contrôle d'accès selon le rôle. |
| Comprendre les erreurs SQL | Identification des colonnes manquantes et des problèmes de requêtes. |

## 4. Erreurs identifiées et corrigées

### Erreur 1 : Colonne visibility inexistante

- Problème : une requête SQL utilisait la colonne visibility alors qu'elle n'existait pas encore dans la base de données.
- Correction : ajout de la colonne visibility dans la table recette.

### Erreur 2 : Problème de connexion utilisateur

- Problème : les utilisateurs n'étaient pas correctement redirigés après leur authentification.
- Correction : vérification de la récupération des informations utilisateur, du rôle et de la session.

### Erreur 3 : Appel incorrect de la fonction exigerAdmin()

- Problème : la méthode était définie dans la classe Auth mais appelée comme une fonction indépendante.
- Correction : utilisation de Auth::exigerAdmin().

### Erreur 4 : Problème de chemin require_once

- Problème : le chemin vers le fichier auth.php était incorrect.
- Correction : utilisation du chemin relatif correct avec __DIR__.

## 5. Vérification du code généré

Les propositions de l'intelligence artificielle n'ont pas été appliquées automatiquement.

Les modifications ont été examinées, adaptées à la structure du projet et testées dans l'environnement local XAMPP.

Les fonctionnalités d'authentification, de gestion des rôles et de protection du tableau de bord administrateur ont notamment été vérifiées.

## 6. Ce que nous avons appris

Grâce à cette utilisation de l'IA, nous avons amélioré notre compréhension de :

- PHP orienté objet.
- L'architecture MVC.
- PDO et les requêtes préparées.
- Les sessions PHP.
- Le hachage et la vérification des mots de passe.
- La gestion des rôles et des permissions.
- Les relations entre les tables MySQL.
- Le débogage et les tests d'une application web.

## 7. Limites de l'intelligence artificielle

L'intelligence artificielle peut proposer des solutions incorrectes ou incompatibles avec l'architecture existante.

Il est donc nécessaire de vérifier chaque proposition, de comprendre le code et de tester les modifications avant de les intégrer au projet.

**Conclusion :** l'IA a été utilisée comme un outil d'assistance à l'apprentissage et au développement. Les membres de l'équipe restent responsables du code final et de son fonctionnement.