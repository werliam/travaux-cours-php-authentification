<?php
class Auth
{
    public function __construct(private PDO $pdo)
    {
        // Initialisation de l'authentification
    }

    public function inscrire(string $nom, string $courriel, string $motDePasse): bool
    {
        $empreinte = password_hash($motDePasse, PASSWORD_DEFAULT);
        try {
            $stmt = $this->pdo->prepare("INSERT INTO utilisateurs (nom, courriel, empreinte) VALUES (:nom, :courriel, :empreinte)");
            $stmt->execute([
                'nom' => $nom,
                'courriel' => $courriel,
                'empreinte' => $empreinte
            ]);
            return true;
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) {
                // Courriel déjà utilisé
                return false;
            } else {
                throw $e;
            }

        }
    }

    public function connecter(string $courriel, string $motDePasse): bool
    {
        $requete = $this->pdo->prepare("SELECT * FROM utilisateurs WHERE courriel = :courriel");
        $requete->execute(['courriel' => $courriel]);
        $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur && password_verify($motDePasse, $utilisateur['empreinte'])) {
            session_regenerate_id(true); // Regénérer ls'ID de session pour éviter le fixation d'ID
            $_SESSION['utilisateur_id'] = $utilisateur['id'];
            $_SESSION['role'] = $utilisateur['role'];
            $_SESSION['nom'] = $utilisateur['nom'];
            return true;
        }

        return false;
    }

  
    public function deconnecter(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->reinitialiserTemoin();

    }

  private function reinitialiserTemoin(): void
    {

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);

        }

    }




}
?>