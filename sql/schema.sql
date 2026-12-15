CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('T-shirt homme 1', 25000, 'T-shirt en coton', 4, 'men-01.jpg', 1),
('T-shirt homme 2', 30000, 'Coupe droite', 5, 'men-02.jpg', 1),
('Veste homme', 80000, 'Veste légère', 3, 'men-03.jpg', 1),
('Robe femme 1', 45000, 'Robe d''été', 5, 'women-01.jpg', 2),
('Robe femme 2', 50000, 'Robe longue', 4, 'women-02.jpg', 2),
('Sac femme', 60000, 'Sac à main', 4, 'women-03.jpg', 2),
('T-shirt enfant 1', 15000, 'T-shirt enfant', 4, 'kid-01.jpg', 3),
('T-shirt enfant 2', 17000, 'T-shirt enfant', 5, 'kid-02.jpg', 3),
('Short enfant', 20000, 'Short en coton', 3, 'kid-03.jpg', 3);
