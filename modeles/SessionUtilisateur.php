<?php
class SessionUtilisateur{
    
    public static function estConnecte(): bool {
        return isset($_SESSION['utilisateur_id']);
    }

    public static function role(): ?string {
        return $_SESSION['role'] ?? null;
    }

    public static function aLeRole(string $role): bool {
        return self::role() === $role;
    }
    
}   
?>

<!-- 
    public static function connecter(array $utilisateur): void {
        $_SESSION['utilisateur_id'] = $utilisateur['id'];
        $_SESSION['role'] = $utilisateur['role'];
    }

    public static function deconnecter(): void {
        unset($_SESSION['utilisateur_id']);
        unset($_SESSION['role']);
    }

    public static function getUtilisateur(): ?array {
        return $_SESSION['utilisateur'] ?? null;
    } -->
