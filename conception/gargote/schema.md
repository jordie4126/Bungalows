# Schéma relationnel – la gargote de Rado

Notation : **clé primaire** en gras, `#` clé étrangère, `?` attribut facultatif.

## Étape 1
- **PLAT**(**id_plat**, nom, prix) (nouveau)

## Étape 2
- **CATEGORIE**(**id_categorie**, libelle) (nouveau)
- **PLAT**(**id_plat**, nom, prix, #id_categorie) (modifié)

## Étape 3
- **CATEGORIE**(**id_categorie**, libelle)
- **PLAT**(**id_plat**, nom, prix, #id_categorie)
- **COMMANDE**(**id_commande**, date_commande) (nouveau)
- **LIGNE_COMMANDE**(**#id_commande**, **#id_plat**, quantite) (nouveau)

## Étape 4
- **CATEGORIE**(**id_categorie**, libelle)
- **PLAT**(**id_plat**, nom, prix, #id_categorie)
- **CLIENT**(**id_client**, nom, telephone?) (nouveau)
- **COMMANDE**(**id_commande**, date_commande, #id_client?) (modifié)
- **LIGNE_COMMANDE**(**#id_commande**, **#id_plat**, quantite)

## Étape 5 (schéma courant)
- **CATEGORIE**(**id_categorie**, libelle)
- **PLAT**(**id_plat**, nom, prix, #id_categorie)
- **CLIENT**(**id_client**, nom, telephone?)
- **SERVEUR**(**id_serveur**, nom) (nouveau)
- **TABLE_SALLE**(**id_table**, numero) (nouveau)
- **COMMANDE**(**id_commande**, date_commande, #id_client?, #id_serveur, #id_table?) (modifié)
- **LIGNE_COMMANDE**(**#id_commande**, **#id_plat**, quantite)

## Étape 6
- **CATEGORIE**(**id_categorie**, libelle)
- **PLAT**(**id_plat**, nom, prix, #id_categorie)
- **CLIENT**(**id_client**, nom, telephone?)
- **SERVEUR**(**id_serveur**, nom)
- **TABLE_SALLE**(**id_table**, numero)
- **COMMANDE**(**id_commande**, date_commande, #id_client?, #id_serveur, #id_table?)
- **LIGNE_COMMANDE**(**#id_commande**, **#id_plat**, quantite)
- **MODE_PAIEMENT**(**id_mode**, libelle) (nouveau)
- **PAIEMENT**(**id_paiement**, #id_commande, #id_mode, montant, reference?, date_paiement) (nouveau)

## Étape 7 (schéma courant)
- **CATEGORIE**(**id_categorie**, libelle)
- **PLAT**(**id_plat**, nom, prix, #id_categorie) — `prix` = prix actuel
- **PRIX_PLAT**(**#id_plat**, **date_debut**, prix) (nouveau)
- **CLIENT**(**id_client**, nom, telephone?)
- **SERVEUR**(**id_serveur**, nom)
- **TABLE_SALLE**(**id_table**, numero)
- **COMMANDE**(**id_commande**, date_commande, #id_client?, #id_serveur, #id_table?)
- **LIGNE_COMMANDE**(**#id_commande**, **#id_plat**, quantite, prix_unitaire) (modifié)
- **MODE_PAIEMENT**(**id_mode**, libelle)
- **PAIEMENT**(**id_paiement**, #id_commande, #id_mode, montant, reference?, date_paiement)
