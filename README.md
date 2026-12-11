[English](README.en.md)

# Système Dex - Authentification et Gestion des Disponibilités

Application web de gestion des travaux et disponibilités par cours, avec inscription, connexion et pages protégées.

## Contexte

- **Cours** : Initiation au développement côté serveur
- **Session** : Été 2026
- **Établissement** : Collège Ahuntsic (AEC Programmation web)

**Travail d'équipe** : 50 % (William Duplessis)

**Base fournie par le prof** : 50 %

## Fonctionnalités

- Inscription des utilisateurs avec mot de passe sécurisé (`password_hash`)
- Connexion et session utilisateur
- Pages protégées (accès nécessite être connecté)
- Consultation des travaux et disponibilités par cours
- Séparation claire entre modèles et classes métier

## Technologies

- **Langage** : PHP
- **Base de données** : MySQL via PDO
- **Sécurité** : Sessions PHP, `password_hash`/`password_verify`

## Lancer le projet

```bash
# Avec un serveur PHP + MySQL (ex. XAMPP)
# 1. Créer la base de données avec le script d'initialisation
php BD/init.php

# 2. Configurer la connexion dans BD/bd.php
# 3. Ouvrir dans le navigateur
open index.php
```

## Structure

```
├── BD/                    # Base de données
│   ├── init.php          # Script d'initialisation (création tables + compte test)
│   └── bd.php            # Configuration de connexion PDO
├── class/                 # Classes métier
│   ├── Auth.php
│   ├── Coordination.php
│   ├── Dispo.php
│   ├── Plateforme.php
│   └── SessionUtilisateur.php
├── includes/
│   └── protection.php     # Middleware de protection de page
├── modeles/               # Modèles (logique métier)
│   ├── Auth.php
│   ├── Coordination.php
│   ├── Plateforme.php
│   └── SessionUtilisateur.php
├── index.php              # Page d'accueil
├── travail.php            # Page des travaux
├── formatage/             # Classes de formatage
└── README.md
```

## Licence

MIT - Voir [LICENSE](LICENSE)

## Auteur

William Duplessis