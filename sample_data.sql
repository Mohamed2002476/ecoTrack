-- ============================================
-- EcoTrack - Données d'exemple pour le module Transport
-- ============================================

-- Nettoyer les données existantes (optionnel)
-- TRUNCATE TABLE Transport;

-- ============================================
-- TAXI - Chauffeurs de Taxi (5 offres)
-- ============================================

INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, matricule_voiture, marque, couleur, place_dispo, statut) VALUES
('Taxi', 'Ariana', 'La Marsa', '2026-02-09 14:00:00', '2026-02-09 14:30:00', 8.50, 'Taxi disponible 24/7. Climatisé.', 'TUN 1234', 'Peugeot 208', 'Blanc', 3, 'disponible'),
('Taxi', 'Centre Ville Tunis', 'Aéroport Tunis-Carthage', '2026-02-10 06:00:00', '2026-02-10 06:45:00', 25.00, 'Service aéroport. Réservation recommandée.', 'TUN 5678', 'Mercedes E-Class', 'Noir', 3, 'disponible'),
('Taxi', 'Sousse', 'Monastir', '2026-02-10 10:00:00', '2026-02-10 10:40:00', 12.00, 'Taxi confortable, bagages acceptés.', 'SOU 9876', 'Renault Symbol', 'Bleu', 3, 'disponible'),
('Taxi', 'Tunis', 'Hammamet', '2026-02-11 08:00:00', '2026-02-11 09:30:00', 35.00, 'Trajet touristique. Chauffeur anglophone.', 'TUN 4321', 'Toyota Corolla', 'Gris', 3, 'disponible'),
('Taxi', 'La Goulette', 'Sidi Bou Said', '2026-02-09 16:00:00', '2026-02-09 16:20:00', 6.00, 'Courte distance. Disponible immédiatement.', 'TUN 7890', 'Fiat Tipo', 'Rouge', 3, 'disponible');

-- ============================================
-- COVOITURAGE - Conducteurs (5 offres)
-- ============================================

INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, matricule_voiture, marque, couleur, place_dispo, statut) VALUES
('Covoiturage', 'Tunis', 'Sousse', '2026-02-10 08:00:00', '2026-02-10 10:00:00', 15.00, 'Trajet régulier. Musique au choix. Non fumeur.', 'TUN 1111', 'Hyundai i20', 'Blanc', 3, 'disponible'),
('Covoiturage', 'Sfax', 'Tunis', '2026-02-11 07:00:00', '2026-02-11 10:30:00', 25.00, 'Départ tôt le matin. Pause café incluse.', 'SFX 2222', 'Volkswagen Golf', 'Noir', 2, 'disponible'),
('Covoiturage', 'Bizerte', 'Tunis', '2026-02-09 15:00:00', '2026-02-09 16:30:00', 10.00, 'Retour après le travail. Climatisation.', 'BIZ 3333', 'Seat Leon', 'Gris', 2, 'disponible'),
('Covoiturage', 'Tunis', 'Nabeul', '2026-02-12 09:00:00', '2026-02-12 10:15:00', 12.00, 'Weekend. Bonne ambiance garantie!', 'TUN 4444', 'Citroën C4', 'Bleu', 3, 'disponible'),
('Covoiturage', 'Kairouan', 'Tunis', '2026-02-10 14:00:00', '2026-02-10 16:30:00', 18.00, 'Trajet confortable. Voiture récente.', 'KAI 5555', 'Dacia Sandero', 'Rouge', 3, 'disponible');

-- ============================================
-- VÉLO - Propriétaires (3 offres)
-- ============================================

INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, matricule_voiture, marque, couleur, place_dispo, statut) VALUES
('Vélo', 'Lac de Tunis', 'La Marsa', '2026-02-09 07:00:00', '2026-02-09 08:30:00', 5.00, 'Vélo VTT en excellent état. Casque fourni.', NULL, 'Giant', 'Vert', NULL, NULL),
('Vélo', 'Gammarth', 'Sidi Bou Said', '2026-02-10 16:00:00', '2026-02-10 17:00:00', 4.00, 'Vélo de ville confortable. Panier inclus.', NULL, 'Decathlon', 'Bleu', NULL, NULL),
('Vélo', 'Centre Ville Tunis', 'Bardo', '2026-02-11 10:00:00', '2026-02-11 10:45:00', 3.50, 'Vélo électrique disponible. Autonomie 40km.', NULL, 'Xiaomi', 'Noir', NULL, NULL);

-- ============================================
-- BUS - Lignes publiques de Tunis (10 lignes)
-- ============================================

INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, matricule_voiture, marque, couleur, place_dispo, statut) VALUES
('Bus', 'Tunis Centre', 'La Marsa', '2026-02-09 06:00:00', '2026-02-09 07:00:00', 1.50, 'Ligne TGM - Toutes les 15 minutes.', NULL, NULL, NULL, NULL, NULL),
('Bus', 'Bardo', 'Tunis Centre', '2026-02-09 07:30:00', '2026-02-09 08:00:00', 0.80, 'Bus urbain - Fréquence élevée.', NULL, NULL, NULL, NULL, NULL),
('Bus', 'Ariana', 'Tunis Centre', '2026-02-09 08:00:00', '2026-02-09 08:45:00', 1.20, 'Ligne rapide - Climatisé.', NULL, NULL, NULL, NULL, NULL),
('Bus', 'Manouba', 'Tunis Centre', '2026-02-09 07:00:00', '2026-02-09 08:00:00', 1.50, 'Bus interurbain - Confortable.', NULL, NULL, NULL, NULL, NULL),
('Bus', 'Ben Arous', 'Tunis Centre', '2026-02-09 06:30:00', '2026-02-09 07:30:00', 1.30, 'Service régulier matin et soir.', NULL, NULL, NULL, NULL, NULL),
('Bus', 'La Goulette', 'Carthage', '2026-02-09 09:00:00', '2026-02-09 09:30:00', 1.00, 'Ligne touristique - Vue sur la mer.', NULL, NULL, NULL, NULL, NULL),
('Bus', 'Ennasr', 'Tunis Centre', '2026-02-09 07:15:00', '2026-02-09 07:45:00', 0.90, 'Bus moderne - WiFi disponible.', NULL, NULL, NULL, NULL, NULL),
('Bus', 'Sidi Bou Said', 'La Marsa', '2026-02-09 10:00:00', '2026-02-09 10:20:00', 0.70, 'Navette courte distance.', NULL, NULL, NULL, NULL, NULL),
('Bus', 'Menzah', 'Tunis Centre', '2026-02-09 08:30:00', '2026-02-09 09:00:00', 1.00, 'Ligne express - Peu d\'arrêts.', NULL, NULL, NULL, NULL, NULL),
('Bus', 'Aéroport Tunis-Carthage', 'Tunis Centre', '2026-02-09 05:00:00', '2026-02-09 05:45:00', 3.00, 'Navette aéroport - Bagages acceptés.', NULL, NULL, NULL, NULL, NULL);

-- ============================================
-- Fin du script
-- ============================================
