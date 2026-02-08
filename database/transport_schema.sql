-- ============================================
-- EcoTrack - Module Gestion des Transports
-- Script de création de la base de données
-- ============================================

-- Création de la table Transport
CREATE TABLE IF NOT EXISTS Transport (
    id_transport INT PRIMARY KEY AUTO_INCREMENT,
    type_transport VARCHAR(50) NOT NULL COMMENT 'Bus, Covoiturage, Taxi, Vélo',
    depart VARCHAR(255) NOT NULL,
    destination VARCHAR(255) NOT NULL,
    date_heure_depart DATETIME NOT NULL,
    date_heure_arrivee DATETIME NOT NULL,
    tarif DECIMAL(10,2) NOT NULL,
    commentaire TEXT COMMENT 'quotidien / occasionnel',
    
    -- Attributs spécifiques pour Covoiturage et Taxi
    matricule_voiture VARCHAR(50) DEFAULT NULL,
    marque VARCHAR(100) DEFAULT NULL,
    couleur VARCHAR(50) DEFAULT NULL,
    place_dispo INT DEFAULT NULL,
    statut ENUM('disponible', 'complet') DEFAULT 'disponible',
    
    -- Métadonnées
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_type (type_transport),
    INDEX idx_depart (depart),
    INDEX idx_destination (destination),
    INDEX idx_date_depart (date_heure_depart),
    INDEX idx_statut (statut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Création de la table ReservationTransport
CREATE TABLE IF NOT EXISTS ReservationTransport (
    id_reservation INT PRIMARY KEY AUTO_INCREMENT,
    id_transport INT NOT NULL,
    nbr_places_reservees INT NOT NULL,
    date_reservation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut_reservation ENUM('confirmée', 'non confirmée') DEFAULT 'non confirmée',
    
    -- Attributs spécifiques pour Bus
    region VARCHAR(100) DEFAULT NULL COMMENT 'Pour Bus uniquement',
    ville VARCHAR(100) DEFAULT NULL COMMENT 'Pour Bus uniquement',
    
    -- Métadonnées
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Clé étrangère
    FOREIGN KEY (id_transport) REFERENCES Transport(id_transport) ON DELETE CASCADE,
    
    INDEX idx_transport (id_transport),
    INDEX idx_statut (statut_reservation),
    INDEX idx_date (date_reservation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Données de test (optionnel)
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, matricule_voiture, marque, couleur, place_dispo, statut) VALUES
('Covoiturage', 'Tunis', 'Sousse', '2026-02-10 08:00:00', '2026-02-10 10:00:00', 15.00, 'Trajet quotidien', '123TU4567', 'Peugeot 208', 'Blanc', 3, 'disponible'),
('Taxi', 'Ariana', 'La Marsa', '2026-02-09 14:00:00', '2026-02-09 14:30:00', 8.50, 'Occasionnel', '456TU7890', 'Renault Clio', 'Noir', 2, 'disponible'),
('Bus', 'Sfax', 'Gabès', '2026-02-11 06:00:00', '2026-02-11 08:30:00', 12.00, 'Ligne régulière', NULL, NULL, NULL, NULL, NULL),
('Vélo', 'Lac 2', 'Berges du Lac', '2026-02-09 17:00:00', '2026-02-09 17:30:00', 0.00, 'Partage vélo', NULL, NULL, NULL, NULL, NULL);

-- Vérification
SELECT 'Tables créées avec succès!' AS Status;
SELECT COUNT(*) AS 'Nombre de transports' FROM Transport;
