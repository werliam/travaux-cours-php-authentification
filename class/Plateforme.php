<?php

class Plateforme
{
    private PDO $pdo;

    // conserver la connexion à la base de données
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;

    }

    // retourne la liste des cours
    public function cours(): array
    {
        return $this->pdo->query('SELECT * FROM cours')->fetchAll(PDO::FETCH_ASSOC);
    }

    // retourne les travaux ouverts, avec filtre de cours optionnel
    public function travaux(?string $cours = null): array
    {
        return $this->pdo->query('SELECT * FROM travaux WHERE ouvert = 1')->fetchAll(PDO::FETCH_ASSOC);
    }

    // retourne un travail particulier ou NULL s'il n'existe pas

    public function travail(string $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM travaux WHERE id = ?");
        $stmt->execute([$id]);
        $travail = $stmt->fetch();
        return $travail !== false ? $travail : null;
    }

    // retourne les créneaux associés à un travail
    public function creneaux(string $travailId): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM creneaux WHERE travail_id = ?");
        $stmt->execute([$travailId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>