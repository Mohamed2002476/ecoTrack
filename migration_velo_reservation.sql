-- Migration: Ajouter champs pour système de location de vélos
-- Date: 2026-02-08

-- Ajouter les nouveaux champs à ReservationTransport
ALTER TABLE ReservationTransport 
ADD COLUMN duree_type ENUM('heure', 'jour', 'semaine') NULL COMMENT 'Type de durée pour location vélo',
ADD COLUMN duree_quantite INT NULL COMMENT 'Quantité de durée (ex: 2 heures, 3 jours)',
ADD COLUMN prix_total DECIMAL(10,2) NULL COMMENT 'Prix total calculé de la réservation',
ADD COLUMN qr_code VARCHAR(255) NULL UNIQUE COMMENT 'Code QR unique pour la réservation',
ADD COLUMN datetime_debut_reel DATETIME NULL COMMENT 'Heure réelle de début (scan QR)',
ADD COLUMN datetime_fin_prevue DATETIME NULL COMMENT 'Heure de fin prévue',
ADD COLUMN statut_location ENUM('en_attente', 'actif', 'termine', 'annule') DEFAULT 'en_attente' COMMENT 'Statut de la location vélo';

-- Créer un index sur qr_code pour recherche rapide
CREATE INDEX idx_qr_code ON ReservationTransport(qr_code);

-- Créer un index sur statut_location
CREATE INDEX idx_statut_location ON ReservationTransport(statut_location);
