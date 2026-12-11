[Français](README.md)

# Dex System - Authentication and Availability Management

Web application for managing assignments and availability by course, with user registration, login, and protected pages.

## Context

- **Course** : Web Server-Side Development Introduction
- **Session** : Summer 2026
- **Institution** : Collège Ahuntsic (AEC Web Programming)

**Team Work** : 50 % (William Duplessis)

**Professor's Provided Base** : 50 %

## Features

- User registration with secure password hashing (`password_hash`)
- Login and user session management
- Protected pages (requires login)
- View assignments and availability by course
- Clear separation between models and business classes

## Technologies

- **Language** : PHP
- **Database** : MySQL via PDO
- **Security** : PHP sessions, `password_hash`/`password_verify`

## Running the Project

```bash
# With PHP + MySQL server (e.g., XAMPP)
# 1. Create the database using the initialization script
php BD/init.php

# 2. Configure the connection in BD/bd.php
# 3. Open in browser
open index.php
```

## Structure

```
├── BD/                    # Database
│   ├── init.php          # Initialization script (creates tables + test account)
│   └── bd.php            # PDO connection configuration
├── class/                 # Business classes
│   ├── Auth.php
│   ├── Coordination.php
│   ├── Dispo.php
│   ├── Plateforme.php
│   └── SessionUtilisateur.php
├── includes/
│   └── protection.php     # Page protection middleware
├── modeles/               # Models (business logic)
│   ├── Auth.php
│   ├── Coordination.php
│   ├── Plateforme.php
│   └── SessionUtilisateur.php
├── index.php              # Home page
├── travail.php            # Assignments page
├── formatage/             # Formatting classes
└── README.md
```

## License

MIT - See [LICENSE](LICENSE)

## Author

William Duplessis