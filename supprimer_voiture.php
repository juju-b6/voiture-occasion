<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'models/Voiture.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$id = $_GET['id'] ?? 0;
$voiture = Voiture::getById($id);

if (!$voiture) {
    redirect('index.php');
}

if ($voiture['image'] && file_exists(UPLOAD_DIR . $voiture['image'])) {
    unlink(UPLOAD_DIR . $voiture['image']);
}

Voiture::delete($id);
redirect('index.php');
?>