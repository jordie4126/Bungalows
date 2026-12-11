# TP-0 — Prise en main

## 0.1 Lancer l'application

- [x] <http://localhost:8080/api/plats> affiche du JSON.
- [x] <http://localhost:5173> affiche l'ardoise avec les plats.
- [x] Une commande passée depuis **Prendre une commande** apparaît dans l'onglet **Commandes**.

---

## 0.2 Schéma relationnel

**1. Schéma relationnel des 4 tables** (clé primaire soulignée, clé étrangère précédée de `#`)

- categorie(__id__, libelle)
- plat(__id__, nom, prix, #id_categorie)
- commande(__id__, date_commande, numero_table)
- commande_ligne(__id__, #id_commande, #id_plat, quantite, prix_unitaire)

**2. Pourquoi `prix_unitaire` dans `commande_ligne` ?**

La colonne conserve le prix du plat **au moment de la commande**. Le prix dans `plat` est le prix *actuel* : il peut changer, alors qu'une commande passée ne doit jamais changer.

Exemple : hier, le *Ravitoto sy henakisoa* coûtait 8 000 Ar et Bao a servi 2 portions (total 16 000 Ar). Aujourd'hui Bao passe le prix à 9 000 Ar. Sans `prix_unitaire`, la commande d'hier afficherait 18 000 Ar et la recette de la veille serait fausse. Avec `prix_unitaire`, `plat.prix` vaut 9 000 et `commande_ligne.prix_unitaire` vaut toujours 8 000.

**3. Suppression d'une commande**

Ses lignes sont supprimées automatiquement. C'est la clause `ON DELETE CASCADE` de la clé étrangère `id_commande` dans `commande_ligne` qui en est responsable (`01_schema.sql`).

**4. Trois données absurdes acceptées par le schéma actuel**

1. Un plat avec un **prix négatif ou nul** (`prix` est seulement `NOT NULL`, aucun `CHECK`).
2. Deux plats avec **le même nom** (pas de `UNIQUE` sur `plat.nom`) : on peut dupliquer la carte.
3. Une ligne de commande avec une **quantité négative ou nulle** (et, de même, une commande pour la table n° 0 ou −5, car `numero_table` n'a aucun `CHECK`).

---

## 0.3 Interroger l'API à la main

> Remarque sur `curl` : sans l'option `-X`, `curl -i DELETE <url>` n'envoie **pas** de requête DELETE : `DELETE` est pris pour une adresse et curl envoie un GET. Il faut écrire `curl -i -X DELETE <url>`. Pour la requête **c**, `-d` force un POST, mais la forme correcte reste `-X POST`.

```bash
# a) liste des soupes
curl -i "http://localhost:8080/api/plats?categorie=2"
```
- **HTTP/1.1 200 OK**
```json
[
  { "id": 7, "nom": "Mi sao", "prix": 6500, "id_categorie": 2, "categorie": "Soupe" },
  { "id": 6, "nom": "Soupe chinoise", "prix": 6000, "id_categorie": 2, "categorie": "Soupe" }
]
```

```bash
# b) création d'un plat valide
curl -i -X POST http://localhost:8080/api/plats \
     -H "Content-Type: application/json" \
     -d '{"nom":"Mofo gasy","prix":300,"id_categorie":1}'
```
- **HTTP/1.1 201 Created**
```json
{ "id": 14, "nom": "Mofo gasy", "prix": 300, "id_categorie": 1 }
```

```bash
# c) création d'un plat invalide
curl -i -X POST http://localhost:8080/api/plats \
     -H "Content-Type: application/json" \
     -d '{"nom":"","prix":"cher"}'
```
- **HTTP/1.1 422 Unprocessable Content**
```json
{
  "message": "Données invalides.",
  "errors": {
    "nom": "Le nom du plat est obligatoire.",
    "prix": "Le prix doit être un nombre entier (en Ariary).",
    "id_categorie": "Choisissez une catégorie."
  }
}
```

```bash
# d) suppression d'un plat présent dans une commande
curl -i -X DELETE http://localhost:8080/api/plats/2
```
- **HTTP/1.1 409 Conflict**
```json
{ "message": "Ce plat figure déjà dans des commandes, il ne peut pas être supprimé.", "errors": {} }
```
- Le 200 avec le plat complet obtenu lors du premier essai venait de l'absence de `-X DELETE` : c'était un simple GET sur `/api/plats/2`, qui n'a rien supprimé. Une vraie suppression réussie renverrait seulement `{"id": 2}`.

```bash
# e) une commande qui n'existe pas
curl -i http://localhost:8080/api/commandes/999
```
- **HTTP/1.1 404 Not Found**
```json
{ "message": "Commande 999 introuvable.", "errors": {} }
```

**5. Code obtenu pour la requête b**

**201 Created**, pas 200. Le code 200 veut dire « la requête a réussi » (lecture, modification). Le code 201 veut dire « la requête a réussi **et une nouvelle ressource a été créée** » : ici un nouveau plat. C'est `respondCreated()` qui l'envoie (`Controllers/Api/Plats.php`, méthode `create()`, ligne 47).

**6. Qui bloque la suppression dans la requête d ?**

C'est **PostgreSQL**. La table `commande_ligne` a une clé étrangère `id_plat REFERENCES plat(id)` sans `ON DELETE CASCADE` : le SGBD refuse de supprimer un plat encore référencé et lève une erreur. PHP se contente de l'attraper et de la traduire en 409 (`Controllers/Api/Plats.php`, méthode `delete()`, lignes 74 à 79) :

```php
try {
    $this->plats->delete($id);
} catch (\Throwable $e) {
    // Le plat apparaît dans des commandes : la clé étrangère bloque la suppression.
    return $this->erreur('Ce plat figure déjà dans des commandes, il ne peut pas être supprimé.', 409);
}
```

**7. Créer une commande avec `curl`** (table 6, deux *Romazava* et un *Café*)

Dans la base de démonstration, *Romazava* a l'id 4 et *Café* l'id 10. Le corps attendu par l'API contient la clé `lignes` (et non `plats`), et chaque ligne contient `id_plat` (et non `id`), voir `Commandes::create()` et `CommandeService::creer()`.

```bash
curl -i -X POST http://localhost:8080/api/commandes \
     -H "Content-Type: application/json" \
     -d '{"numero_table":6,"lignes":[{"id_plat":4,"quantite":2},{"id_plat":10,"quantite":1}]}'
```
Réponse attendue : **201 Created**, avec la commande et ses deux lignes, total = 2 × 7 000 + 1 000 = **15 000 Ar**.

---

## 0.4 Suivre une requête de bout en bout

| # | Étape | Fichier | Fonction / ligne |
|---|---|---|---|
| 1 | Le formulaire est soumis | `components/PlatForm.vue` | `@submit.prevent="enregistrer"` (ligne 57) → `enregistrer()` (ligne 33) |
| 2 | La requête HTTP est construite | `src/api.js` | `requete()` (ligne 17), appelée par `api.plats.creer` (ligne 43) |
| 3 | Vite transmet `/api/...` au port 8080 | `frontend/vite.config.js` | `defineConfig` → `server.proxy` (`'/api': 'http://localhost:8080'`, ligne 11) |
| 4 | CodeIgniter choisit le contrôleur | `backend/app/Config/Routes.php` | `$routes->post('plats', 'Plats::create')` (ligne 20) |
| 5 | Le contrôleur lit le JSON | `Controllers/Api/Plats.php` + `ApiController.php` | `create()` appelle `$this->donneesJson()` (ligne 40), définie ligne 20 de `ApiController` |
| 6 | Les règles de validation sont vérifiées | `Models/PlatModel.php` | `$validationRules` (ligne 27), exécutées automatiquement par `insert()` |
| 7 | La ligne est insérée | `Controllers/Api/Plats.php` | `$this->plats->insert($donnees)` (ligne 42), `INSERT INTO plat` fait par `Model::insert()` |
| 8 | Le formulaire prévient l'écran parent | `components/PlatForm.vue` | `emit('enregistre', resultat)` (ligne 41) |
| 9 | L'écran recharge la liste | `views/CarteView.vue` | `surEnregistrement()` (ligne 23) → `charger()` (ligne 12) |

**8. Où est le code métier de la création d'une commande ? Pourquoi pas dans le contrôleur ?**

Il est dans `backend/app/Services/CommandeService.php`, méthode `creer()` : vérification du numéro de table, commande non vide, plats existants, recopie du prix actuel dans `prix_unitaire`, transaction « tout ou rien ».

Le contrôleur `Commandes.php` ne fait que traduire HTTP ↔ PHP : lire la requête, appeler le service, choisir le code de réponse (201, 422…). On sépare pour que :
- les règles de gestion soient écrites **à un seul endroit** et réutilisables (une autre route, un script, un test pourront appeler le même service) ;
- le contrôleur reste court, sans SQL ni règles métier ;
- les nouvelles règles des niveaux suivants (plat épuisé, table occupée…) s'ajoutent dans le service sans toucher au code HTTP.

---

## 0.5 Repérer les notions de Vue

| Notion | Mon exemple (fichier + ligne) | Explication |
|---|---|---|
| `ref()` | `PlatForm.vue`, ligne 13 : `const form = ref(formulaireVide())` | `form` contient les valeurs du formulaire ; quand elles changent, l'écran se met à jour tout seul. |
| `computed()` | `Panier.vue`, ligne 11 : `const total = computed(...)` | Le total est recalculé automatiquement à chaque changement des lignes du panier. |
| `v-for` | `PlatList.vue`, ligne 23 : `v-for="plat in liste"` | Répète un `<li>` pour chaque plat de la catégorie. |
| `v-if` / `v-else` | `Panier.vue`, lignes 18 et 20 : `v-if="lignes.length === 0"` puis `v-else` | Affiche « Touchez un plat… » si le panier est vide, sinon la liste des lignes. |
| `v-model` | `PlatForm.vue`, ligne 64 : `v-model.trim="form.nom"` | Lie le champ texte à `form.nom` dans les deux sens (saisie → variable, variable → champ). |
| `defineProps` | `PlatList.vue`, ligne 6 : `defineProps({ plats: ... })` | Reçoit la liste des plats envoyée par `CarteView`. |
| `defineEmits` / `emit` | `Panier.vue`, ligne 9 (`defineEmits(['plus','moins'])`) et ligne 24 (`emit('moins', ligne)`) | Prévient le parent qu'on a cliqué sur « − » ou « + ». |
| `onMounted` | `CarteView.vue`, ligne 40 : `onMounted(charger)` | Charge les plats et les catégories dès que l'écran apparaît. |

**9. Pourquoi `Panier.vue` émet `plus` et `moins` au lieu de modifier la quantité ?**

Le panier (le tableau `panier`) appartient à `CommandeView.vue` : c'est lui qui le crée, l'affiche et l'envoie à l'API. Dans Vue, une *prop* est en lecture seule : un enfant ne modifie pas les données de son parent, il lui **signale** ce qui s'est passé (« les données descendent, les événements remontent »). Cela garde une seule source de vérité et rend `Panier` réutilisable : il affiche des lignes, sans savoir d'où elles viennent.

Qui modifie la quantité ? `CommandeView.vue` : `ajouter()` (ligne 19, réaction à `plus`) incrémente `quantite`, et `retirer()` (ligne 25, réaction à `moins`) la décrémente et supprime la ligne si elle tombe à 0.

**10. À quoi sert le `watch` dans `PlatForm.vue` ?**

Il surveille la prop `plat`. Dès que le parent change le plat à modifier (ou le remet à `null`), il recopie ses valeurs dans `form`, efface les erreurs et le message (lignes 21 à 31). Le composant n'est pas recréé quand la prop change, donc `form` n'est initialisé qu'une seule fois. Sans `watch`, en cliquant sur **Modifier** sur un autre plat, le formulaire garderait les valeurs du plat précédent (ou resterait vide) : on risquerait d'enregistrer un plat avec les données d'un autre. `immediate: true` remplit aussi le formulaire à la création du composant.

---

## 0.6 Premières modifications

**a) Le nom de la gargote** — un seul fichier : `frontend/src/App.vue`, ligne 22.

```diff
-      <span class="enseigne-lieu">Chez Bao, Analakely</span>
+      <span class="enseigne-lieu">Chez Bao, Isoraka</span>   <!-- remplacez par le nom de votre choix -->
```

**b) Une nouvelle catégorie sans toucher au code**

```sql
INSERT INTO categorie (libelle) VALUES ('Goûter');
```

**11. Pourquoi *Goûter* apparaît-elle dans la liste déroulante sans code ?**

Parce que la liste n'est pas écrite en dur : au chargement, `CarteView.vue` (`charger()`, ligne 12) appelle `api.categories.lister()`, c'est-à-dire `GET /api/categories`. Cette route est déclarée dans `Routes.php` (ligne 15) et traitée par `Categories::index`, qui lit **toute la table `categorie`**. Le composant `PlatForm.vue` reçoit ces catégories en prop et fabrique les `<option>` avec `v-for="c in categories"` (ligne 78). Une nouvelle ligne en base devient donc une nouvelle option au prochain chargement de la page.

---

## Validation du niveau 0

- [x] L'application tourne (API + interface).
- [ ] `reponses-niveau-0.md` répond aux 11 questions et contient le tableau 0.4 complet.
- [ ] Le nom de la gargote est modifié (`App.vue`, ligne 22) ; *Goûter* existe en base (à exécuter).
- [ ] Un commit `niveau 0 : prise en main`.
