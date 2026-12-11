-- NB : ce fichier est à lancer une fois toutes les migrations passées (schéma final).
-- Les montants utilisent ligne_commande.prix_unitaire (ajouté à l'étape 7) ; avant l'étape 7,
-- la même requête s'écrivait avec plat.prix (voir 7a).

-- Étape 1 : plats du plus cher au moins cher
SELECT nom, prix FROM plat ORDER BY prix DESC;

-- Étape 2 : nombre de plats par catégorie (y compris les catégories vides)
SELECT cat.libelle, COUNT(p.id_plat) AS nb_plats
FROM categorie cat
LEFT JOIN plat p ON p.id_categorie = cat.id_categorie
GROUP BY cat.id_categorie, cat.libelle
ORDER BY cat.libelle;

-- Étape 3 : montant total de chaque commande
SELECT c.id_commande, c.date_commande, SUM(lc.quantite * lc.prix_unitaire) AS total
FROM commande c
JOIN ligne_commande lc ON lc.id_commande = c.id_commande
GROUP BY c.id_commande, c.date_commande
ORDER BY c.id_commande;

-- Étape 4 : commandes avec le nom du client ("client de passage" si absent)
SELECT c.id_commande, c.date_commande,
       COALESCE(cl.nom, 'client de passage') AS client
FROM commande c
LEFT JOIN client cl ON cl.id_client = c.id_client
ORDER BY c.id_commande;

-- Étape 5 : nombre de commandes et chiffre d'affaires par serveur
SELECT s.nom,
       COUNT(DISTINCT c.id_commande)                  AS nb_commandes,
       COALESCE(SUM(lc.quantite * lc.prix_unitaire), 0) AS chiffre_affaires
FROM serveur s
LEFT JOIN commande c        ON c.id_serveur = s.id_serveur
LEFT JOIN ligne_commande lc ON lc.id_commande = c.id_commande
GROUP BY s.id_serveur, s.nom
ORDER BY s.nom;

