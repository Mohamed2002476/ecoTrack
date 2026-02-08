-- Ajouter des vélos disponibles pour la location à Tunis
-- SANS le champ statut qui causait problème
-- Propriétaires: id_user 11 (Amine), 12 (Nadia), 13 (Sofien)

-- Supprimer le vélo de test
DELETE FROM Transport WHERE type_transport = 'Vélo';

-- Vélos de Amine Ferchichi (id_user = 11)
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, marque, couleur, id_user) VALUES
('Vélo', 'Tunis Centre', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 20:00:00', 3.00, 'VTT tout terrain, excellent état', 'Giant', 'Noir', 11),
('Vélo', 'La Marsa', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 20:00:00', 4.00, 'Vélo de route léger et rapide', 'Trek', 'Rouge', 11),
('Vélo', 'Carthage', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 20:00:00', 3.50, 'Vélo hybride confortable', 'Specialized', 'Bleu', 11),
('Vélo', 'Lac 1', 'Location disponible', '2026-02-09 07:00:00', '2026-02-09 22:00:00', 3.50, 'Vélo électrique, autonomie 50km', 'Decathlon', 'Blanc', 11),
('Vélo', 'Bardo', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 19:00:00', 2.50, 'Vélo ville basique mais fiable', 'B\'Twin', 'Vert', 11),
('Vélo', 'Gammarth', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 20:00:00', 5.00, 'Vélo de route professionnel', 'Bianchi', 'Celeste', 11),
('Vélo', 'Aeroport Tunis-Carthage', 'Location disponible', '2026-02-09 06:00:00', '2026-02-09 23:00:00', 3.50, 'Vélo pliant idéal voyageurs', 'Brompton', 'Vert pomme', 11);

-- Vélos de Nadia Ghannouchi (id_user = 12)
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, marque, couleur, id_user) VALUES
('Vélo', 'Ariana', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 20:00:00', 3.00, 'VTT avec suspension avant', 'Rockrider', 'Orange', 12),
('Vélo', 'Manouba', 'Location disponible', '2026-02-09 09:00:00', '2026-02-09 18:00:00', 2.50, 'Vélo hollandais avec panier', 'Gazelle', 'Marron', 12),
('Vélo', 'Sidi Bou Said', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 20:00:00', 4.50, 'Vélo électrique haut de gamme', 'Cannondale', 'Gris', 12),
('Vélo', 'Ennasr', 'Location disponible', '2026-02-09 07:00:00', '2026-02-09 21:00:00', 3.00, 'Vélo de ville avec vitesses', 'Orbea', 'Bleu marine', 12),
('Vélo', 'Megrine', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 20:00:00', 2.50, 'Vélo simple et économique', 'Phoenix', 'Jaune', 12),
('Vélo', 'Kram', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 19:00:00', 3.50, 'Vélo pliant pratique', 'Dahon', 'Argent', 12),
('Vélo', 'La Goulette', 'Location disponible', '2026-02-09 07:00:00', '2026-02-09 21:00:00', 4.00, 'Vélo électrique citadin', 'Moustache', 'Bordeaux', 12);

-- Vélos de Sofien Hamdi (id_user = 13)
INSERT INTO Transport (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, tarif, commentaire, marque,couleur, id_user) VALUES
('Vélo', 'Lac 2', 'Location disponible', '2026-02-09 07:00:00', '2026-02-09 22:00:00', 4.50, 'VTT électrique tout suspendu', 'Scott', 'Noir/Rouge', 13),
('Vélo', 'Ben Arous', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 20:00:00', 2.50, 'Vélo enfant/ado disponible', 'Btwin', 'Rose', 13),
('Vélo', 'Rades', 'Location disponible', '2026-02-09 09:00:00', '2026-02-09 18:00:00', 3.00, 'VTT 26 pouces robuste', 'Rockrider', 'Vert kaki', 13),
('Vélo', 'Cite Olympique', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 20:00:00', 3.50, 'Vélo cargo avec panier avant', 'Bakfiets', 'Bleu ciel', 13),
('Vélo', 'Hammam Lif', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 19:00:00', 3.00, 'Vélo de ville avec porte-bagages', 'Peugeot', 'Noir mat', 13),
('Vélo', 'Soukra', 'Location disponible', '2026-02-09 08:00:00', '2026-02-09 20:00:00', 3.00, 'VTT cross-country', 'GT', 'Bleu électrique', 13);
