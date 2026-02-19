## BLOG

## Réaliser un blog avec PHP

### Objectif du projet
L'objectif est de concevoir un système de gestion de blog (CMS) simplifié en utilisant PHP et MySQL. L'application doit permettre de gérer le cycle de vie complet des articles tout en sécurisant l'accès par un système d'authentification des utilisateurs.

### Fonctionnalités attendues
1. Authentification et Sécurité
Inscription : Un formulaire permettant de créer un compte utilisateur.
Connexion/Déconnexion : Un système de session pour identifier l'utilisateur et restreindre l'accès aux outils d'administration.
Sécurité : Les mots de passe doivent être hachés en base de données et les requêtes doivent être protégées contre les injections SQL.

2. Gestion des Articles (CRUD)
Affichage : La page d'accueil doit lister l'ensemble des articles stockés en base de données.
Création : Un formulaire réservé aux utilisateurs connectés pour ajouter un article (titre et contenu).
Modification : Une interface permettant de mettre à jour le contenu d'un article existant.
Suppression : Une option pour supprimer définitivement un article.

Spécifications techniques
Utilisez l'extension PDO pour la communication avec MySQL.
Gérez les erreurs de connexion à la base de données via un bloc de capture d'exception.
Utilisez les sessions PHP (session_start()) pour maintenir l'état de connexion entre les pages.
Mettez en œuvre des requêtes préparées pour toutes les interactions incluant des variables utilisateurs.

## Authors
ANDRIANIRINA Giovanie 