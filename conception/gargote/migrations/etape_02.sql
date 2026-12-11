\-- Étape 2 : les catégories (la table plat contient déjà des données)
CREATE TABLE categorie (
    id_categorie INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    libelle      VARCHAR(50) NOT NULL UNIQUE
);

INSERT INTO categorie (libelle) VALUES ('Plat malagasy');
INSERT INTO categorie (libelle) VALUES ('Plat chinois');
INSERT INTO categorie (libelle) VALUES ('Soupe');
INSERT INTO categorie (libelle) VALUES ('Dessert et goûter');
INSERT INTO categorie (libelle) VALUES ('Boisson');
INSERT INTO categorie (libelle) VALUES ('Entrée');   -- catégorie sans plat (pour tester le LEFT JOIN)

-- 1) colonne facultative d'abord (les lignes existantes n'ont pas de valeur)
ALTER TABLE plat ADD COLUMN id_categorie INTEGER;

-- 2) on remplit les plats existants
UPDATE plat SET id_categorie = (SELECT id_categorie FROM categorie WHERE libelle = 'Plat malagasy')
 WHERE nom IN ('Romazava', 'Ravitoto sy henakisoa', 'Akoho sy voanio');
UPDATE plat SET id_categorie = (SELECT id_categorie FROM categorie WHERE libelle = 'Plat chinois')
 WHERE nom = 'Mi sao';
UPDATE plat SET id_categorie = (SELECT id_categorie FROM categorie WHERE libelle = 'Soupe')
 WHERE nom = 'Soupe chinoise';
UPDATE plat SET id_categorie = (SELECT id_categorie FROM categorie WHERE libelle = 'Dessert et goûter')
 WHERE nom = 'Mofo gasy (les 4)';
UPDATE plat SET id_categorie = (SELECT id_categorie FROM categorie WHERE libelle = 'Boisson')
 WHERE nom = 'Ranon''ampango';

-- 3) on rend la catégorie obligatoire et on ajoute la clé étrangère
ALTER TABLE plat ALTER COLUMN id_categorie SET NOT NULL;   -- Oracle : MODIFY (id_categorie NOT NULL)
ALTER TABLE plat ADD CONSTRAINT fk_plat_categorie
    FOREIGN KEY (id_categorie) REFERENCES categorie (id_categorie);
