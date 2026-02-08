-- ============================================
-- EcoTrack - Ajout d'utilisateurs Admin
-- ============================================

-- Ajouter des administrateurs
INSERT INTO User (nom, prenom, email, telephone, type_utilisateur, adresse) VALUES
('Admin', 'Système', 'admin@ecotrack.tn', '+216 70 000 001', 'admin', 'Siège EcoTrack, Tunis'),
('Benali', 'Rachid', 'rachid.benali@ecotrack.tn', '+216 70 000 002', 'admin', 'Centre Ville, Tunis');

-- Vérifier les admins créés
SELECT id_user, CONCAT(prenom, ' ', nom) as nom_complet, email, type_utilisateur 
FROM User 
WHERE type_utilisateur = 'admin';
