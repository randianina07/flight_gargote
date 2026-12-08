

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL COLLATE NOCASE UNIQUE,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'UTILISATEUR'
        CHECK (role IN ('UTILISATEUR', 'GESTIONNAIRE', 'ADMINISTRATEUR')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut TEXT NOT NULL DEFAULT 'Actif'
);

CREATE TABLE IF NOT EXISTS client (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    telephone TEXT NOT NULL,
    email TEXT COLLATE NOCASE,
    adresse TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (length(trim(nom)) > 0),
    CHECK (length(trim(prenom)) > 0),
    CHECK (length(trim(telephone)) > 0),
    CHECK (length(trim(adresse)) > 0)
);
CREATE UNIQUE INDEX IF NOT EXISTS idx_client_email_unique
    ON client(email COLLATE NOCASE)
    WHERE email IS NOT NULL AND trim(email) <> '';
CREATE INDEX IF NOT EXISTS idx_client_nom ON client(nom, prenom);
CREATE INDEX IF NOT EXISTS idx_client_telephone ON client(telephone);

