-- Script SQL des exercices 4, 6 et 10 du TP7 (db.php exécute déjà l'essentiel automatiquement)
-- Utilisation : mysql -u root < setup.sql

-- Exercice 4 : création de la base de données (TP7 slide 11)
CREATE DATABASE IF NOT EXISTS db_persons;

-- Exercice 5 : liste des bases de données (TP7 slide 13)
SHOW DATABASES;

-- Exercice 6 : sélection de la base puis création de la table (TP7 slide 15)
USE db_persons;
CREATE TABLE IF NOT EXISTS person (id INT PRIMARY KEY,
                                   nom VARCHAR(20),
                                   prenom VARCHAR(20),
                                   points FLOAT);

-- Exercice 7 : liste des tables (TP7 slide 17)
SHOW TABLES;

-- Exercice 9 : structure de la table (TP7 slide 21)
DESCRIBE person;

-- Exercice 10 : CRUD (TP7 slide 23)
/* Insertion de lignes */
INSERT INTO person VALUES (1, "nom1", "prenom1", 5);
INSERT INTO person VALUES (2, "nom2", "prenom2", 10);
INSERT INTO person VALUES (3, "nom3", "prenom3", 15);

/* Sélection de toutes les colonnes */
SELECT * FROM person;

/* Sélection de 2 colonnes */
SELECT nom, prenom FROM person;

/* Modification de la colonne points pour la ligne qui a id=1 */
UPDATE person SET points = 18 WHERE id = 1;

/* Suppression de la ligne qui a id=2 */
DELETE FROM person WHERE id = 2;
