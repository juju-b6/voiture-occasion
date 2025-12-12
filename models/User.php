<?php
require_once __DIR__ . '/../includes/db.php';

class User {
    public static function register($nom, $email, $password) {
        $db = getDB();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, 'user')");
        return $stmt->execute([$nom, $email, $hash]);
    }
    
    public static function login($email, $password) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nom'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'] ?? 'user';
            return true;
        }
        
        return false;
    }
    
    public static function emailExists($email) {
        $db = getDB();
        $stmt = $db->prepare("SELECT COUNT(*) FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }
}
?>