<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'models/Voiture.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$pageTitle = 'Mes Favoris';
$voitures = Voiture::getFavoris(getUserId());

include 'includes/header.php';
?>

<h1>Mes Favoris</h1>

<div class="voitures-grid">
    <?php if (empty($voitures)): ?>
        <p class="no-results">Vous n'avez pas encore de favoris.</p>
    <?php else: ?>
        <?php foreach ($voitures as $voiture): ?>
            <div class="voiture-card">
                <div class="voiture-image">
                    <?php if ($voiture['image']): ?>
                        <img src="<?= UPLOAD_URL . sanitize($voiture['image']) ?>" alt="<?= sanitize($voiture['marque'] . ' ' . $voiture['modele']) ?>">
                    <?php else: ?>
                        <div class="no-image">📷 Pas d'image</div>
                    <?php endif; ?>
                    
                    <button class="btn-favoris active" onclick="toggleFavori(<?= $voiture['id'] ?>, this)">❤️</button>
                </div>
                
                <div class="voiture-info">
                    <h3><?= sanitize($voiture['marque'] . ' ' . $voiture['modele']) ?></h3>
                    <div class="voiture-details">
                        <span class="detail-item">⛽ <?= sanitize($voiture['carburant']) ?></span>
                        <span class="detail-item">⚙️ <?= sanitize($voiture['transmission']) ?></span>
                    </div>
                    <div class="voiture-stats">
                        <span class="kilometrage">📍 <?= formatKm($voiture['kilometrage']) ?></span>
                        <span class="prix"><?= formatPrice($voiture['prix']) ?></span>
                    </div>
<div class="voiture-actions">
    <a href="details.php?id=<?= $voiture['id'] ?>" class="btn btn-details">Voir détails</a>
    <?php if (isAdmin()): ?>
        <a href="modifier_voiture.php?id=<?= $voiture['id'] ?>" class="btn btn-edit">✏️ Modifier</a>
    <?php endif; ?>
</div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
function toggleFavori(voitureId, btn) {
    fetch('toggle_favoris.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + voitureId
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && !data.favoris) {
            btn.closest('.voiture-card').remove();
            if (document.querySelectorAll('.voiture-card').length === 0) {
                location.reload();
            }
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>