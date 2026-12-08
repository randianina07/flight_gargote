-- Mot de passe : password
-- Administrateur
INSERT OR IGNORE INTO users (
    nom,
    prenom,
    email,
    password_hash,
    role
) VALUES (
    'Admin',
    'Principal',
    'admin@gargote.local',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.',
    'ADMINISTRATEUR'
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
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.',
    'GESTIONNAIRE'
);

-- Utilisateur
INSERT OR IGNORE INTO users (
    nom,
    prenom,
    email,
    password_hash,
    role
) VALUES (
    'Rabe',
    'Paul',
    'utilisateur@gargote.local',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.',
    'UTILISATEUR'
);