<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'models/Voiture.php';

if (!isAdmin()) {
    redirect('index.php');
}

$id = $_GET['id'] ?? 0;
$voiture = Voiture::getById($id);

if (!$voiture) {
    redirect('index.php');
}

$pageTitle = 'Modifier l\'annonce';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marque = trim($_POST['marque'] ?? '');
    $modele = trim($_POST['modele'] ?? '');
    $annee = intval($_POST['annee'] ?? 0);
    $carburant = $_POST['carburant'] ?? '';
    $transmission = $_POST['transmission'] ?? '';
    $kilometrage = intval($_POST['kilometrage'] ?? 0);
    $prix = floatval($_POST['prix'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $consommation = trim($_POST['consommation'] ?? '');
    $co2 = trim($_POST['co2'] ?? '');
    $coffre = trim($_POST['coffre'] ?? '');
    $dimensions = trim($_POST['dimensions'] ?? '');
    
    if (empty($marque) || empty($modele) || empty($carburant) || empty($transmission)) {
        $error = 'Tous les champs obligatoires doivent être remplis.';
    } elseif ($kilometrage < 0 || $prix <= 0) {
        $error = 'Le kilométrage et le prix doivent être valides.';
    } else {
        $image = $voiture['image'];
        
        if (!empty($_FILES['image']['name'])) {
            $newImage = uploadImage($_FILES['image']);
            if ($newImage !== null) {
                if ($image && file_exists(UPLOAD_DIR . $image)) {
                    unlink(UPLOAD_DIR . $image);
                }
                $image = $newImage;
            }
        }
        
        $data = [
            'marque' => $marque,
            'modele' => $modele,
            'annee' => $annee > 0 ? $annee : null,
            'carburant' => $carburant,
            'transmission' => $transmission,
            'kilometrage' => $kilometrage,
            'prix' => $prix,
            'image' => $image,
            'description' => $description,
            'consommation' => $consommation,
            'co2' => $co2,
            'coffre' => $coffre,
            'dimensions' => $dimensions
        ];
        
        if (Voiture::update($id, $data)) {
            $success = 'Annonce modifiée avec succès !';
            $voiture = Voiture::getById($id);
        } else {
            $error = 'Erreur lors de la modification.';
        }
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <h1>Modifier l'annonce</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?= sanitize($error) ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?= sanitize($success) ?></div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data" class="voiture-form">
        <div class="form-row">
            <div class="form-group">
                <label>Marque *</label>
                <input type="text" name="marque" required value="<?= sanitize($voiture['marque']) ?>">
            </div>
            
            <div class="form-group">
                <label>Modèle *</label>
                <input type="text" name="modele" required value="<?= sanitize($voiture['modele']) ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label>Année</label>
            <input type="number" name="annee" min="1990" max="2025" placeholder="Ex: 2017" value="<?= sanitize($voiture['annee']) ?>">
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Carburant *</label>
                <select name="carburant" required>
                    <option value="">Sélectionner</option>
                    <option value="SP 95" <?= $voiture['carburant'] === 'SP 95' ? 'selected' : '' ?>>SP 95</option>
                    <option value="SP 98" <?= $voiture['carburant'] === 'SP 98' ? 'selected' : '' ?>>SP 98</option>
                    <option value="Diesel" <?= $voiture['carburant'] === 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                    <option value="Electrique" <?= $voiture['carburant'] === 'Electrique' ? 'selected' : '' ?>>Electrique</option>
                    <option value="Hybride" <?= $voiture['carburant'] === 'Hybride' ? 'selected' : '' ?>>Hybride</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Transmission *</label>
                <select name="transmission" required>
                    <option value="">Sélectionner</option>
                    <option value="Manuelle" <?= $voiture['transmission'] === 'Manuelle' ? 'selected' : '' ?>>Manuelle</option>
                    <option value="Automatique" <?= $voiture['transmission'] === 'Automatique' ? 'selected' : '' ?>>Automatique</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Kilométrage *</label>
                <input type="number" name="kilometrage" required min="0" value="<?= $voiture['kilometrage'] ?>">
            </div>
            
            <div class="form-group">
                <label>Prix (€) *</label>
                <input type="number" name="prix" required min="0" step="0.01" value="<?= $voiture['prix'] ?>">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Consommation</label>
                <input type="text" name="consommation" placeholder="Ex: 4.5 L/100km" value="<?= sanitize($voiture['consommation']) ?>">
            </div>
            
            <div class="form-group">
                <label>Émissions CO2</label>
                <input type="text" name="co2" placeholder="Ex: 120 g/km" value="<?= sanitize($voiture['co2']) ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Coffre</label>
                <input type="text" name="coffre" placeholder="Ex: 300 L" value="<?= sanitize($voiture['coffre']) ?>">
            </div>
            
            <div class="form-group">
                <label>Dimensions (L x l x h)</label>
                <input type="text" name="dimensions" placeholder="Ex: 4.06m x 1.73m x 1.45m" value="<?= sanitize($voiture['dimensions']) ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label>Image actuelle</label>
            <?php if ($voiture['image']): ?>
                <img src="<?= UPLOAD_URL . sanitize($voiture['image']) ?>" alt="Image actuelle" style="max-width: 200px; margin-bottom: 10px; display: block;">
            <?php endif; ?>
            <input type="file" name="image" accept="image/*">
            <small>Laisser vide pour conserver l'image actuelle</small>
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5"><?= sanitize($voiture['description']) ?></textarea>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="details.php?id=<?= $voiture['id'] ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>