-- ============================================
-- EcoTrack - Création de la table User et liaison avec Transport
-- ============================================

-- 1. Créer la table User
CREATE TABLE IF NOT EXISTS User (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    type_utilisateur ENUM('chauffeur_taxi', 'conducteur_covoiturage', 'owner_velo', 'client', 'admin') NOT NULL,
    adresse VARCHAR(255),
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('actif', 'inactif', 'suspendu') DEFAULT 'actif'
);

-- 2. Ajouter la colonne id_user à la table Transport
ALTER TABLE Transport 
ADD COLUMN id_user INT,
ADD CONSTRAINT fk_transport_user FOREIGN KEY (id_user) REFERENCES User(id_user) ON DELETE SET NULL;

-- 3. Insérer des utilisateurs exemples

-- Chauffeurs de Taxi
INSERT INTO User (nom, prenom, email, telephone, type_utilisateur, adresse) VALUES
('Ben Ahmed', 'Mohamed', 'mohamed.benahmed@taxi.tn', '+216 20 123 456', 'chauffeur_taxi', 'Ariana, Tunis'),
('Trabelsi', 'Karim', 'karim.trabelsi@taxi.tn', '+216 22 234 567', 'chauffeur_taxi', 'Centre Ville, Tunis'),
('Gharbi', 'Youssef', 'youssef.gharbi@taxi.tn', '+216 23 345 678', 'chauffeur_taxi', 'Sousse'),
('Mansouri', 'Ali', 'ali.mansouri@taxi.tn', '+216 24 456 789', 'chauffeur_taxi', 'Hammamet'),
('Jebali', 'Hichem', 'hichem.jebali@taxi.tn', '+216 25 567 890', 'chauffeur_taxi', 'La Goulette, Tunis');

-- Conducteurs de Covoiturage
INSERT INTO User (nom, prenom, email, telephone, type_utilisateur, adresse) VALUES
('Ammar', 'Sarra', 'sarra.ammar@email.tn', '+216 26 678 901', 'conducteur_covoiturage', 'Tunis'),
('Bouazizi', 'Mehdi', 'mehdi.bouazizi@email.tn', '+216 27 789 012', 'conducteur_covoiturage', 'Sfax'),
('Chedly', 'Rim', 'rim.chedly@email.tn', '+216 28 890 123', 'conducteur_covoiturage', 'Bizerte'),
('Dridi', 'Fares', 'fares.dridi@email.tn', '+216 29 901 234', 'conducteur_covoiturage', 'Nabeul'),
('Essid', 'Leila', 'leila.essid@email.tn', '+216 50 012 345', 'conducteur_covoiturage', 'Kairouan');

-- Propriétaires de Vélo
INSERT INTO User (nom, prenom, email, telephone, type_utilisateur, adresse) VALUES
('Ferchichi', 'Amine', 'amine.ferchichi@email.tn', '+216 51 123 456', 'owner_velo', 'Lac de Tunis'),
('Ghannouchi', 'Nadia', 'nadia.ghannouchi@email.tn', '+216 52 234 567', 'owner_velo', 'Gammarth'),
('Hamdi', 'Sofien', 'sofien.hamdi@email.tn', '+216 53 345 678', 'owner_velo', 'Centre Ville, Tunis');

-- Clients
INSERT INTO User (nom, prenom, email, telephone, type_utilisateur, adresse) VALUES
('Slimani', 'Amal', 'amal.slimani@email.tn', '+216 54 456 789', 'client', 'Manouba'),
('Khouja', 'Walid', 'walid.khouja@email.tn', '+216 55 567 890', 'client', 'Ben Arous'),
('Labidi', 'Salma', 'salma.labidi@email.tn', '+216 56 678 901', 'client', 'La Marsa');

-- 4. Lier les transports existants aux utilisateurs
-- Note: On suppose que les IDs des transports et utilisateurs suivent l'ordre d'insertion

-- Taxis (IDs user 1-5) -> Transports Taxi
UPDATE Transport SET id_user = 1 WHERE type_transport = 'Taxi' AND depart = 'Ariana';
UPDATE Transport SET id_user = 2 WHERE type_transport = 'Taxi' AND depart = 'Centre Ville Tunis';
UPDATE Transport SET id_user = 3 WHERE type_transport = 'Taxi' AND depart = 'Sousse';
UPDATE Transport SET id_user = 4 WHERE type_transport = 'Taxi' AND depart = 'Tunis' AND destination = 'Hammamet';
UPDATE Transport SET id_user = 5 WHERE type_transport = 'Taxi' AND depart = 'La Goulette';

-- Covoiturages (IDs user 6-10) -> Transports Covoiturage
UPDATE Transport SET id_user = 6 WHERE type_transport = 'Covoiturage' AND depart = 'Tunis' AND destination = 'Sousse';
UPDATE Transport SET id_user = 7 WHERE type_transport = 'Covoiturage' AND depart = 'Sfax';
UPDATE Transport SET id_user = 8 WHERE type_transport = 'Covoiturage' AND depart = 'Bizerte';
UPDATE Transport SET id_user = 9 WHERE type_transport = 'Covoiturage' AND depart = 'Tunis' AND destination = 'Nabeul';
UPDATE Transport SET id_user = 10 WHERE type_transport = 'Covoiturage' AND depart = 'Kairouan';

-- Vélos (IDs user 11-13) -> Transports Vélo
UPDATE Transport SET id_user = 11 WHERE type_transport = 'Vélo' AND depart = 'Lac de Tunis';
UPDATE Transport SET id_user = 12 WHERE type_transport = 'Vélo' AND depart = 'Gammarth';
UPDATE Transport SET id_user = 13 WHERE type_transport = 'Vélo' AND depart = 'Centre Ville Tunis';

-- Bus (pas d'utilisateur spécifique - service public)
-- Les bus restent sans id_user (NULL)

-- ============================================
-- Fin du script
-- ============================================
