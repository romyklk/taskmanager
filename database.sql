-- Active: 1771419239767@@127.0.0.1@3306@annonces_immo
-- Base de données pour l'application de gestion de tâches
-- Créer la base de données
CREATE DATABASE IF NOT EXISTS task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Utiliser la base de données
USE task_manager;

-- Table des tâches
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    statut ENUM(
        'À faire',
        'En cours',
        'Terminé'
    ) DEFAULT 'À faire',
    priorite ENUM('Basse', 'Moyenne', 'Haute') DEFAULT 'Moyenne',
    date_echeance DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Insertion de quelques données de test
INSERT INTO
    tasks (
        titre,
        description,
        statut,
        priorite,
        date_echeance
    )
VALUES (
        'Faire les courses',
        'Acheter du lait, des œufs, du pain, des légumes et de la viande pour la semaine',
        'À faire',
        'Moyenne',
        '2026-12-01'
    ),
    (
        'Rendez-vous chez le dentiste',
        'Contrôle annuel et détartrage, cabinet Dr Martin à 14h30',
        'À faire',
        'Haute',
        '2026-12-03'
    ),
    (
        'Payer le loyer',
        'Virement mensuel  au propriétaire',
        'En cours',
        'Haute',
        '2026-12-01'
    ),
    (
        'Renouveler la carte d\'identité',
        'Prendre rendez-vous en mairie et préparer les photos d\'identité et le justificatif de domicile',
        'À faire',
        'Haute',
        '2026-12-10'
    ),
    (
        'Faire la vidange de la voiture',
        'Changer l\'huile moteur et les filtres, garage Auto Service Dupont',
        'À faire',
        'Moyenne',
        '2026-12-08'
    ),
    (
        'Appeler le plombier',
        'Le robinet de la cuisine fuit depuis hier, demander un devis et une intervention',
        'En cours',
        'Haute',
        '2026-12-01'
    ),
    (
        'Déclarer les impôts',
        'Remplir la déclaration de revenus en ligne sur impots.gouv.fr',
        'À faire',
        'Haute',
        '2026-12-15'
    ),
    (
        'Ranger le garage',
        'Trier les cartons, donner les vieux vêtements et jeter ce qui ne sert plus',
        'À faire',
        'Basse',
        '2026-12-20'
    ),
    (
        'Acheter les cadeaux de Noël',
        'Livres pour maman, jouet pour Lucas, parfum pour Sophie',
        'En cours',
        'Moyenne',
        '2026-12-18'
    ),
    (
        'Prendre rendez-vous chez le coiffeur',
        'Coupe avant les fêtes, salon Hair Studio',
        'Terminé',
        'Basse',
        '2026-11-28'
    );