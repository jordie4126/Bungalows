# V5.1 — Découper en composants mono-fichier

Deuxième étape de la série V5. Même page, même API.

## Ce qui change

`App.vue` est découpé en **composants**, un fichier `.vue` chacun, rangés dans
`src/components/`. Chaque composant regroupe son template, son script et,
si besoin, son style.

Deux règles de communication entre composants :

- **les props descendent** : le parent transmet des données à l'enfant
  (`:formation="f"`) ; l'enfant ne les modifie jamais ;
- **les événements remontent** : l'enfant signale qu'il s'est passé quelque
  chose (`emit('choisir', n)`) ; c'est le parent qui décide quoi en faire.

```
App.vue                    possède l'état (formations, filtre)
├── FiltreNiveaux.vue      ↓ props niveaux, actif     ↑ événement choisir
└── ListeFormations.vue    ↓ prop formations
    └── FormationCard.vue  ↓ prop formation
```

## Contenu

| Fichier | Rôle |
|---|---|
| `src/App.vue` | l'état et le chargement ; assemble les composants |
| `src/components/FormationCard.vue` | affiche une formation (composant d'affichage pur) |
| `src/components/ListeFormations.vue` | la grille de cards, et le message « aucune formation » |
| `src/components/FiltreNiveaux.vue` | les boutons ; émet `choisir` ; contient un `<style scoped>` |
| `api/` | l'API REST, inchangée |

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

1. Dans `App.vue` : `:actif="filtre"` (une prop qui descend) et
   `@choisir="filtre = $event"` (un événement qui remonte). `FiltreNiveaux` ne
   touche jamais à `filtre` lui-même.
2. Installer l'extension **Vue.js devtools** dans le navigateur, onglet
   « Components » : on voit l'arbre des composants et les props de chacun.
3. `<style scoped>` dans `FiltreNiveaux.vue` : inspecter un bouton (F12),
   Vite a ajouté un attribut `data-v-xxxx` pour que ce style ne s'applique
   qu'à ce composant.
4. Les doubles accolades `{{ }}` échappent toujours le contenu : aucune
   fonction `e()` nécessaire, contrairement aux V1 à V3.

## Exercices

1. Ajouter à `FormationCard` une prop facultative `compacte` (booléen) qui
   masque la description.
2. Remplacer le couple `:actif` / `@choisir` par un `v-model` :
   `<FiltreNiveaux v-model="filtre" />` (indice : prop `modelValue`,
   événement `update:modelValue`, ou `defineModel()`).
3. Créer un composant `CompteurFormations.vue` qui affiche
   « 2 formations sur 6 ». Quelles props lui faut-il ?

## Limite → V5.2

Le `fetch` est toujours dans `App.vue`, avec l'URL écrite en dur. Si demain
une autre page a besoin des formations, on recopiera ce code, et changer
d'adresse d'API obligera à modifier chaque composant.
