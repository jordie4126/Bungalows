-- Étape 5 : serveurs et tables de la salle
CREATE TABLE serveur (
    id_serveur INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom        VARCHAR(100) NOT NULL
);

-- "table" est un mot réservé SQL : on nomme la table table_salle
CREATE TABLE table_salle (
    id_table INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    numero   INTEGER NOT NULL UNIQUE
);

INSERT INTO serveur (nom) VALUES ('Njaka Rakoto');
INSERT INTO serveur (nom) VALUES ('Lalao Rasoa');
INSERT INTO table_salle (numero) VALUES (1);
INSERT INTO table_salle (numero) VALUES (2);
INSERT INTO table_salle (numero) VALUES (3);
INSERT INTO table_salle (numero) VALUES (4);
INSERT INTO table_salle (numero) VALUES (5);
INSERT INTO table_salle (numero) VALUES (6);
INSERT INTO table_salle (numero) VALUES (7);
INSERT INTO table_salle (numero) VALUES (8);

-- serveur : obligatoire (migration en 3 temps) ; table : facultative (plats à emporter)
ALTER TABLE commande ADD COLUMN id_serveur INTEGER;
ALTER TABLE commande ADD COLUMN id_table INTEGER;

UPDATE commande SET id_serveur = (SELECT id_serveur FROM serveur WHERE nom = 'Njaka Rakoto'),
                    id_table   = (SELECT id_table FROM table_salle WHERE numero = 3)
 WHERE date_commande = TIMESTAMP '2026-10-12 12:05:00';
UPDATE commande SET id_serveur = (SELECT id_serveur FROM serveur WHERE nom = 'Lalao Rasoa'),
                    id_table   = (SELECT id_table FROM table_salle WHERE numero = 5)
 WHERE date_commande = TIMESTAMP '2026-10-12 12:20:00';
UPDATE commande SET id_serveur = (SELECT id_serveur FROM serveur WHERE nom = 'Lalao Rasoa')
 WHERE date_commande = TIMESTAMP '2026-10-13 12:10:00';      -- à emporter : id_table reste NULL
UPDATE commande SET id_serveur = (SELECT id_serveur FROM serveur WHERE nom = 'Njaka Rakoto'),
                    id_table   = (SELECT id_table FROM table_salle WHERE numero = 6)
 WHERE date_commande = TIMESTAMP '2026-10-13 12:40:00';

ALTER TABLE commande ALTER COLUMN id_serveur SET NOT NULL;   -- Oracle : MODIFY (id_serveur NOT NULL)
ALTER TABLE commande ADD CONSTRAINT fk_commande_serveur
    FOREIGN KEY (id_serveur) REFERENCES serveur (id_serveur);
ALTER TABLE commande ADD CONSTRAINT fk_commande_table
    FOREIGN KEY (id_table) REFERENCES table_salle (id_table);
