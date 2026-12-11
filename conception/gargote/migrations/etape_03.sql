-- Étape 3 : les commandes (association plat <-> commande avec quantité)
CREATE TABLE commande (
    id_commande   INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    date_commande TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE ligne_commande (
    id_commande INTEGER NOT NULL REFERENCES commande (id_commande),
    id_plat     INTEGER NOT NULL REFERENCES plat (id_plat),
    quantite    INTEGER NOT NULL CHECK (quantite > 0),
    PRIMARY KEY (id_commande, id_plat)
);

INSERT INTO commande (date_commande) VALUES (TIMESTAMP '2026-10-12 12:05:00');
INSERT INTO commande (date_commande) VALUES (TIMESTAMP '2026-10-12 12:20:00');
INSERT INTO commande (date_commande) VALUES (TIMESTAMP '2026-10-13 12:10:00');
INSERT INTO commande (date_commande) VALUES (TIMESTAMP '2026-10-13 12:40:00');

-- Commande du 12/10 12:05 : 2 Romazava + 2 Ranon'ampango
INSERT INTO ligne_commande (id_commande, id_plat, quantite)
SELECT c.id_commande, p.id_plat, 2 FROM commande c, plat p
 WHERE c.date_commande = TIMESTAMP '2026-10-12 12:05:00' AND p.nom IN ('Romazava', 'Ranon''ampango');
-- Commande du 12/10 12:20 : Mi sao + Soupe chinoise + Ranon'ampango
INSERT INTO ligne_commande (id_commande, id_plat, quantite)
SELECT c.id_commande, p.id_plat, 1 FROM commande c, plat p
 WHERE c.date_commande = TIMESTAMP '2026-10-12 12:20:00' AND p.nom IN ('Mi sao', 'Soupe chinoise', 'Ranon''ampango');
-- Commande du 13/10 12:10 : Akoho sy voanio + Mofo gasy
INSERT INTO ligne_commande (id_commande, id_plat, quantite)
SELECT c.id_commande, p.id_plat, 1 FROM commande c, plat p
 WHERE c.date_commande = TIMESTAMP '2026-10-13 12:10:00' AND p.nom IN ('Akoho sy voanio', 'Mofo gasy (les 4)');
-- Commande du 13/10 12:40 : Ravitoto sy henakisoa + Ranon'ampango
INSERT INTO ligne_commande (id_commande, id_plat, quantite)
SELECT c.id_commande, p.id_plat, 1 FROM commande c, plat p
 WHERE c.date_commande = TIMESTAMP '2026-10-13 12:40:00' AND p.nom IN ('Ravitoto sy henakisoa', 'Ranon''ampango');
