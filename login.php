<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'models/User.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$pageTitle = 'Connexion';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Tous les champs sont requis.';
    } elseif (User::login($email, $password)) {
        redirect('index.php');
    } else {
        $error = 'Email ou mot de passe incorrect.';
    }
}

include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-box">
        <h2>Connexion</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?= sanitize($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required value="<?= sanitize($_POST['email'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
        </form>
        
        <p class="auth-link">
            Pas encore de compte ? <a href="register.php">Inscrivez-vous</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>