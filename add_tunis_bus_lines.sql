-- Ajouter des vraies lignes de bus de Tunis
-- Réseau de transport public TRANSTU

-- D'abord, mettre à jour les bus existants avec le statut NULL
UPDATE Transport SET statut = NULL WHERE type_transport = 'Bus';

-- Supprimer les anciennes lignes de bus pour repartir à zéro
DELETE FROM Transport WHERE type_transport = 'Bus';

-- Ajouter les vraies lignes de bus de Tunis (TRANSTU)
-- Format: départ, destination, heure départ, heure arrivée, tarif

-- Ligne 1: Tunis Centre - La Marsa
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Tunis Centre', 'La Marsa', '2026-02-09 06:00:00', '2026-02-09 06:45:00', 0.600, 'Ligne 1 - Service quotidien', NULL),
('Bus', 'La Marsa', 'Tunis Centre', '2026-02-09 06:30:00', '2026-02-09 07:15:00', 0.600, 'Ligne 1 Retour - Service quotidien', NULL);

-- Ligne 2: Bardo - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Bardo', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:30:00', 0.500, 'Ligne 2 - Fréquent', NULL),
('Bus', 'Tunis Centre', 'Bardo', '2026-02-09 06:30:00', '2026-02-09 07:00:00', 0.500, 'Ligne 2 Retour - Fréquent', NULL);

-- Ligne 3: Ariana - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Ariana', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:40:00', 0.600, 'Ligne 3 - Via Cité Ettadhamen', NULL),
('Bus', 'Tunis Centre', 'Ariana', '2026-02-09 06:30:00', '2026-02-09 07:10:00', 0.600, 'Ligne 3 Retour - Via Cité Ettadhamen', NULL);

-- Ligne 4: Manouba - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Manouba', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:50:00', 0.600, 'Ligne 4 - Service régulier', NULL),
('Bus', 'Tunis Centre', 'Manouba', '2026-02-09 06:30:00', '2026-02-09 07:20:00', 0.600, 'Ligne 4 Retour - Service régulier', NULL);

-- Ligne 5: Ben Arous - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Ben Arous', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:45:00', 0.600, 'Ligne 5 - Via Ezzahra', NULL),
('Bus', 'Tunis Centre', 'Ben Arous', '2026-02-09 06:30:00', '2026-02-09 07:15:00', 0.600, 'Ligne 5 Retour - Via Ezzahra', NULL);

-- Ligne 6: Carthage - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Carthage', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:35:00', 0.500, 'Ligne 6 - Zone touristique', NULL),
('Bus', 'Tunis Centre', 'Carthage', '2026-02-09 06:30:00', '2026-02-09 07:05:00', 0.500, 'Ligne 6 Retour - Zone touristique', NULL);

-- Ligne 7: Sidi Bou Said - La Marsa
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Sidi Bou Said', 'La Marsa', '2026-02-09 06:00:00', '2026-02-09 06:20:00', 0.400, 'Ligne 7 - Ligne côtière', NULL),
('Bus', 'La Marsa', 'Sidi Bou Said', '2026-02-09 06:30:00', '2026-02-09 06:50:00', 0.400, 'Ligne 7 Retour - Ligne côtière', NULL);

-- Ligne 8: Rades - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Rades', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:50:00', 0.600, 'Ligne 8 - Zone industrielle', NULL),
('Bus', 'Tunis Centre', 'Rades', '2026-02-09 06:30:00', '2026-02-09 07:20:00', 0.600, 'Ligne 8 Retour - Zone industrielle', NULL);

-- Ligne 9: Hammam Lif - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Hammam Lif', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 07:00:00', 0.700, 'Ligne 9 - Via Megrine', NULL),
('Bus', 'Tunis Centre', 'Hammam Lif', '2026-02-09 06:30:00', '2026-02-09 07:30:00', 0.700, 'Ligne 9 Retour - Via Megrine', NULL);

-- Ligne 10: Soukra - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Soukra', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:40:00', 0.600, 'Ligne 10 - Service express', NULL),
('Bus', 'Tunis Centre', 'Soukra', '2026-02-09 06:30:00', '2026-02-09 07:10:00', 0.600, 'Ligne 10 Retour - Service express', NULL);

-- Ligne 11: Medina - Bab Saadoun
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Medina', 'Bab Saadoun', '2026-02-09 06:00:00', '2026-02-09 06:25:00', 0.400, 'Ligne 11 - Centre historique', NULL),
('Bus', 'Bab Saadoun', 'Medina', '2026-02-09 06:30:00', '2026-02-09 06:55:00', 0.400, 'Ligne 11 Retour - Centre historique', NULL);

-- Ligne 12: Kram - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Kram', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:35:00', 0.500, 'Ligne 12 - Ligne côtière est', NULL),
('Bus', 'Tunis Centre', 'Kram', '2026-02-09 06:30:00', '2026-02-09 07:05:00', 0.500, 'Ligne 12 Retour - Ligne côtière est', NULL);

-- Ligne 13: Mornag - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Mornag', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 07:10:00', 0.800, 'Ligne 13 - Ligne interurbaine', NULL),
('Bus', 'Tunis Centre', 'Mornag', '2026-02-09 06:30:00', '2026-02-09 07:40:00', 0.800, 'Ligne 13 Retour - Ligne interurbaine', NULL);

-- Ligne 14: Cite Olympique - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Cite Olympique', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:30:00', 0.500, 'Ligne 14 - Zone sportive', NULL),
('Bus', 'Tunis Centre', 'Cite Olympique', '2026-02-09 06:30:00', '2026-02-09 07:00:00', 0.500, 'Ligne 14 Retour - Zone sportive', NULL);

-- Ligne 15: Ennasr - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Ennasr', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:35:00', 0.500, 'Ligne 15 - Quartier résidentiel', NULL),
('Bus', 'Tunis Centre', 'Ennasr', '2026-02-09 06:30:00', '2026-02-09 07:05:00', 0.500, 'Ligne 15 Retour - Quartier résidentiel', NULL);

-- Ligne 16: Megrine - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Megrine', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:50:00', 0.600, 'Ligne 16 - Service quotidien', NULL),
('Bus', 'Tunis Centre', 'Megrine', '2026-02-09 06:30:00', '2026-02-09 07:20:00', 0.600, 'Ligne 16 Retour - Service quotidien', NULL);

-- Ligne 17: Lac 1 - Lac 2
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Lac 1', 'Lac 2', '2026-02-09 06:00:00', '2026-02-09 06:20:00', 0.400, 'Ligne 17 - Zone des lacs', NULL),
('Bus', 'Lac 2', 'Lac 1', '2026-02-09 06:30:00', '2026-02-09 06:50:00', 0.400, 'Ligne 17 Retour - Zone des lacs', NULL);

-- Ligne 18: Kabaria - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Kabaria', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:55:00', 0.600, 'Ligne 18 - Via Ibn Khaldoun', NULL),
('Bus', 'Tunis Centre', 'Kabaria', '2026-02-09 06:30:00', '2026-02-09 07:25:00', 0.600, 'Ligne 18 Retour - Via Ibn Khaldoun', NULL);

-- Ligne 20: Aeroport - Tunis Centre
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, statut) VALUES
('Bus', 'Aeroport Tunis-Carthage', 'Tunis Centre', '2026-02-09 06:00:00', '2026-02-09 06:30:00', 1.000, 'Ligne 20 - Navette aéroport', NULL),
('Bus', 'Tunis Centre', 'Aeroport Tunis-Carthage', '2026-02-09 06:30:00', '2026-02-09 07:00:00', 1.000, 'Ligne 20 Retour - Navette aéroport', NULL);
