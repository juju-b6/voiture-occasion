<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'models/Voiture.php';

$id = $_GET['id'] ?? 0;
$voiture = Voiture::getById($id);

if (!$voiture) {
    redirect('index.php');
}

$pageTitle = $voiture['marque'] . ' ' . $voiture['modele'];
$isFav = isLoggedIn() ? Voiture::isFavori(getUserId(), $id) : false;

include 'includes/header.php';
?>

<div class="details-container">
    <div class="details-left">
        <div class="details-image">
            <?php if ($voiture['image']): ?>
                <img src="<?= UPLOAD_URL . sanitize($voiture['image']) ?>" alt="<?= sanitize($voiture['marque'] . ' ' . $voiture['modele']) ?>">
            <?php else: ?>
                <div class="no-image-large">📷 Pas d'image disponible</div>
            <?php endif; ?>
        </div>
        
        <div class="specs-compact">
            <?php if (!empty($voiture['consommation'])): ?>
            <div class="spec-compact-item">
                <span class="spec-icon">⛽</span>
                <div class="spec-compact-content">
                    <span class="spec-compact-label">Consommation</span>
                    <span class="spec-compact-value"><?= sanitize($voiture['consommation']) ?></span>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($voiture['co2'])): ?>
            <div class="spec-compact-item">
                <span class="spec-icon">🌱</span>
                <div class="spec-compact-content">
                    <span class="spec-compact-label">Émissions CO2</span>
                    <span class="spec-compact-value"><?= sanitize($voiture['co2']) ?></span>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($voiture['coffre'])): ?>
            <div class="spec-compact-item">
                <span class="spec-icon">🧳</span>
                <div class="spec-compact-content">
                    <span class="spec-compact-label">Coffre</span>
                    <span class="spec-compact-value"><?= sanitize($voiture['coffre']) ?></span>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($voiture['dimensions'])): ?>
            <div class="spec-compact-item">
                <span class="spec-icon">📏</span>
                <div class="spec-compact-content">
                    <span class="spec-compact-label">Dimensions</span>
                    <span class="spec-compact-value"><?= sanitize($voiture['dimensions']) ?></span>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="details-info">
        <div class="details-header">
            <h1>
                <?= sanitize($voiture['marque'] . ' ' . $voiture['modele']) ?>
                <?php if (!empty($voiture['annee'])): ?>
                    <span class="annee-badge-large"><?= $voiture['annee'] ?></span>
                <?php endif; ?>
            </h1>
            <?php if (isLoggedIn()): ?>
                <button class="btn-favoris-large <?= $isFav ? 'active' : '' ?>" 
                        onclick="toggleFavori(<?= $voiture['id'] ?>, this)">
                    <?= $isFav ? '❤️ Retirer des favoris' : '🤍 Ajouter aux favoris' ?>
                </button>
            <?php endif; ?>
        </div>
        
        <div class="price-box">
            <span class="price-label">Prix</span>
            <span class="price-value"><?= formatPrice($voiture['prix']) ?></span>
        </div>
        
        <div class="specs-grid">
            <div class="spec-item">
                <span class="spec-label">⛽ Carburant</span>
                <span class="spec-value"><?= sanitize($voiture['carburant']) ?></span>
            </div>
            
            <div class="spec-item">
                <span class="spec-label">⚙️ Transmission</span>
                <span class="spec-value"><?= sanitize($voiture['transmission']) ?></span>
            </div>
            
            <div class="spec-item">
                <span class="spec-label">📍 Kilométrage</span>
                <span class="spec-value"><?= formatKm($voiture['kilometrage']) ?></span>
            </div>
            
            <div class="spec-item">
                <span class="spec-label">🏷️ Marque</span>
                <span class="spec-value"><?= sanitize($voiture['marque']) ?></span>
            </div>
        </div>
        
        <?php if (!empty($voiture['description'])): ?>
            <div class="description-box">
                <h3>Description</h3>
                <p><?= nl2br(sanitize($voiture['description'])) ?></p>
            </div>
        <?php endif; ?>
        
        <div class="action-buttons">
            <a href="index.php" class="btn btn-secondary">Retour aux annonces</a>
            <?php if (isAdmin()): ?>
                <a href="modifier_voiture.php?id=<?= $voiture['id'] ?>" class="btn btn-primary">✏️ Modifier</a>
                <a href="supprimer_voiture.php?id=<?= $voiture['id'] ?>" 
                   class="btn btn-danger" 
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette annonce ?')">🗑️ Supprimer</a>
            <?php endif; ?>
        </div>
    </div>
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
        if (data.success) {
            btn.classList.toggle('active');
            btn.textContent = data.favoris ? '❤️ Retirer des favoris' : '🤍 Ajouter aux favoris';
        } else {
            alert(data.message || 'Erreur');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur de connexion');
    });
}
</script>

<?php include 'includes/footer.php'; ?>