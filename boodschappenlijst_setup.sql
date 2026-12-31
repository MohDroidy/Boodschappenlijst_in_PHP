-- Boodschappenlijst: database, tabel en voorbeeldproducten
-- Uitvoeren in HeidiSQL terwijl je verbonden bent met MySQL/MariaDB.

CREATE DATABASE IF NOT EXISTS boodschappenlijst
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE boodschappenlijst;

CREATE TABLE IF NOT EXISTS groceries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

-- Voeg de voorbeeldproducten alleen toe als ze nog niet bestaan.
INSERT INTO groceries (name, quantity, price)
SELECT 'Koekjes', 4, 1.20
WHERE NOT EXISTS (
    SELECT 1 FROM groceries WHERE name = 'Koekjes'
);

INSERT INTO groceries (name, quantity, price)
SELECT 'Broccoli', 2, 0.99
WHERE NOT EXISTS (
    SELECT 1 FROM groceries WHERE name = 'Broccoli'
);

INSERT INTO groceries (name, quantity, price)
SELECT 'Rijst', 1, 1.00
WHERE NOT EXISTS (
    SELECT 1 FROM groceries WHERE name = 'Rijst'
);
