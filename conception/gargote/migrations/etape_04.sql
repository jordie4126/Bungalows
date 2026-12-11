-- Étape 4 : les habitués (client facultatif sur la commande)
CREATE TABLE client (
    id_client INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom       VARCHAR(100) NOT NULL,
    telephone VARCHAR(20)               -- facultatif
);

INSERT INTO client (nom, telephone) VALUES ('Hery Andria', '034 00 000 01');
INSERT INTO client (nom, telephone) VALUES ('Voahangy Rakoto', NULL);

-- Clé étrangère NULLABLE : client de passage = pas de client
ALTER TABLE commande ADD COLUMN id_client INTEGER;
ALTER TABLE commande ADD CONSTRAINT fk_commande_client
    FOREIGN KEY (id_client) REFERENCES client (id_client);

UPDATE commande SET id_client = (SELECT id_client FROM client WHERE nom = 'Hery Andria')
 WHERE date_commande = TIMESTAMP '2026-10-12 12:05:00';
UPDATE commande SET id_client = (SELECT id_client FROM client WHERE nom = 'Voahangy Rakoto')
 WHERE date_commande = TIMESTAMP '2026-10-13 12:10:00';
-- les deux autres commandes restent à NULL (clients de passage)
