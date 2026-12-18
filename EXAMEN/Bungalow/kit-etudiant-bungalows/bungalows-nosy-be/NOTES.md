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

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
