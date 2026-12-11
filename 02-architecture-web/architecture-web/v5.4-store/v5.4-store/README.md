# V5.4 — L'état partagé : Pinia

Cinquième étape de la série V5.

## Ce qui change

Un **store** Pinia (`stores/formations.js`) contient l'état dont plusieurs
pages ont besoin : la liste des formations, le filtre choisi, l'état de
chargement. Il est créé une seule fois et **survit aux changements de page**.

| État local (`ref` dans un composant) | État global (store) |
|---|---|
| détruit quand le composant disparaît | vit tant que l'application tourne |
| visible par ce composant seulement | accessible depuis n'importe quel composant |
| ex. : le contenu d'un champ, un menu ouvert | ex. : les données métier, l'utilisateur connecté, le filtre |

Le store est écrit dans le même style que `<script setup>` :
`ref` = état, `computed` = getter, fonction = action.

Le composable `useFormations.js` disparaît (le store le remplace).
`useFormation.js` reste : il gère l'état **local** de la page détail
(chargement, 404), mais demande la donnée au store, qui regarde d'abord dans
son cache.

## Contenu

| Fichier | Rôle |
|---|---|
| `src/stores/formations.js` | état, `formationsFiltrees`, `charger(forcer)`, `trouver(id)` |
| `src/main.js` | `app.use(createPinia())` |
| `src/views/AccueilView.vue` | lit et modifie le store (`store.filtre = …`) |
| `src/composables/useFormation.js` | passe par `store.trouver(id)` |

Nouvelle dépendance : `pinia`.

## Lancer : deux terminaux

Prérequis : PHP 8 avec l'extension `pdo_sqlite`, et **Node.js 20.19+ ou 22.12+** (`node -v`).

```bash
# Terminal 1 — l'API (la base data.sqlite est créée au premier lancement)
cd api
php -S localhost:8000 router.php

# Terminal 2 — le front
cd front
npm install        # une seule fois : télécharge Vue, Vite… dans node_modules/
npm run dev
```

Ouvrir http://localhost:5173

## À observer

1. Refaire le test de la V5.3 : filtre L3, détail, retour. Le filtre est
   conservé. Onglet Réseau : **un seul** appel `GET /api/formations` sur toute
   la navigation, et aucun appel pour le détail (la formation est dans le cache).
2. Ouvrir directement http://localhost:5173/formations/4 (cache vide) : cette
   fois `trouver()` interroge l'API.
3. Vue.js devtools, onglet « Pinia » : on voit l'état du store et on peut le
   modifier à la main ; l'interface suit.

## Exercices

1. Ajouter au store un getter `nombreParNiveau` (`{ L1: 2, L2: 2, L3: 2 }`) et
   l'afficher sur les boutons de filtre : « L1 (2) ».
2. Ajouter un champ de recherche par titre, dont le texte est conservé dans le
   store.
3. Le cache ne se vide jamais : si quelqu'un ajoute une formation dans la base,
   on ne la voit pas. Ajouter un bouton « Actualiser » qui appelle
   `charger(true)`.

## Limite → V5.5

L'application ne fait que lire. Les exercices POST et DELETE de la V3 n'ont
toujours pas d'interface.
