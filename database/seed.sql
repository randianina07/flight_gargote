-- Mot de passe : password
-- Administrateur
INSERT OR IGNORE INTO users (
    nom,
    prenom,
    email,
    password_hash,
    role,
    statut
) VALUES (
    'Admin',
    'Principal',
    'admin@gargote.local',
    '$2y$10$38mRESn/UH0tu7dnTA6N1uNOcRYiOQqvcJdcjo9uLK9aNYrljhr2.',
    'ADMINISTRATEUR',
    'Actif'
);

-- Gestionnaire
INSERT OR IGNORE INTO users (
    nom,
    prenom,
    email,
    password_hash,
    role
) VALUES (
    'Rakoto',
    'Jean',
    'gestionnaire@gargote.local',
    '$2y$10$38mRESn/UH0tu7dnTA6N1uNOcRYiOQqvcJdcjo9uLK9aNYrljhr2.',
    'GESTIONNAIRE'
);

-- Utilisateur
INSERT OR IGNORE INTO users (
    nom,
    prenom,
    email,
    password_hash,
    role,
    statut
) VALUES (
    'Rabe',
    'Paul',
    'utilisateur@gargote.local',
    '$2y$10$38mRESn/UH0tu7dnTA6N1uNOcRYiOQqvcJdcjo9uLK9aNYrljhr2.',
    'UTILISATEUR',
    'Inactif'
);