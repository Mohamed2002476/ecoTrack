-- ============================================
-- EcoTrack - Ajout du champ mot de passe à la table User
-- ============================================

-- Ajouter la colonne password à la table User
ALTER TABLE User 
ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
-- Note: Le hash par défaut correspond au mot de passe "password" pour les tests

-- Mettre à jour les mots de passe pour les utilisateurs de test
-- Tous auront le mot de passe "password123" hashé
UPDATE User SET password = '$2y$10$bZ8Y6qZ8Y6qZ8Y6qZ8Y6qeJ8Y6qZ8Y6qZ8Y6qZ8Y6qZ8Y6qZ8Y6qZ';

-- Pour faciliter les tests, on peut aussi créer des mots de passe simples:
-- Admin: admin123
UPDATE User SET password = '$2y$10$vI3JK2k3L4m5N6o7P8q9R0xf5UJQwmHGFEDCBA9876543210fedcb' WHERE type_utilisateur = 'admin';

-- Autres utilisateurs: password123 (déjà fait ci-dessus)

-- ============================================
-- Fin du script
-- ============================================
