<?php
require "bd.php";
$pdo = bd();

//reset 
// $pdo->exec('DROP TABLE IF EXISTS disponibilites');
// $pdo->exec('DROP TABLE IF EXISTS creneaux');
// $pdo->exec('DROP TABLE IF EXISTS travaux');
// $pdo->exec('DROP TABLE IF EXISTS cours');


//cree tables
$pdo->exec('CREATE TABLE IF NOT EXISTS cours (
    id VARCHAR(30) PRIMARY KEY,
    titre VARCHAR(100) NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS travaux  (
    id VARCHAR(30) PRIMARY KEY,
    cours_id VARCHAR(30) NOT NULL,
    titre VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    type VARCHAR(20) NOT NULL,
    disponible DATE NOT NULL,
    remise DATETIME NOT NULL,
    ouvert BOOLEAN NOT NULL,
    FOREIGN KEY (cours_id) REFERENCES cours(id)
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS creneaux  (
    id VARCHAR(30) PRIMARY KEY,
    travail_id VARCHAR(30) NOT NULL,
    debut DATETIME NOT NULL,
    fin DATETIME NOT NULL,
    FOREIGN KEY (travail_id) REFERENCES travaux(id)
)');

$pdo->exec("CREATE TABLE IF NOT EXISTS utilisateurs (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nom       VARCHAR(100) NOT NULL,
    courriel  VARCHAR(150) NOT NULL UNIQUE,
    empreinte VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'etudiant',
    cree_le   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$pdo->exec('CREATE TABLE IF NOT EXISTS disponibilites (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    travail        VARCHAR(50) NOT NULL,
    utilisateur_id INT NOT NULL,
    creneau        VARCHAR(50) NOT NULL,
    UNIQUE (travail, utilisateur_id, creneau),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);');


//mettre donners
try {
    $pdo->exec("INSERT INTO cours (id, titre) VALUES
        ('serveur', 'Développement côté serveur'),
        ('bdd', 'Bases de données'),
        ('integration', 'Projet d''intégration')
    ");
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? null) === 1062) {
        // déjà inséré
    } else {
        throw $e;
    }
}

try {
    $pdo->exec("INSERT INTO travaux (id, cours_id, titre, description, type, disponible, remise, ouvert) VALUES
        ('srv-tp1', 'serveur', 'TP1 — Catalogue de produits', 'Construire une première application PHP permettant d''afficher et de filtrer un catalogue.', 'individuel', '2026-09-01', '2026-09-20 23:59:00', false),
        ('srv-tp2', 'serveur', 'TP2 — API de réservation', 'Développer une application côté serveur qui enregistre des réservations et expose les données nécessaires à l''interface.', 'equipe', '2026-09-21', '2026-10-18 23:59:00', true),
        ('bdd-lab2', 'bdd', 'Laboratoire 2 — Requêtes SQL', 'Écrire et tester des requêtes SQL sur une base de données relationnelle fournie.', 'individuel', '2026-09-28', '2026-10-12 23:59:00', true),
        ('bdd-tp1', 'bdd', 'TP1 — Modélisation d''une bibliothèque', 'Concevoir un modèle relationnel et produire le script SQL permettant de créer la base de données.', 'equipe', '2026-10-05', '2026-10-25 23:59:00', true),
        ('int-sprint1', 'integration', 'Sprint 1 — Prototype fonctionnel', 'Produire une première version fonctionnelle du projet et préparer une démonstration à l''équipe enseignante.', 'equipe', '2026-09-15', '2026-10-09 23:59:00', true)
    ");
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? null) === 1062) {
        // déjà inséré
    } else {
        throw $e;
    }
}

try {
    $pdo->exec("INSERT INTO creneaux (id, travail_id, debut, fin) VALUES
        ('srv-tp1-01', 'srv-tp1', '2026-09-15 18:00:00', '2026-09-15 19:30:00'),
        ('srv-tp1-02', 'srv-tp1', '2026-09-16 12:00:00', '2026-09-16 13:30:00'),
        ('srv-tp1-03', 'srv-tp1', '2026-09-17 17:00:00', '2026-09-17 18:30:00'),
        ('srv-tp2-01', 'srv-tp2', '2026-10-05 18:00:00', '2026-10-05 19:30:00'),
        ('srv-tp2-02', 'srv-tp2', '2026-10-06 12:00:00', '2026-10-06 13:30:00'),
        ('srv-tp2-03', 'srv-tp2', '2026-10-07 17:00:00', '2026-10-07 18:30:00'),
        ('bdd-lab2-01', 'bdd-lab2', '2026-10-01 16:00:00', '2026-10-01 17:30:00'),
        ('bdd-lab2-02', 'bdd-lab2', '2026-10-02 12:00:00', '2026-10-02 13:30:00'),
        ('bdd-lab2-03', 'bdd-lab2', '2026-10-04 10:00:00', '2026-10-04 11:30:00'),
        ('bdd-tp1-01', 'bdd-tp1', '2026-10-13 18:00:00', '2026-10-13 19:30:00'),
        ('bdd-tp1-02', 'bdd-tp1', '2026-10-14 12:00:00', '2026-10-14 13:30:00'),
        ('bdd-tp1-03', 'bdd-tp1', '2026-10-15 17:00:00', '2026-10-15 18:30:00'),
        ('int-s1-01', 'int-sprint1', '2026-09-29 18:00:00', '2026-09-29 20:00:00'),
        ('int-s1-02', 'int-sprint1', '2026-09-30 17:00:00', '2026-09-30 19:00:00'),
        ('int-s1-03', 'int-sprint1', '2026-10-01 18:00:00', '2026-10-01 20:00:00')
    ");
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? null) === 1062) {
        // déjà inséré
    } else {
        throw $e;
    }
}

$profilProf = $pdo->prepare('INSERT INTO utilisateurs (nom, courriel, empreinte, role) VALUES 
    (:nom, :courriel, :empreinte, :role)
');

try {
    $profilProf->execute([
        'nom'       => 'Prof Dex',
        'courriel'  => 'prof@dex.local',
        'empreinte' => password_hash('dex2026', PASSWORD_DEFAULT),
        'role'      => 'enseignant',
    ]);
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? null) === 1062) {
        // le prof existe déjà
    } else {
        throw $e;
    }
}
