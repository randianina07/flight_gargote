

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
    statut TEXT NOT NULL DEFAULT 'Actif',
    email_verified_at TEXT,
    pending_email TEXT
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

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    description TEXT,

    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT,

    CHECK (length(trim(nom)) > 0)
);



CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    categorie_id INTEGER NOT NULL,
    nom TEXT NOT NULL,
    description TEXT,
    prix REAL NOT NULL CHECK (prix >= 0),
    actif INTEGER NOT NULL DEFAULT 1 CHECK (actif IN (0, 1)),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT,

    FOREIGN KEY (categorie_id)
        REFERENCES categorie(id)
        ON DELETE RESTRICT,

    CHECK (length(trim(nom)) > 0)
);
CREATE INDEX IF NOT EXISTS idx_produit_categorie
ON produit(categorie_id);

CREATE INDEX IF NOT EXISTS idx_produit_nom
ON produit(nom);


CREATE TABLE IF NOT EXISTS statut_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL,
    description TEXT,
    ordre INTEGER NOT NULL DEFAULT 0,
    actif INTEGER NOT NULL DEFAULT 1
        CHECK (actif IN (0, 1)),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CHECK (length(trim(code)) > 0),
    CHECK (length(trim(libelle)) > 0)
);

CREATE INDEX IF NOT EXISTS idx_statut_commande_actif
ON statut_commande(actif);

CREATE INDEX IF NOT EXISTS idx_statut_commande_ordre
ON statut_commande(ordre);

CREATE TABLE IF NOT EXISTS commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    numero TEXT NOT NULL UNIQUE,

    client_id INTEGER,

    utilisateur_id INTEGER NOT NULL,

    statut_id INTEGER NOT NULL,

    date_commande TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    total REAL NOT NULL DEFAULT 0
        CHECK (total >= 0),

    commentaire TEXT,

    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    deleted_at TEXT, 

    FOREIGN KEY (client_id)
        REFERENCES client(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    FOREIGN KEY (utilisateur_id)
        REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    FOREIGN KEY (statut_id)
        REFERENCES statut_commande(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);


CREATE INDEX IF NOT EXISTS idx_commande_client
ON commande(client_id);

CREATE INDEX IF NOT EXISTS idx_commande_utilisateur
ON commande(utilisateur_id);

CREATE INDEX IF NOT EXISTS idx_commande_date
ON commande(date_commande);

CREATE INDEX IF NOT EXISTS idx_commande_statut
ON commande(statut_id);

CREATE INDEX IF NOT EXISTS idx_commande_deleted
ON commande(deleted_at);



CREATE TABLE IF NOT EXISTS ligne_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    commande_id INTEGER NOT NULL,

    produit_id INTEGER,

    nom_produit TEXT NOT NULL,

    quantite INTEGER NOT NULL
        CHECK (quantite > 0),

    prix_unitaire REAL NOT NULL
        CHECK (prix_unitaire >= 0),

    sous_total REAL NOT NULL
        CHECK (sous_total >= 0),

    CHECK (sous_total = quantite * prix_unitaire),

    FOREIGN KEY (commande_id)
        REFERENCES commande(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    FOREIGN KEY (produit_id)
        REFERENCES produit(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);


CREATE INDEX IF NOT EXISTS idx_ligne_commande
ON ligne_commande(commande_id);

CREATE INDEX IF NOT EXISTS idx_ligne_produit
ON ligne_commande(produit_id);




CREATE TABLE IF NOT EXISTS historique_statut_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    commande_id INTEGER NOT NULL,

    ancien_statut_id INTEGER,

    nouveau_statut_id INTEGER NOT NULL,

    utilisateur_id INTEGER NOT NULL,

    commentaire TEXT,

    date_changement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (commande_id)
        REFERENCES commande(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    FOREIGN KEY (ancien_statut_id)
        REFERENCES statut_commande(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    FOREIGN KEY (nouveau_statut_id)
        REFERENCES statut_commande(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    FOREIGN KEY (utilisateur_id)
        REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);


CREATE INDEX IF NOT EXISTS idx_historique_commande
ON historique_statut_commande(commande_id);

CREATE INDEX IF NOT EXISTS idx_historique_date
ON historique_statut_commande(date_changement);

CREATE TABLE IF NOT EXISTS stock (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER NOT NULL UNIQUE,
    quantite INTEGER NOT NULL DEFAULT 0 CHECK (quantite >= 0),
    seuil_alerte INTEGER NOT NULL DEFAULT 5 CHECK (seuil_alerte >= 0),
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produit_id) REFERENCES produit(id)
);

CREATE TABLE IF NOT EXISTS mouvement_stock (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER NOT NULL,
    utilisateur_id INTEGER NOT NULL,

    type_mouvement TEXT NOT NULL
        CHECK (type_mouvement IN ('ENTREE', 'SORTIE', 'AJUSTEMENT')),

    quantite INTEGER NOT NULL CHECK (quantite > 0),

    quantite_avant INTEGER NOT NULL CHECK (quantite_avant >= 0),
    quantite_apres INTEGER NOT NULL CHECK (quantite_apres >= 0),

    motif TEXT,

    date_mouvement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (produit_id) REFERENCES produit(id),
    FOREIGN KEY (utilisateur_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS password_resets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    user_id INTEGER,

    email_hash TEXT NOT NULL,

    token_hash TEXT UNIQUE,

    expires_at TEXT,

    used_at TEXT,

    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_password_resets_email_date
ON password_resets(email_hash, created_at);

CREATE INDEX IF NOT EXISTS idx_password_resets_token
ON password_resets(token_hash);

CREATE TABLE IF NOT EXISTS email_verifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    email TEXT NOT NULL,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    used_at TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_email_verifications_user
ON email_verifications(user_id);

CREATE INDEX IF NOT EXISTS idx_email_verifications_token
ON email_verifications(token_hash);

CREATE TABLE IF NOT EXISTS audit_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    actor_user_id INTEGER,
    actor_name TEXT,

    action TEXT NOT NULL,

    entity_name TEXT,
    entity_id INTEGER,

    description TEXT,

    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (actor_user_id)
        REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_audit_logs_actor
ON audit_logs(actor_user_id);

CREATE INDEX IF NOT EXISTS idx_audit_logs_action
ON audit_logs(action);

CREATE INDEX IF NOT EXISTS idx_audit_logs_date
ON audit_logs(created_at);

CREATE INDEX IF NOT EXISTS idx_audit_logs_entity
ON audit_logs(entity_name, entity_id);