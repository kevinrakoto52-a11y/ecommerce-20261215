-- sql/schema.sql
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom) VALUES
    ('Men''s'),
    ('Women''s'),
    ('Kid''s');
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER NOT NULL CHECK (note >= 1 AND note <= 5),
    photo TEXT NOT NULL,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

-- Réinitialisation propre si nécessaire
DELETE FROM produit;
DELETE FROM categorie;
DELETE FROM sqlite_sequence WHERE name IN ('produit', 'categorie');

INSERT INTO categorie (nom) VALUES
    ('Men''s'),
    ('Women''s'),
    ('Kid''s');

-- Catégorie 1 : Men's
INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
    ('Classic Spring', 120.00, 'Veste légère pour la mi-saison.', 5, 'men-01.jpg', 1),
    ('Air Force 1 X', 90.00, 'Sneakers urbaines confortables.', 5, 'men-02.jpg', 1),
    ('Love Nana 20', 150.00, 'Ensemble casual moderne.', 5, 'men-03.jpg', 1),

    ('New Green Jacket', 75.00, 'Veste verte coupe droite.', 5, 'women-01.jpg', 2),
    ('Classic Dress', 45.00, 'Robe élégante du quotidien.', 5, 'women-02.jpg', 2),
    ('Spring Collection', 130.00, 'Tenue printanière polyvalente.', 5, 'women-03.jpg', 2),

    ('School Collection', 80.00, 'Tenue confortable pour l''école.', 5, 'kid-01.jpg', 3),
    ('Summer Cap', 12.00, 'Casquette légère pour le soleil.', 5, 'kid-02.jpg', 3),
    ('Classic Kid', 30.00, 'Haut simple et résistant.', 5, 'kid-03.jpg', 3);