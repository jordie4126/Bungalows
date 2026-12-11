# Réponses — TP Gargote Mobile, partie 1 : Ionic et Vue

Nom et prénom : RANDRIMAHEFA Jean Jorie
Groupe : A

Répondez en quelques phrases, avec vos mots. Quand une question demande ce que
vous avez observé, décrivez ce que vous avez réellement vu à l'écran ou dans la console.

## Fiche 03 — Le panier

- Q3.1 : L'ajout d'un article dans le panier de `MenuPage.vue` reste dans cette page car ce dernier n'est pas connecté avec le panier de `PanierPage.vue`.
- Q3.2 :  Sans `.stop.prevent`, la page va vers `PlatDetailPage.vue`, parce que `.stop` doit arrêter l’événement `@click`. Sans le `.stop`, l’événement rattaché à son parent `ion-item` sera exécuté.
- Q3.3 : Le calcul avec `l.plat.prix * l.quantite` fonctionne parfaitement. Et le calcul avec `t + l.plat.prix`ne fonctionne pas avec des quantités de 1. La difference avec ces deux types de calcule : la multiplication d'un `String` avec un `Number`, Javascript convertit implicitement le `String` -> `Number`, mais avec l'addition entre `String` et `Number`, Javascript convertit implicitement le `Number` -> `String` donc il y a de la concatenation.
