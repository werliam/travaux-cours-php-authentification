<?php
class Dispo
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function recupDispoUnTravail(string $travailId): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM disponibilites WHERE travail_id = ?");
        $stmt->execute([$travailId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function remplaceDispoUnEtudiantPourTravail(string $travailId, string $etudiant , array $creneauxId): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM disponibilites WHERE travail_id = ? AND etudiant = ?');
        $stmt->execute([$travailId, $etudiant]);

        foreach($creneauxId as $creneauId){
            $stmt = $this->pdo->prepare('INSERT INTO disponibilites (travail_id,creneau_id,etudiant) VALUES (?,?,?)');
            $stmt->execute([$travailId,$creneauId,$etudiant]);
        }
    }


}


?>