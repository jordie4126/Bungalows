# V5.2 — Une couche service et un composable

Troisième étape de la série V5. Même page, même API.

## Ce qui change

Les composants ne savent plus où se trouve l'API, ni comment l'appeler.
Le code est réparti en trois couches :

```
App.vue                      affiche          « je veux les formations »
  └── useFormations()        gère l'état      formations, chargement, erreur
        └── services/api.js  parle à l'API    fetch, URL, codes HTTP
```

- **`services/api.js`** est le seul fichier qui contient `fetch`. Il expose des
  fonctions (`getFormations()`, `getFormation(id)`) et transforme une réponse
  HTTP en erreur exploitable (`ApiError`, avec le code `status`).
- **`.env`** contient l'adresse de l'API (`VITE_API_URL`). On change d'API sans
  toucher au code.
- **`composables/useFormations.js`** regroupe l'état réactif et la logique de
  chargement. Un composable est une fonction `useXxx()` réutilisable dans
  n'importe quel composant.

## Contenu

| Fichier | Rôle |
|---|---|
| `front/.env` | `VITE_API_URL=/api` |
| `src/services/api.js` | `requete()`, `ApiError`, `getFormations()`, `getFormation(id)` |
| `src/composables/useFormations.js` | `formations`, `chargement`, `erreur`, `recharger()` |
| `src/App.vue` | n'appelle plus que `useFormations()` ; bouton « Réessayer » |
| `src/components/` | inchangés |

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

1. Chercher `fetch` dans `src/` : il n'apparaît plus qu'à un seul endroit.
2. Arrêter l'API (Ctrl+C dans le terminal 1) et recharger la page : message
   d'erreur et bouton « Réessayer ». Relancer l'API et cliquer : tout revient,
   sans recharger la page.
3. Dans `.env`, remplacer par `VITE_API_URL=http://localhost:8000/api` et
   relancer `npm run dev` : l'appel ne passe plus par le proxy. Ça fonctionne
   grâce aux en-têtes CORS de `api.php` (onglet Réseau : regarder l'origine).
4. Seules les variables préfixées `VITE_` sont visibles dans le front : ce qui
   est dans `.env` finit dans le JavaScript envoyé au navigateur. **Jamais de
   mot de passe ni de clé secrète dans le `.env` d'un front.**

## Exercices

1. Ajouter dans `api.js` une fonction `getFormationsParNiveau(niveau)` (le
   filtrage peut rester côté client pour l'instant).
2. Écrire un composable `useHorloge()` qui renvoie l'heure courante mise à jour
   chaque seconde (penser à `onUnmounted` pour arrêter le minuteur).
3. Afficher un message différent selon `erreur` : 404 (« API introuvable »)
   ou autre (« Serveur indisponible »).

## Limite → V5.3

L'application n'a qu'une seule page. Impossible d'afficher le détail d'une
formation avec sa propre adresse, de la partager ou de la mettre en favori.
