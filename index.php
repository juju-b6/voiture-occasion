<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'models/Voiture.php';

$pageTitle = 'Accueil - Voitures d\'occasion';

$filters = [
    'marque' => $_GET['marque'] ?? '',
    'carburant' => $_GET['carburant'] ?? '',
    'transmission' => $_GET['transmission'] ?? '',
    'annee' => $_GET['annee'] ?? '',
    'prix_min' => $_GET['prix_min'] ?? '',
    'prix_max' => $_GET['prix_max'] ?? '',
    'km_max' => $_GET['km_max'] ?? '',
    'sort_by' => $_GET['sort_by'] ?? '',
    'sort_order' => $_GET['sort_order'] ?? 'ASC'
];

$voitures = Voiture::getAll($filters, isLoggedIn() ? getUserId() : null);
$marques = Voiture::getMarques();
$annees = Voiture::getAnnees();

include 'includes/header.php';
?>

<?php if (!empty($filters['sort_by'])): ?>
    <div class="active-sort-indicator">
        <span class="sort-badge">
            📊 Trié par : 
            <strong>
                <?php if ($filters['sort_by'] === 'prix'): ?>
                    Prix <?= $filters['sort_order'] === 'ASC' ? '↑' : '↓' ?>
                <?php elseif ($filters['sort_by'] === 'kilometrage'): ?>
                    Kilométrage <?= $filters['sort_order'] === 'ASC' ? '↑' : '↓' ?>
                <?php endif; ?>
            </strong>
        </span>
    </div>
<?php endif; ?>

<div class="filters-section">
    <h2>Filtrer les annonces</h2>
    <form method="GET" action="index.php" class="filters-form">
        <div class="filter-group">
            <label>Marque</label>
            <select name="marque">
                <option value="">Toutes</option>
                <?php foreach ($marques as $marque): ?>
                    <option value="<?= sanitize($marque) ?>" <?= $filters['marque'] === $marque ? 'selected' : '' ?>>
                        <?= sanitize($marque) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="filter-group">
            <label>Année</label>
            <select name="annee">
                <option value="">Toutes</option>
                <?php foreach ($annees as $annee): ?>
                    <option value="<?= $annee ?>" <?= $filters['annee'] == $annee ? 'selected' : '' ?>>
                        <?= $annee ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="filter-group">
            <label>Carburant</label>
            <select name="carburant">
                <option value="">Tous</option>
                <option value="SP 95" <?= $filters['carburant'] === 'SP 95' ? 'selected' : '' ?>>SP 95</option>
                <option value="SP 98" <?= $filters['carburant'] === 'SP 98' ? 'selected' : '' ?>>SP 98</option>
                <option value="Diesel" <?= $filters['carburant'] === 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                <option value="Electrique" <?= $filters['carburant'] === 'Electrique' ? 'selected' : '' ?>>Electrique</option>
                <option value="Hybride" <?= $filters['carburant'] === 'Hybride' ? 'selected' : '' ?>>Hybride</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label>Transmission</label>
            <select name="transmission">
                <option value="">Toutes</option>
                <option value="Manuelle" <?= $filters['transmission'] === 'Manuelle' ? 'selected' : '' ?>>Manuelle</option>
                <option value="Automatique" <?= $filters['transmission'] === 'Automatique' ? 'selected' : '' ?>>Automatique</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label>Prix min (€)</label>
            <input type="number" name="prix_min" value="<?= sanitize($filters['prix_min']) ?>" min="0" step="100">
        </div>
        
        <div class="filter-group">
            <label>Prix max (€)</label>
            <input type="number" name="prix_max" value="<?= sanitize($filters['prix_max']) ?>" min="0" step="100">
        </div>
        
        <div class="filter-group">
            <label>Km max</label>
            <input type="number" name="km_max" value="<?= sanitize($filters['km_max']) ?>" min="0" step="1000">
        </div>
        
        <div class="filter-group">
            <label>Trier par</label>
            <select name="sort_by">
                <option value="">Date d'ajout</option>
                <option value="prix" <?= ($filters['sort_by'] ?? '') === 'prix' ? 'selected' : '' ?>>Prix</option>
                <option value="kilometrage" <?= ($filters['sort_by'] ?? '') === 'kilometrage' ? 'selected' : '' ?>>Kilométrage</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label>Ordre</label>
            <select name="sort_order">
                <option value="ASC" <?= ($filters['sort_order'] ?? 'ASC') === 'ASC' ? 'selected' : '' ?>>Croissant ↑</option>
                <option value="DESC" <?= ($filters['sort_order'] ?? 'ASC') === 'DESC' ? 'selected' : '' ?>>Décroissant ↓</option>
            </select>
        </div>
        
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Filtrer</button>
            <a href="index.php" class="btn btn-secondary">Réinitialiser</a>
        </div>
    </form>
</div>

<div class="voitures-grid">
    <?php if (empty($voitures)): ?>
        <p class="no-results">Aucune voiture ne correspond à vos critères.</p>
    <?php else: ?>
        <?php foreach ($voitures as $voiture): ?>
            <div class="voiture-card <?= !empty($voiture['est_favori']) ? 'is-favorite' : '' ?>">
                <div class="voiture-image">
                    <?php if ($voiture['image']): ?>
                        <img src="<?= UPLOAD_URL . sanitize($voiture['image']) ?>" alt="<?= sanitize($voiture['marque'] . ' ' . $voiture['modele']) ?>">
                    <?php else: ?>
                        <div class="no-image">📷 Pas d'image</div>
                    <?php endif; ?>
                    
                    <?php if (isLoggedIn()): ?>
                        <?php $isFav = !empty($voiture['est_favori']); ?>
                        <button class="btn-favoris <?= $isFav ? 'active' : '' ?>" 
                                onclick="toggleFavori(<?= $voiture['id'] ?>, this)">
                            <?= $isFav ? '❤️' : '🤍' ?>
                        </button>
                    <?php endif; ?>
                    
                    <?php if (!empty($voiture['est_favori'])): ?>
                        <span class="badge-favori">⭐ Favori</span>
                    <?php endif; ?>
                </div>
                
                <div class="voiture-info">
                    <h3>
                        <?= sanitize($voiture['marque'] . ' ' . $voiture['modele']) ?>
                        <?php if (!empty($voiture['annee'])): ?>
                            <span class="annee-badge"><?= $voiture['annee'] ?></span>
                        <?php endif; ?>
                    </h3>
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
        if (data.success) {
            btn.classList.toggle('active');
            btn.textContent = data.favoris ? '❤️' : '🤍';
            
            // Recharger la page pour réorganiser les voitures
            if (data.favoris) {
                setTimeout(() => {
                    location.reload();
                }, 300);
            }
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