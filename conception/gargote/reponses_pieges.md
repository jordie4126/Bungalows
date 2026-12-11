# Réponses aux questions « Piège »

**Étape 1.** Le prix est un `INTEGER` : l'ariary n'a pas de centimes, et un entier évite les erreurs d'arrondi des
nombres décimaux/flottants. L'identifiant est une clé artificielle auto-générée (`id_plat`), car le nom d'un plat
peut changer (faute corrigée, renommage) alors qu'une clé primaire doit rester stable ; le nom reste `UNIQUE`.

**Étape 2.** Avec une colonne `categorie VARCHAR(50)`, rien n'empêche les variantes : « Boisson », « boisson »,
« Boissons » créent trois catégories différentes, et renommer une catégorie oblige à modifier toutes les lignes
concernées. On ne peut pas non plus avoir de catégorie sans plat (ex. « Entrée » avant d'avoir des plats). La table
`CATEGORIE` + clé étrangère garantit une seule valeur par catégorie et un renommage en un seul UPDATE.

**Étape 3.** La quantité va dans la table d'association `LIGNE_COMMANDE` : elle dépend du couple (commande, plat),
pas de la commande seule ni du plat seul.

**Étape 4.** Non, la clé étrangère `id_client` est facultative (NULL) : un client de passage n'a pas de client
associé. Il faut un `LEFT JOIN` depuis `COMMANDE` ; un `INNER JOIN` ferait disparaître les commandes sans client.

**Étape 5.** Une table de la salle est un objet physique permanent (8 tables, réutilisées chaque jour), alors qu'une
commande est un événement daté : une même table sert à de nombreuses commandes (relation 1-N), d'où une clé
étrangère facultative dans `COMMANDE` (NULL pour un plat à emporter). `TABLE` est un mot réservé du langage SQL
(`CREATE TABLE`, `ALTER TABLE`) : l'utiliser comme nom d'objet provoque une erreur de syntaxe ; on choisit donc
`table_salle`.

---
# Niveau 2

**Étape 6 – montant_paye.** Une seule colonne `montant_paye` dans `COMMANDE` ne peut pas représenter un paiement
fractionné : on perdrait le mode de chaque part (espèces / MVola), la référence de transaction et la date de chaque
paiement. Elle serait aussi une valeur calculée à maintenir à la main, donc source d'incohérences.

**Étape 6 – mode de paiement : CHECK ou table de référence ?** Le `CHECK (mode IN ('Espèces','MVola',…))` est
simple et évite une jointure, mais ajouter un opérateur oblige à modifier le schéma (DDL), et on ne peut pas
associer d'attribut au mode (libellé affiché, actif/inactif…). La table de référence `MODE_PAIEMENT` demande une
jointure en plus, mais ajouter un mode est un simple `INSERT` et la clé étrangère garantit la cohérence : c'est le
choix retenu, car Rado peut accepter de nouveaux moyens de paiement.

**Étape 7 – constat.** Après l'augmentation, la commande 1 passe de 15 000 à 16 000 Ar : l'ancienne facture a
changé rétroactivement (et elle apparaît même comme non soldée, 15 000 payés sur 16 000). La cause : le prix est
lu dans `PLAT` au moment du calcul, au lieu d'être figé dans la commande.

**Étape 7 – correction.** Ajout de `prix_unitaire` dans `LIGNE_COMMANDE` (le prix du jour de la commande est
recopié : redondance voulue, c'est une photo du prix au moment de la vente). Bonus : `PRIX_PLAT(id_plat, date_debut,
prix)` conserve l'historique ; `PLAT.prix` reste le prix actuel.
