CREATE DATABASE IF NOT EXISTS voitures_occasion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE voitures_occasion;

CREATE TABLE utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE voitures (
    id INT PRIMARY KEY AUTO_INCREMENT,
    marque VARCHAR(50) NOT NULL,
    modele VARCHAR(100) NOT NULL,
    carburant VARCHAR(30) NOT NULL,
    transmission VARCHAR(20) NOT NULL,
    kilometrage INT NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    description TEXT,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE favoris (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_utilisateur INT NOT NULL,
    id_voiture INT NOT NULL,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_voiture) REFERENCES voitures(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favoris (id_utilisateur, id_voiture)
) ENGINE=InnoDB;

INSERT INTO voitures (marque, modele, carburant, transmission, kilometrage, prix, image, description) VALUES
('Renault', 'Clio 4', 'SP 98', 'Manuelle', 140000, 3300.00, NULL, 'Voiture en bon état général'),
('Peugeot', '208', 'Diesel', 'Manuelle', 95000, 8500.00, NULL, 'Première main, entretien suivi'),
('Volkswagen', 'Golf 7', 'Diesel', 'Automatique', 120000, 12500.00, NULL, 'Toutes options'),
('Citroën', 'C3', 'SP 95', 'Manuelle', 75000, 6900.00, NULL, 'Climatisation, GPS'),
('Ford', 'Fiesta', 'SP 95', 'Manuelle', 110000, 5200.00, NULL, 'Economique et fiable');