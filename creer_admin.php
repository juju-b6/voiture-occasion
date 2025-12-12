<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$db = getDB();

// Supprimer l'ancien admin
$db->exec("DELETE FROM utilisateurs WHERE email = 'admin@gmail.com'");

// Créer le nouveau admin avec le bon mot de passe
$hash = password_hash('admin', PASSWORD_DEFAULT);
$stmt = $db->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)");
$stmt->execute(['Administrateur', 'admin@gmail.com', $hash, 'admin']);

echo "<h1>✅ Compte admin créé avec succès !</h1>";
echo "<p><strong>Email :</strong> admin@gmail.com</p>";
echo "<p><strong>Mot de passe :</strong> admin</p>";
echo "<br><a href='login.php' style='background-color: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;'>Aller à la page de connexion</a>";
echo "<br><br><p style='color: red;'><strong>⚠️ IMPORTANT : Supprimez ce fichier après utilisation pour des raisons de sécurité !</strong></p>";
?>