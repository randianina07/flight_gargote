-- Mot de passe : password
-- Administrateur
INSERT OR IGNORE INTO users (
    nom,
    prenom,
    email,
    password_hash,
    role,
    statut,
    email_verified_at
) VALUES (
    'Admin',
    'Principal',
    'admin@gargote.local',
    '$2y$10$38mRESn/UH0tu7dnTA6N1uNOcRYiOQqvcJdcjo9uLK9aNYrljhr2.',
    'ADMINISTRATEUR',
    'Actif',
    datetime('now')
);

-- Gestionnaire
INSERT OR IGNORE INTO users (
    nom,
    prenom,
    email,
    password_hash,
    role,
    statut,
    email_verified_at
) VALUES (
    'Rakoto',
    'Jean',
    'gestionnaire@gargote.local',
    '$2y$10$38mRESn/UH0tu7dnTA6N1uNOcRYiOQqvcJdcjo9uLK9aNYrljhr2.',
    'GESTIONNAIRE',
    'Actif',
    datetime('now')
);

-- Utilisateur
INSERT OR IGNORE INTO users (
    nom,
    prenom,
    email,
    password_hash,
    role,
    statut,
    email_verified_at
) VALUES (
    'Rabe',
    'Paul',
    'utilisateur@gargote.local',
    '$2y$10$38mRESn/UH0tu7dnTA6N1uNOcRYiOQqvcJdcjo9uLK9aNYrljhr2.',
    'UTILISATEUR',
    'Inactif',
    datetime('now')
);

INSERT OR IGNORE INTO statut_commande (code, libelle, description, ordre)
VALUES
('EN_ATTENTE', 'En attente', 'Commande enregistrée et en attente de traitement.', 1),
('EN_PREPARATION', 'En préparation', 'La commande est en cours de préparation.', 2),
('TERMINEE', 'Terminée', 'La commande est terminée.', 3),
('ANNULEE', 'Annulée', 'La commande a été annulée.', 4);