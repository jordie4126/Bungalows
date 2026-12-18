# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

- `DemandeValidation` : valide les dates, l'arrivée dans le passé, la durée, les adultes, les enfants et la capacité du bungalow.
- `Disponibilite` : compte en une requête les conflits confirmés et les fermetures du bungalow avec des paramètres liés.
- `Tarification` : calcule saison, tarif de chaque nuit, séjour minimal, remises, taxe et acompte sans calcul monétaire flottant.

## Répartition du niveau 1

| Niveau | Personne A — R1, R3, R4 | Personne B — R2 |
|---|---|---|
| 1 | `DemandeValidation`, validation des demandes | Route `POST /devis` et `Disponibilite` |

## Cas limites repérés (niveau 1)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | `30/02/2027` | Une date invalide produit uniquement le refus de date | Requête `curl` |
| 2 | R1 | Départ égal à l'arrivée | Refus `départ strictement après` | Requête `curl` |
| 3 | R4 | Séjour de 31 nuits | Refus `plus de 30 nuits` | Requête `curl` |
| 4 | R3/R4 | 0 adulte et 5 enfants | Les refus adulte et capacité sont cumulables | Requête `curl` |
| 5 | R2 | Arrivée le jour de la fin d'une période | Aucun chevauchement avec bornes `[arrivée, départ[` | Requête `curl` |

## Réponses aux questions

1. La condition unique est `demande.arrivee < periode.fin AND demande.depart > periode.debut`. Elle couvre les chevauchements par début/fin, contenu, recouvrement et périodes identiques.
2. Une arrivée le jour du départ est possible en gestion hôtelière : si un séjour finit le matin, le bungalow peut être nettoyé et loué à nouveau l'après-midi suivant. Les bornes ouvertes à la fin évitent un faux chevauchement.

## Niveau 2 — Tarification

`Tarification::calculerDevis()` prend la connexion, le prix de base, les dates, le nombre d'adultes, l'adresse courriel et la date du jour simulée. La méthode fournit le détail des nuits et les montants du devis ; la route affiche ces valeurs et ne calcule aucun montant reçu du formulaire.

### Cas de vérification R5–R12

| Cas | Vérification | Résultat observé |
|---|---|---|
| Saison basse / haute | 6 janvier et 5 janvier | 100 % / 150 % |
| Saison moyenne / haute | 14 juillet et 15 juillet | 120 % / 150 % |
| Nuit week-end | Vanille, 4 puis 5 février | 180 000 Ar puis 216 000 Ar |
| Saison haute + week-end | Vanille, 16 juillet | 324 000 Ar |
| A, B, C | Durées 3 / 7 / 7 nuits, Faly pour C | Sous-totaux 612 000 / 1 332 000 / 1 332 000 ; C conserve la remise de durée de 10 % |
| D, D2 | Fidélité Faly / Rakoto | Remises 8 % / 5 %, nets 861 120 / 889 200 Ar |
| E | Séjour touchant la haute saison | Pas de remise fidélité, net 1 350 000 Ar |
| F | 14 nuits, deux adultes | Remise de durée 15 %, taxe 28 000 Ar, acompte 944 000 Ar |
| G | Arrivée dans 3 jours | Acompte égal au net : 2 340 000 Ar |
| H | Séjour de Noël de 6 nuits | Pas de remise, acompte 519 000 Ar |
| Séjour minimal | 24–27 décembre et 14–16 juillet | Refus : minimum de 5 nuits puis de 3 nuits |
| Séjour hors haute saison | 20–23 décembre | Minimum d'une nuit, donc 3 nuits acceptables |

### Réponses aux questions du niveau 2

3. Une remise **non cumulable** est admissible, mais n'est pas ajoutée à une autre remise : on retient le pourcentage le plus élevé (et la longue durée en cas d'égalité). Ainsi, dans le cas C, la fidélité pourrait s'appliquer, mais la remise de durée de 10 % est supérieure. Une remise **non applicable** ne peut pas être obtenue : dans le cas E, la fidélité est exclue parce que le séjour contient une nuit de haute saison.
4. La taxe est plafonnée aux sept premières nuits. Pour le cas F, elle vaut `2 000 × 2 adultes × 7 nuits = 28 000 Ar` ; les sept nuits supplémentaires ne génèrent pas de taxe.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
