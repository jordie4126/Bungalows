# V5.5 — Écrire : formulaire, POST et DELETE

Sixième étape de la série V5.

## Ce qui change

**Côté API** (`api/api.php`), les exercices de la V3 sont corrigés :

| Requête | Réponse |
|---|---|
| `POST /api/formations` + JSON | **201** + la formation créée (et en-tête `Location`) |
| `POST` avec des données invalides | **400** + `{ erreur, details: { champ: message } }` |
| `DELETE /api/formations/{id}` | **204** (aucun contenu) ou **404** |

**Côté front**, le flux d'une écriture traverse toutes les couches construites
depuis la V5.0 :

```
FormationForm.vue        valide (client), émet « valider »
  → NouvelleFormationView  appelle le store, navigue en cas de succès
    → store.ajouter()      appelle le service, PUIS met à jour le cache
      → api.js             POST /api/formations
        → api.php          valide (serveur), INSERT, 201
```

La validation est faite **deux fois** : côté client pour le confort
(réponse immédiate), côté serveur pour la sécurité (on ne fait jamais
confiance à ce qui arrive du réseau). Le serveur a le dernier mot.

## Contenu

| Fichier | Nouveau / modifié |
|---|---|
| `api/api.php` | POST, DELETE, validation, codes 201 / 204 / 400 |
| `src/services/api.js` | `creerFormation()`, `supprimerFormation()` ; `ApiError.details` |
| `src/stores/formations.js` | actions `ajouter()` et `supprimer()` |
| `src/components/FormationForm.vue` | `v-model`, validation client, `@submit.prevent` |
| `src/views/NouvelleFormationView.vue` | route `/formations/nouvelle` |
| `src/views/FormationDetailView.vue` | bouton « Supprimer » |
| `src/App.vue` | lien « + Ajouter » |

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

1. Cliquer sur « Enregistrer » avec un formulaire vide : messages immédiats,
   **aucune** requête dans l'onglet Réseau (validation client).
2. Saisir un titre de plus de 80 caractères : le client laisse passer, l'API
   répond **400**, et le message du serveur s'affiche sous le champ.
3. Créer une formation valide : réponse **201**, puis navigation vers sa page.
   De retour à l'accueil, elle est dans la liste **sans** nouvel appel
   `GET` : le store a mis son cache à jour.
4. Supprimer une formation : réponse **204**, corps vide.
5. Tester l'API seule :
   ```bash
   curl -i -X POST http://localhost:8000/api/formations \
        -H "Content-Type: application/json" \
        -d '{"titre":"IA","description":"Bases du ML.","niveau":"L3"}'
   curl -i -X DELETE http://localhost:8000/api/formations/7
   ```

## Exercices

1. Ajouter `PUT /api/formations/{id}` dans l'API, puis une route
   `/formations/:id/modifier` qui **réutilise** `FormationForm.vue`
   (indice : une prop `initiale` pour pré-remplir le formulaire).
2. Afficher sous le champ titre un compteur « 12 / 80 » (`computed`).
3. Après une création, rediriger vers l'accueil avec le filtre réglé sur le
   niveau de la nouvelle formation.
4. Remplacer le `confirm()` du navigateur par un composant `BoiteConfirmation.vue`.

## Limite → V5.6

Pour faire tourner l'application, il faut deux serveurs et Node.js. Ce n'est
pas ainsi qu'on la met en ligne.
