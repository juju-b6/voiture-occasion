<?php
require_once __DIR__ . '/../includes/db.php';

class Voiture {
    public static function getAll($filters = [], $userId = null) {
        $db = getDB();
        
        if ($userId) {
            $sql = "SELECT v.*, 
                    CASE WHEN f.id_utilisateur IS NOT NULL THEN 1 ELSE 0 END as est_favori
                    FROM voitures v
                    LEFT JOIN favoris f ON v.id = f.id_voiture AND f.id_utilisateur = ?
                    WHERE 1=1";
            $params = [$userId];
            $tableAlias = 'v.';
        } else {
            $sql = "SELECT v.*, 0 as est_favori FROM voitures v WHERE 1=1";
            $params = [];
            $tableAlias = 'v.';
        }
        
        if (!empty($filters['marque'])) {
            $sql .= " AND {$tableAlias}marque = ?";
            $params[] = $filters['marque'];
        }
        
        if (!empty($filters['carburant'])) {
            $sql .= " AND {$tableAlias}carburant = ?";
            $params[] = $filters['carburant'];
        }
        
        if (!empty($filters['transmission'])) {
            $sql .= " AND {$tableAlias}transmission = ?";
            $params[] = $filters['transmission'];
        }
        
        if (!empty($filters['annee'])) {
            $sql .= " AND {$tableAlias}annee = ?";
            $params[] = $filters['annee'];
        }
        
        if (!empty($filters['prix_min'])) {
            $sql .= " AND {$tableAlias}prix >= ?";
            $params[] = $filters['prix_min'];
        }
        
        if (!empty($filters['prix_max'])) {
            $sql .= " AND {$tableAlias}prix <= ?";
            $params[] = $filters['prix_max'];
        }
        
        if (!empty($filters['km_max'])) {
            $sql .= " AND {$tableAlias}kilometrage <= ?";
            $params[] = $filters['km_max'];
        }
        
        $orderBy = [];
        
        if ($userId) {
            $orderBy[] = "est_favori DESC";
        }
        
        $sortBy = $filters['sort_by'] ?? '';
        $sortOrder = strtoupper($filters['sort_order'] ?? 'ASC');
        
        if ($sortOrder !== 'ASC' && $sortOrder !== 'DESC') {
            $sortOrder = 'ASC';
        }
        
        if ($sortBy === 'prix') {
            $orderBy[] = "{$tableAlias}prix $sortOrder";
        } elseif ($sortBy === 'kilometrage') {
            $orderBy[] = "{$tableAlias}kilometrage $sortOrder";
        } else {
            $orderBy[] = "{$tableAlias}date_ajout DESC";
        }
        
        $sql .= " ORDER BY " . implode(", ", $orderBy);
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public static function getById($id) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM voitures WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public static function create($data) {
        $db = getDB();
        $stmt = $db->prepare("
            INSERT INTO voitures (marque, modele, annee, carburant, transmission, kilometrage, prix, image, description, consommation, co2, coffre, dimensions)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['marque'],
            $data['modele'],
            $data['annee'] ?? null,
            $data['carburant'],
            $data['transmission'],
            $data['kilometrage'],
            $data['prix'],
            $data['image'],
            $data['description'],
            $data['consommation'] ?? null,
            $data['co2'] ?? null,
            $data['coffre'] ?? null,
            $data['dimensions'] ?? null
        ]);
    }
    
    public static function update($id, $data) {
        $db = getDB();
        $stmt = $db->prepare("
            UPDATE voitures 
            SET marque = ?, modele = ?, annee = ?, carburant = ?, transmission = ?, 
                kilometrage = ?, prix = ?, image = ?, description = ?,
                consommation = ?, co2 = ?, coffre = ?, dimensions = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['marque'],
            $data['modele'],
            $data['annee'] ?? null,
            $data['carburant'],
            $data['transmission'],
            $data['kilometrage'],
            $data['prix'],
            $data['image'],
            $data['description'],
            $data['consommation'] ?? null,
            $data['co2'] ?? null,
            $data['coffre'] ?? null,
            $data['dimensions'] ?? null,
            $id
        ]);
    }
    
    public static function delete($id) {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM voitures WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public static function getMarques() {
        $db = getDB();
        $stmt = $db->query("SELECT DISTINCT marque FROM voitures ORDER BY marque");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public static function getAnnees() {
        $db = getDB();
        $stmt = $db->query("SELECT DISTINCT annee FROM voitures WHERE annee IS NOT NULL ORDER BY annee DESC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public static function getFavoris($userId) {
        $db = getDB();
        $stmt = $db->prepare("
            SELECT v.* FROM voitures v
            INNER JOIN favoris f ON v.id = f.id_voiture
            WHERE f.id_utilisateur = ?
            ORDER BY f.date_ajout DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    public static function isFavori($userId, $voitureId) {
        $db = getDB();
        $stmt = $db->prepare("
            SELECT COUNT(*) FROM favoris 
            WHERE id_utilisateur = ? AND id_voiture = ?
        ");
        $stmt->execute([$userId, $voitureId]);
        return $stmt->fetchColumn() > 0;
    }
    
    public static function toggleFavori($userId, $voitureId) {
        $db = getDB();
        
        if (self::isFavori($userId, $voitureId)) {
            $stmt = $db->prepare("DELETE FROM favoris WHERE id_utilisateur = ? AND id_voiture = ?");
            $stmt->execute([$userId, $voitureId]);
            return false;
        } else {
            $stmt = $db->prepare("INSERT INTO favoris (id_utilisateur, id_voiture) VALUES (?, ?)");
            $stmt->execute([$userId, $voitureId]);
            return true;
        }
    }
}