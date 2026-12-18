# Plan de réalisation du TP — Bungalows de Nosy Be

**Projet :** Flight PHP + SQLite  
**Organisation :** binôme, deux dépôts personnels sur le même dépôt Git public  
**Objectif :** réaliser les niveaux 1 à 3, documenter le travail dans les journaux, puis traiter les bonus si le temps le permet.

## 1. Résultat attendu

Livrer une application permettant de :

- contrôler une demande de séjour ;
- calculer un devis précis avec saisons, week-end, remises, taxe et acompte ;
- enregistrer une réservation confirmée ;
- annuler une réservation avec pénalité et remboursement ;
- empêcher deux clients de réserver simultanément le même bungalow pour les mêmes nuits ;
- conserver les journaux individuels, les tests et les réponses aux questions.

## 2. Organisation du binôme

Compléter ces noms avant de commencer :

| Personne | Nom, prénom | Numéro étudiant | Compte Git |
|---|---|---|---|
| A | À compléter | À compléter | À compléter |
| B | À compléter | À compléter | À compléter |

Répartition imposée par le sujet :

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation R1, R3 et R4 | Disponibilité R2 |
| 2 | Saisons, week-end et séjour minimal R5 à R7 | Remises, fidélité, taxe et acompte R8 à R12 |
| 3 | Annulation R13 et R14 | Réservation et transaction R9 et R15 |

Avant chaque niveau :

1. écrire ensemble les noms des méthodes et leur signature ;
2. créer une branche ou convenir d'une méthode de fusion claire ;
3. ajouter puis relire le code de l'autre avant de passer au niveau suivant ;
4. faire au moins un commit par tâche ;
5. fermer le niveau avec une étiquette Git `niveau-1`, `niveau-2` ou `niveau-3`.

## 3. Préparation du dépôt

- Créer un dépôt public GitHub ou GitLab.com sans fichier d'initialisation.
- Ajouter le second membre avec les droits d'écriture.
- Dans le dossier du projet : `git init`, `git add .`, puis un premier commit `Projet de départ`.
- Ajouter `origin`, pousser la branche `main` et vérifier le dépôt en navigation privée.
- Chaque personne travaille avec son compte Git personnel.
- Pousser régulièrement le code : `git push` après chaque commit.
- Pousser les étiquettes : `git push --tags`.
- Ne jamais publier de mot de passe, clé ou donnée personnelle réelle.

À exécuter depuis `kit-etudiant-bungalows/bungalows-nosy-be` :

```bash
composer install
php -S localhost:8000 -t public
```

## 4. Fichiers déjà présents

| Fichier | Rôle actuel |
|---|---|
| `public/index.php` | Route `GET /` et fonctions utiles à compléter |
| `app/views/accueil.php` | Formulaire, résultat, devis et liste des réservations |
| `src/Base.php` | Connexion SQLite et initialisation de la base |
| `src/Dates.php` | Lecture des dates, écarts, ajouts et liste des nuits |
| `schema.sql` | Schéma SQLite des bungalows, fermetures et réservations |
| `seed.sql` | Données de démonstration |
| `NOTES.md` | Tableau de répartition, architecture, cas limites et réponses |
| `journal/modele-journal.md` | Modèle du journal individuel |
| `journal/modele-journal-ia.md` | Modèle du journal individuel d'utilisation de l'IA |

Pour repartir d'une base vide : supprimer `data/bungalows.sqlite`, puis recharger la page.

## 5. Architecture à réaliser

Ajouter les classes nécessaires dans `src/`, avec l'espace de noms `Bungalows`.

Une organisation possible :

| Classe | Responsabilité |
|---|---|
| `DemandeValidation` | Valider les dates, la durée, les adultes, les enfants et la capacité |
| `Disponibilite` | Vérifier les réservations confirmées et les fermetures avec une requête SQL |
| `Tarification` | Calculer les saisons, le week-end, les nuits, les remises, la taxe et l'acompte |
| `ReservationService` | Valider, calculer puis enregistrer dans une transaction |
| `AnnulationService` | Contrôler l'annulation et calculer pénalité, remboursement et reste dû |

Gardez les routes courtes. Les règles métier doivent être dans les classes de `src/`, pas dans `public/index.php`.

## 6. Niveau 1 — Disponibilité et validation

### Travaux de Personne A — R1, R3 et R4

- Vérifier que les deux dates sont réelles au format `AAAA-MM-JJ`.
- Refuser une arrivée dans le passé, sauf si elle est égale à la date du jour simulée.
- Refuser un départ inférieur ou égal à l'arrivée.
- Si une date est invalide, afficher uniquement ce refus.
- Calculer la capacité avec `adultes + ceil(enfants / 2)`.
- Refuser un séjour de plus de 30 nuits.
- Exiger au moins un adulte.
- Afficher ensemble les erreurs cumulables de durée, adulte et capacité.
- Vérifier que le numéro du bungalow existe.

### Travaux de Personne B — R2

- Ajouter la route `POST /devis`.
- Ajouter une logique de disponibilité qui utilise une seule requête SQL comptant les conflits.
- Paramétrer toutes les valeurs SQL avec des variables liées.
- Compter uniquement les réservations ayant le statut `CONFIRMEE`.
- Comptabiliser aussi les périodes de fermeture du bungalow.
- Considérer qu'une demande `[arrivée, départ[` chevauche une réservation ou fermeture si :
  `demande.arrivee < periode.fin AND demande.depart > periode.debut`.
- Permettre d'exclure une réservation précise, afin de préparer une modification ultérieure.
- Ne contrôler le séjour minimal et l'indisponibilité que si les données de base sont valides.
- Afficher les deux refus possibles ensemble.

### Résultats à produire

- L'entrée est refusée avec des textes clairs si nécessaire.
- Une demande valide affiche « demande acceptable » au niveau 1.
- Les trois formulaires HTTP doivent transmettre tous les champs nécessaires.

### Jeux d'essai obligatoires

Tester au moins :

- Ylang, 10 → 13 février, 2 adultes / 1 enfant : refus capacité ;
- Vanille, 10 → 13 février, 2 adultes / 4 enfants : accepté ;
- Vanille, 2 adultes / 5 enfants : refus capacité ;
- 0 adulte / 1 enfant : refus adulte ;
- 30 février : date invalide avec une requête `curl` ;
- départ égal à l'arrivée : refus ;
- plus de 30 nuits : refus ;
- arrivée dans le passé : refus ;
- Ylang, 14 → 16 janvier : occupé ;
- Ylang, 13 → 15 janvier : occupé ;
- Ylang, 16 → 18 janvier : accepté ;
- Vanille, 2 → 4 mars : fermé ;
- Vanille, 27 février → 1er mars : accepté ;
- Vanille, 8 → 10 mars : accepté.

### Réponses à compléter dans `NOTES.md`

1. Le chevauchement couvre-t-il les quatre cas du tableau ? Répondre par la condition unique avec deux comparaisons.
2. Pourquoi accepter une arrivée le jour du départ ? Donner un exemple réel.

## 7. Niveau 2 — Tarification

### Convention commune

La date du jour doit être passée en paramètre à toutes les méthodes de règle. Aucun `date()` caché dans les calculs métier.

Ne jamais utiliser de virgule dans les calculs d'argent. Pour arrondir en entiers :

```php
intdiv($valeur * $pourcentage + intdiv($diviseur, 2), $diviseur)
```

### Travaux de Personne A — R5 à R7

- Écrire la méthode qui donne la saison de chaque nuit.
- Haute saison : du 15 juillet au 15 septembre et du 15 décembre au 5 janvier.
- Moyenne : du 1er mai au 14 juillet et du 16 septembre au 30 novembre.
- Basse : du 6 janvier au 30 avril et du 1er au 14 décembre.
- Appliquer les bornes incluses sur les dates écrites `AAAA-MM-JJ`.
- Majorer les nuits tombant vendredi ou samedi de 20 %.
- Calculer : `prix = base * saison * week-end / 10 000`, arrondi à l'ariary.
- Construire la liste nuit par nuit pour la vue.
- Appliquer le séjour minimal :
  - 5 nuits si une nuit tombe du 24 décembre au 1er janvier inclus ;
  - sinon 3 nuits si une nuit est de haute saison ;
  - sinon 1 nuit.
- Afficher ce refus avec les autres erreurs de niveau 1 uniquement lorsqu'elles s'appliquent.

### Travaux de Personne B — R8 à R12

- Calculer le sous-total comme somme des prix des nuits.
- Appliquer 10 % de remise pour 7 à 13 nuits.
- Appliquer 15 % pour 14 nuits ou plus.
- Compter les séjours terminés du client normalisé en minuscules, sans espaces extérieurs.
- Un séjour terminé est confirmé et son départ est inférieur ou égal à la date du jour.
- Appliquer 5 % à partir de 2 séjours terminés.
- Appliquer 8 % à partir de 5 séjours terminés.
- Ne pas appliquer la fidélité si au moins une nuit est de haute saison.
- Ne pas cumuler les remises : garder le pourcentage le plus élevé.
- En cas d'égalité, garder la remise de longue durée.
- Arrondir la remise en ariary avec des entiers.
- Calculer la taxe : 2 000 Ar × adultes × nuits, limitées aux 7 premières nuits.
- Calculer l'acompte à 30 % du net.
- Arrondir l'acompte au millier supérieur.
- Ne jamais dépasser le net.
- Exiger le net entier si l'arrivée est strictement dans moins de 7 jours.
- Dans la vue, afficher nombre de nuits, sous-total, remise, net, taxe, total, acompte et détail nuit par nuit.

### Jeux d'essai obligatoires

Utiliser 2026-12-18 sauf indication contraire :

| Cas | Résultat attendu |
|---|---|
| A | 3 nuits, sous-total 612 000, net 612 000, taxe 12 000, acompte 184 000 |
| B | 7 nuits, sous-total 1 332 000, remise 10 %, net 1 198 800, taxe 28 000, acompte 360 000 |
| C | Même résultat que B avec Faly, remise 10 % conservée |
| D | Faly, 5 nuits, remise fidélité 8 %, net 861 120, taxe 30 000, acompte 259 000 |
| D2 | Rakoto, 5 nuits, remise fidélité 5 %, net 889 200, taxe 20 000, acompte 267 000 |
| E | Haute saison, pas de remise fidélité, net 1 350 000, taxe 20 000, acompte 405 000 |
| F | 14 nuits, remise 15 %, net 3 145 000, taxe 28 000, acompte 944 000 |
| G | Date du jour 2027-02-26, acompte égal au net 2 340 000 |
| H | Haute saison de Noël, 6 nuits, aucune remise, acompte 519 000 |

Tester aussi les séjours minimaux de 24 → 27 décembre, 14 → 16 juillet et 20 → 23 décembre.

### Réponses à compléter

- Expliquer la différence entre une remise écartée parce qu'elle ne se cumule pas et une remise qui n'est pas applicable.
- Expliquer pourquoi la taxe de l'exemple F vaut 28 000 Ar pour 14 nuits.

## 8. Niveau 3 — Annulation et réservation sûre

### Travaux de Personne A — R13 et R14

- Ajouter `POST /annuler/@id`.
- Rechercher la réservation par son identifiant.
- Refuser une réservation inconnue.
- Refuser une réservation déjà annulée.
- Refuser une annulation à la date du départ ou après.
- Déterminer si la nuit d'arrivée est de haute saison.
- Doubler les seuils en cas de séjour arrivant en haute saison.
- Appliquer les paliers :
  - 0 % si la date est suffisamment éloignée ;
  - 30 % entre 7 et 13 jours, ou 14 et 27 jours en haute saison ;
  - 70 % entre 2 et 6 jours, ou 4 et 13 jours en haute saison ;
  - 100 % sinon ou si l'arrivée est dépassée.
- Arrondir la pénalité avec des entiers.
- Calculer remboursement = maximum entre 0 et versé moins pénalité.
- Calculer reste dû = maximum entre 0 et pénalité moins versé.
- Faire une annulation logique : garder la ligne, changer le statut en `ANNULEE`, enregistrer la pénalité, le remboursement et la date d'annulation.

Construire dans `NOTES.md` une table de décision avec une ligne par palier et les deux saisons.

### Travaux de Personne B — R9, R15

- Ajouter `POST /reserver`.
- Refaire tous les contrôles du niveau 1 et le séjour minimal.
- Recalculer complètement le devis : ne pas accepter les montants d'un formulaire caché.
- Enregistrer `net`, `taxe` et `acompte` dans la colonne `verse`.
- Démarrer `BEGIN IMMEDIATE` avant toute vérification de disponibilité.
- Vérifier la disponibilité puis insérer dans la même transaction.
- Faire `COMMIT` en cas de succès.
- Faire `ROLLBACK` en cas d'erreur ou d'exception.
- Garantir le `ROLLBACK` dans tous les cas, même si une vérification lève une exception.
- Après annulation, rendre la même période disponible.
- Refuser une seconde réservation consécutive sur le même séjour.

### Script de preuve de concurrence

Créer `concurrence.php` à la racine du projet.

Le script doit ouvrir deux connexions SQLite sur `data/bungalows.sqlite` et démontrer :

1. une vérification suivie d'une insertion sans verrou autorise une double réservation ;
2. la méthode protégée refuse la seconde demande pendant ou après la réservation verrouillée.

La démonstration peut être séquentielle avec temporisation ou fonction de rappel, sans écrire de secrets dans le dépôt.

### Jeux d'annulation obligatoires

Repartir d'une base neuve pour chaque scénario.

- Rakoto, annulation 14 jours avant : pénalité 0, remboursement 137 000.
- Rakoto, 7 jours avant : pénalité 136 800, remboursement 200.
- Rakoto, 5 jours avant : pénalité 319 200, reste dû 182 200.
- Réservation Vanille du 10 au 15 août : vérifier les pénalités à 28, 13, 4 et 3 jours avant.
- Refuser une réservation déjà annulée.
- Refuser une annulation à la date du départ ou après.
- Vérifier qu'une réservation annulée ne bloque plus.
- Vérifier qu'une réservation annulée ou future ne compte pas comme séjour terminé.

### Réponses à compléter

- Expliquer pourquoi une annulation 13 jours avant une arrivée du 14 juillet est différente d'une arrivée du 15 juillet.
- Citer deux informations perdues par une suppression SQL `DELETE`.
- Dessiner la séquence permettant à deux clients de croiser vérification et insertion.
- Expliquer comment `BEGIN IMMEDIATE` empêche cette course.

## 9. Tests fonctionnels à effectuer

Avant chaque livraison intermédiaire :

- Tester toutes les lignes du niveau 1.
- Tester tous les cas A à H du niveau 2.
- Tester les cinq tests d'annulation Rakoto et Vanille.
- Tester les refus d'annulation.
- Tester la création puis l'annulation puis la recréation d'un séjour.
- Supprimer la base et vérifier la restauration automatique avec `schema.sql` et `seed.sql`.
- Vérifier le passage des formulaires sans montants cachés modifiables.
- Vérifier que les règles utilisent bien les dates du formulaire.
- Vérifier qu'une exception provoque systématiquement un `ROLLBACK`.
- Vérifier qu'aucun fichier sensible n'est publié.

## 10. Journaux obligatoires

Copier les deux modèles pour chaque membre :

- `journal/journal-ETU<numero>.md` ;
- `journal/journal-ia-ETU<numero>.md`.

Dans le journal de bord :

- noter au moins un commit par tâche ;
- noter date, heure, niveau, tâche, hash complet raccourci à 7 caractères, jeu d'essai et remarque ;
- remplir les relectures croisées à la fin de chaque niveau ;
- noter les étiquettes posées.

Dans le journal IA :

- déclarer chaque échange ayant influencé le code, les tests, les notes ou les réponses ;
- indiquer l'outil, la demande, la réponse gardée/modifiée/rejetée, les modifications personnelles, la vérification et le hash du commit ;
- compléter le bilan personnel et la déclaration finale.

Message de commit recommandé : court, en français, à l'infinitif ou au nom, par exemple `Ajout du contrôle de capacité`.

## 11. Questions obligatoires à rédiger dans `NOTES.md`

- Question 1 : condition unique pour le chevauchement.
- Question 2 : arrivée le jour d'un départ.
- Question 3 : différence entre remise non cumulable et remise non applicable.
- Question 4 : taxe de 28 000 Ar sur 14 nuits.
- Question 5 : différence de pénalité aux seuils de haute saison.
- Question 6 : pourquoi ne pas supprimer une annulation.
- Question 7 : course entre vérification et insertion, et rôle de `BEGIN IMMEDIATE`.

## 12. Bonus

### Bonus A — prochaine arrivée libre

- Chercher la première date d'arrivée libre pour un bungalow, un nombre de nuits et une date de début.
- Parcourir au maximum un horizon d'un an.
- Afficher « aucune » si aucune période n'est trouvée.
- L'afficher dans la page.

### Bonus B — déclencheur SQL

- Créer `bonus-declencheur.sql`.
- Refuser toute insertion `CONFIRMEE` qui chevauche une autre réservation confirmée.
- Renvoyer explicitement `CHEVAUCHEMENT`.
- Montrer le résultat avec deux `INSERT` directs.
- Répondre : le déclencheur rend-il `BEGIN IMMEDIATE` inutile ? Argumenter.

## 13. Ordre conseillé de livraison

1. Initialiser Git, le dépôt public et les journaux.
2. Compléter le tableau de répartition dans `NOTES.md`.
3. Faire le niveau 1, tester tous les cas, relire, étiqueter et pousser.
4. Faire le niveau 2, tester A à H, relire, étiqueter et pousser.
5. Construire la table d'annulation dans `NOTES.md`.
6. Faire le niveau 3, tester les réservations et annulations, relire, étiqueter et pousser.
7. Écrire le script de concurrence et vérifications finales.
8. Compléter les deux journaux, les réponses aux questions et le bilan IA.
9. Traiter les bonus.
10. Vérifier que tout est visible dans le dépôt public.
