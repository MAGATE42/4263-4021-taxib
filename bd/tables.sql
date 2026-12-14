-- TAX-E : tables de base (étape 1)
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS user (
    id                INTEGER PRIMARY KEY,
    nom               TEXT NOT NULL,
    prenom            TEXT NOT NULL,
    telephone         TEXT NOT NULL UNIQUE,
    email             TEXT UNIQUE,
    mot_de_passe      TEXT NOT NULL,
    role              TEXT NOT NULL DEFAULT 'user'   CHECK (role IN ('user', 'manager', 'admin')),
    statut            TEXT NOT NULL DEFAULT 'active' CHECK (statut IN ('active', 'inactive')),
    email_verified_at TEXT,
    created_at        TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        TEXT,
    deleted_at        TEXT
);

CREATE TABLE IF NOT EXISTS route (
    id            INTEGER PRIMARY KEY,
    ville_depart  TEXT NOT NULL,
    ville_arrivee TEXT NOT NULL,
    distance      REAL CHECK (distance IS NULL OR distance > 0),
    statut        TEXT NOT NULL DEFAULT 'active' CHECK (statut IN ('active', 'inactive')),
    deleted_at    TEXT,
    UNIQUE (ville_depart, ville_arrivee),
    CHECK (ville_depart <> ville_arrivee)
);

CREATE TABLE IF NOT EXISTS category (
    id          INTEGER PRIMARY KEY,
    nom         TEXT NOT NULL UNIQUE,
    description TEXT,
    statut      TEXT NOT NULL DEFAULT 'active' CHECK (statut IN ('active', 'inactive')),
    deleted_at  TEXT
);

CREATE TABLE IF NOT EXISTS vehicle (
    id              INTEGER PRIMARY KEY,
    immatriculation TEXT NOT NULL UNIQUE,
    modele          TEXT,
    capacite        INTEGER NOT NULL CHECK (capacite > 0),
    statut          TEXT NOT NULL DEFAULT 'active' CHECK (statut IN ('active', 'inactive')),
    deleted_at      TEXT
);

CREATE TABLE IF NOT EXISTS seat (
    id         INTEGER PRIMARY KEY,
    vehicle_id INTEGER NOT NULL REFERENCES vehicle (id),
    numero     TEXT NOT NULL,
    statut     TEXT NOT NULL DEFAULT 'active' CHECK (statut IN ('active', 'inactive')),
    UNIQUE (vehicle_id, numero)
);

CREATE TABLE IF NOT EXISTS trip (
    id           INTEGER PRIMARY KEY,
    route_id     INTEGER NOT NULL REFERENCES route (id),
    vehicle_id   INTEGER NOT NULL REFERENCES vehicle (id),
    category_id  INTEGER NOT NULL REFERENCES category (id),
    date_depart  TEXT NOT NULL,
    heure_depart TEXT NOT NULL,
    prix         REAL NOT NULL CHECK (prix > 0),
    statut       TEXT NOT NULL DEFAULT 'scheduled'
                 CHECK (statut IN ('scheduled', 'completed', 'cancelled', 'inactive')),
    UNIQUE (vehicle_id, date_depart, heure_depart)
);

CREATE INDEX IF NOT EXISTS idx_trip_recherche ON trip (route_id, date_depart);