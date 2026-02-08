-- ============================================
-- EcoTrack - Ajout du champ id_user à ReservationTransport
-- ============================================

-- Ajouter la colonne id_user à la table ReservationTransport
ALTER TABLE ReservationTransport 
ADD COLUMN id_user INT,
ADD CONSTRAINT fk_reservation_user FOREIGN KEY (id_user) REFERENCES User(id_user) ON DELETE SET NULL;

-- ============================================
-- Fin du script
-- ============================================
