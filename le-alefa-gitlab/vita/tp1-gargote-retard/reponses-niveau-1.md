# TP-1 — La carte s'enrichit

## A. Base de données

### 1.1 Script de migration — `database/niveau1_schema.sql`

```sql
ALTER TABLE plat ADD COLUMN IF NOT EXISTS description VARCHAR(255);
ALTER TABLE plat ADD COLUMN IF NOT EXISTS disponible BOOLEAN NOT NULL DEFAULT TRUE;

ALTER TABLE plat ADD CONSTRAINT ck_plat_prix CHECK (prix > 0);
ALTER TABLE plat ADD CONSTRAINT uq_plat_nom UNIQUE (nom);

CREATE TABLE IF NOT EXISTS plat_du_jour (
    date_jour  DATE    PRIMARY KEY DEFAULT CURRENT_DATE,
    id_plat    INTEGER NOT NULL REFERENCES plat(id)
);
```

**1. Quelle clé primaire pour `plat_du_jour` ? Pourquoi garantit-elle « un seul plat du jour par jour » ?**

La clé primaire est **`date_jour`**. Une clé primaire est unique et non nulle : PostgreSQL refuse toute seconde ligne portant la même date (`duplicate key value violates unique constraint`). La règle est donc garantie par la base, quelle que soit l'application qui écrit (API, script SQL, erreur de PHP) et sans une seule ligne de PHP. `id_plat` n'est pas une bonne clé : le même plat peut être plat du jour plusieurs jours.

**2. Deux choses perdues avec une colonne `est_plat_du_jour BOOLEAN` dans `plat`**

1. **L'historique** : la colonne ne dit que « qui l'est maintenant ». Dès que Bao change de plat du jour, on écrase la valeur et on ne sait plus ce qui a été proposé hier ou la semaine dernière (or Bao veut s'en souvenir).
2. **La garantie d'unicité** : rien n'empêche deux plats d'avoir `TRUE` en même temps. Il faudrait un trigger ou du code PHP pour le vérifier. De plus, il faudrait remettre la colonne à `FALSE` chaque matin à la main, sans notion de date.

**Vérification : exécuter le script deux fois de suite**

La seconde exécution **échoue**, et c'est normal : `ck_plat_prix` et `uq_plat_nom` existent déjà (`constraint "ck_plat_prix" for relation "plat" already exists`). Une migration n'est pas faite pour être rejouée : chaque script est exécuté une fois, dans l'ordre. Les `IF NOT EXISTS` des colonnes et de la table passent sans erreur ; il n'existe pas de `IF NOT EXISTS` pour `ADD CONSTRAINT`.

*Bonus : version ré-exécutable des contraintes*

```sql
ALTER TABLE plat DROP CONSTRAINT IF EXISTS ck_plat_prix;
ALTER TABLE plat ADD  CONSTRAINT ck_plat_prix CHECK (prix > 0);

ALTER TABLE plat DROP CONSTRAINT IF EXISTS uq_plat_nom;
ALTER TABLE plat ADD  CONSTRAINT uq_plat_nom UNIQUE (nom);
```

### 1.2 Données de test — `database/niveau1_donnees.sql`

Principe : aucun identifiant en dur, tout passe par `SELECT ... FROM categorie WHERE libelle = ...` ou `FROM plat WHERE nom = ...`.

```sql
INSERT INTO categorie (libelle) VALUES ('Goûter') ON CONFLICT (libelle) DO NOTHING;

INSERT INTO plat (nom, prix, id_categorie, description)
SELECT v.nom, v.prix, c.id, v.description
FROM (VALUES
    ('Mofo gasy',  300, 'Petit pain malgache cuit à la braise'),
    ('Mokary',     500, 'Galette de riz sucrée à la noix de coco'),
    ('Koba',      1000, 'Pâte d''arachide, banane et farine de riz, cuite en feuille de bananier'),
    ('Godrogodro', 400, 'Beignet de farine de maïs frit'),
    ('Menakely',   300, 'Beignet en forme d''anneau, doré et croustillant')
) AS v(nom, prix, description)
JOIN categorie c ON c.libelle = 'Goûter'
ON CONFLICT (nom) DO NOTHING;
```
*(Si « Mofo gasy » a déjà été créé au niveau 0 avec l'API, `ON CONFLICT (nom) DO NOTHING` évite l'erreur, grâce à la contrainte `UNIQUE` du 1.1.)*

```sql
-- Descriptions de 5 plats existants
UPDATE plat SET description = 'Feuilles de manioc pilées et viande de porc salée, mijotées' WHERE nom = 'Ravitoto sy henakisoa';
UPDATE plat SET description = 'Poulet cuit avec de la noix de coco'                          WHERE nom = 'Akoho sy voanio';
UPDATE plat SET description = 'Ragoût de zébu et de brèdes mafana'                            WHERE nom = 'Romazava';
UPDATE plat SET description = 'Porc et haricots mijotés'                                      WHERE nom = 'Henakisoa sy tsaramaso';
UPDATE plat SET description = 'Nouilles sautées aux légumes'                                  WHERE nom = 'Mi sao';

-- 2 plats épuisés
UPDATE plat SET disponible = FALSE WHERE nom IN ('Mi sao', 'Koba');

-- Plat du jour : aujourd'hui et les 6 jours précédents
INSERT INTO plat_du_jour (date_jour, id_plat)
SELECT CURRENT_DATE - j.decalage, p.id
FROM (VALUES
    (0, 'Romazava'),
    (1, 'Ravitoto sy henakisoa'),
    (2, 'Akoho sy voanio'),
    (3, 'Henakisoa sy tsaramaso'),
    (4, 'Soupe chinoise'),
    (5, 'Vary amin''anana'),
    (6, 'Romazava')
) AS j(decalage, nom)
JOIN plat p ON p.nom = j.nom
ON CONFLICT (date_jour) DO NOTHING;
```
Le plat du jour d'aujourd'hui (*Romazava*) est disponible, donc cohérent avec la règle R2. *Mi sao* est volontairement épuisé : il sert aux tests 1.7 et 1.9.

**3. Messages d'erreur de PostgreSQL**

Plat à 0 Ar :
```sql
INSERT INTO plat (nom, prix, id_categorie) SELECT 'Thé', 0, id FROM categorie WHERE libelle = 'Boisson';
```
```
ERROR:  new row for relation "plat" violates check constraint "ck_plat_prix"
DETAIL:  Failing row contains (..., Thé, 0, 3, null, t).
```

Nom déjà existant :
```sql
INSERT INTO plat (nom, prix, id_categorie) SELECT 'Café', 1000, id FROM categorie WHERE libelle = 'Boisson';
```
```
ERROR:  duplicate key value violates unique constraint "uq_plat_nom"
DETAIL:  Key (nom)=(Café) already exists.
```
Les noms de contraintes (`ck_plat_prix`, `uq_plat_nom`) apparaissent directement dans le message : c'est l'intérêt de les nommer.

---

## B. API et code métier

### 1.3 Le modèle `PlatModel`

```php
protected array $casts = [
    'id' => 'int', 'prix' => 'int', 'id_categorie' => 'int',
    'disponible' => 'boolean',
];
protected $allowedFields = ['nom', 'prix', 'id_categorie', 'description', 'disponible'];
```
Test : `curl http://localhost:8080/api/plats/1` renvoie `"disponible": true` (sans guillemets).

### 1.4 Filtre `?disponible=1`

Le contrôleur lit `$this->request->getGet('disponible')`, le passe à `listerAvecCategorie(?int $idCategorie = null, bool $seulementDisponibles = false)`, qui ajoute `->where('plat.disponible', true)` quand c'est demandé. Les deux filtres s'ajoutent l'un à l'autre : `?categorie=1&disponible=1` marche seul ou combiné.

### 1.5 Le plat du jour

Organisation : `Controllers/Api/PlatDuJour.php` (HTTP), `Services/PlatDuJourService.php` (règles R1, R2, R3), `Models/PlatDuJourModel.php` (table `plat_du_jour`).
Routes : `GET /api/plat-du-jour`, `PUT /api/plat-du-jour`, `GET /api/plat-du-jour/historique`.

**4. Pourquoi R2 renvoie-t-elle 409 et pas 422 ?**

Selon le README, **422** signifie « les données envoyées sont invalides en elles-mêmes » (champ vide, mauvais format, identifiant inexistant : c'est le cas de R1). **409** signifie « la demande est correcte, mais elle **entre en conflit avec l'état actuel** » des données. Avec R2, `{"id_plat": 7}` est parfaitement valide : le plat existe. Ce qui bloque, c'est son **état** : il est épuisé. La même requête réussirait demain si Bao clique sur **Remettre**. C'est le même raisonnement que pour la suppression d'un plat déjà commandé (409).

**5. Que se passe-t-il si Bao marque comme épuisé le plat qui est déjà plat du jour ?**

Comportement proposé : **on accepte**, sans rien supprimer. Le plat du jour reste enregistré pour aujourd'hui (c'est l'historique de ce que Bao a proposé), mais `GET /api/plat-du-jour` renvoie aussi son état `disponible: false`. L'interface l'affiche comme *épuisé*, désactive le clic dans `CommandeView` et invite Bao à en choisir un autre.

Justification :
- refuser (409) obligerait Bao à mentir sur la réalité de sa cuisine : le plat est vraiment fini ;
- supprimer ou remplacer automatiquement le plat du jour effacerait l'historique et ferait un choix à sa place ;
- l'état « épuisé » étant une information vraie, il suffit de la montrer. Bao reste libre de choisir un autre plat via R3 (remplacement).

---

## C. Validations

### 1.6 Les règles du modèle

```php
protected $validationRules = [
    'id'           => 'permit_empty|is_natural_no_zero',
    'nom'          => 'required|min_length[2]|max_length[100]|is_unique[plat.nom,id,{id}]',
    'prix'         => 'required|is_natural_no_zero|less_than_equal_to[100000]',
    'id_categorie' => 'required|is_natural_no_zero|is_not_unique[categorie.id]',
    'description'  => 'permit_empty|max_length[255]',
    'disponible'   => 'permit_empty|est_booleen',
];

protected $validationMessages = [
    'nom' => [
        'required'  => 'Le nom du plat est obligatoire.',
        'min_length'=> 'Le nom doit contenir au moins 2 caractères.',
        'max_length'=> 'Le nom ne doit pas dépasser 100 caractères.',
        'is_unique' => 'Ce plat existe déjà sur la carte.',
    ],
    'prix' => [
        'required'            => 'Le prix est obligatoire.',
        'is_natural_no_zero'  => 'Le prix doit être un nombre entier d’Ariary supérieur à 0.',
        'less_than_equal_to'  => 'Le prix ne peut pas dépasser 100 000 Ar.',
    ],
    'id_categorie' => [
        'required'      => 'Choisissez une catégorie.',
        'is_not_unique' => 'Cette catégorie n’existe pas.',
    ],
    'disponible' => ['est_booleen' => 'Disponible doit valoir vrai ou faux.'],
];
```

Règle maison, dans `app/Validation/GargoteRules.php`, sur le modèle de `telephone_mg` :

```php
public function est_booleen($valeur, ?string &$erreur = null): bool
{
    if (in_array($valeur, [true, false, 0, 1, '0', '1'], true)) {
        return true;
    }
    $erreur = 'Disponible doit valoir vrai ou faux.';
    return false;
}
```
Le troisième paramètre de `in_array` (`true`) est important : en comparaison souple, `"oui" == 0` pourrait être vrai selon la version de PHP.

Pourquoi `is_unique[plat.nom,id,{id}]` : sans `id,{id}`, modifier un plat sans changer son nom échouerait, car la règle le « trouve » lui-même en base. Le contrôleur `Plats::update()` ajoute déjà `$donnees['id']`. Les règles des champs absents de la requête sont ignorées à la mise à jour (`$cleanValidationRules`, vrai par défaut), ce qui permet `PUT {"disponible": false}` seul.

### 1.7 Jeu de tests (dans l'ordre)

| # | Requête | Code attendu | Corps attendu |
|---|---|---|---|
| 1 | `POST /api/plats` `{"nom":"Café","prix":1000,"id_categorie":3}` | **422** | `{"message":"Données invalides.","errors":{"nom":"Ce plat existe déjà sur la carte."}}` |
| 2 | `PUT /api/plats/4` `{"nom":"Romazava","prix":7500}` | **200** | le plat 4 avec `"prix": 7500` |
| 3 | `POST /api/plats` `{"nom":"Thé","prix":0,"id_categorie":3}` | **422** | `errors.prix` : « Le prix doit être un nombre entier d’Ariary supérieur à 0. » |
| 4 | `POST /api/plats` `{"nom":"Thé","prix":500,"id_categorie":99}` | **422** (pas 500) | `errors.id_categorie` : « Cette catégorie n’existe pas. » |
| 5 | `PUT /api/plats/7` `{"disponible":"oui"}` | **422** | `errors.disponible` : « Disponible doit valoir vrai ou faux. » |
| 6 | `PUT /api/plats/7` `{"disponible":false}` | **200** | le plat 7 avec `"disponible": false` |
| 7 | `PUT /api/plat-du-jour` `{"id_plat":7}` | **409** | `{"message":"Le mi sao est épuisé : il ne peut pas être plat du jour.","errors":{}}` |
| 8 | `GET /api/plats?categorie=2&disponible=1` | **200** | `[ Soupe chinoise ]` seulement, sans *Mi sao* |

Commande type (à adapter à chaque ligne) :
```bash
curl -i -X POST http://localhost:8080/api/plats \
     -H "Content-Type: application/json" \
     -d '{"nom":"Café","prix":1000,"id_categorie":3}'

curl -i -X PUT http://localhost:8080/api/plat-du-jour \
     -H "Content-Type: application/json" -d '{"id_plat":7}'
```
> Les corps ci-dessus sont ceux prévus par les règles écrites en 1.6. Remplacez-les par la sortie réelle de votre terminal si vous les exécutez.

**6. Pourquoi la quatrième requête renvoyait-elle 500 avant `is_not_unique` ?**

Avec seulement `required|integer`, `id_categorie = 99` passait la validation de CodeIgniter. L'`INSERT` partait donc vers PostgreSQL, qui détectait la violation de la clé étrangère `plat_id_categorie_fkey` et levait une exception. Rien dans `Plats::create()` ne l'attrapait (contrairement à `delete()`), elle remontait au gestionnaire d'erreurs de CodeIgniter : réponse **500**.

C'est un problème de laisser PostgreSQL détecter seul l'erreur :
- un 500 signale un bug du serveur, alors que c'est une erreur de saisie : le code correct est 422 ;
- le message est technique (nom de table, de contrainte, SQL) : Bao ne le comprend pas, et il peut révéler la structure interne de la base ;
- il n'y a aucune erreur **par champ** : Vue ne peut rien afficher sous le champ « Catégorie » ;
- on envoie à la base une requête qu'on savait déjà invalide.

La base reste la dernière sécurité (la contrainte `REFERENCES` est conservée), mais la validation PHP est la première ligne de défense : c'est elle qui renvoie un message clair, avant d'arriver en base.

---

## D. Interface Vue

### 1.8 à 1.10 — ce qui est prévu

- `api.js` : `api.platDuJour = { lire, definir(idPlat), historique }` et `api.plats.lister(idCategorie, disponible)`. Aucun composant n'appelle `fetch()`.
- `PlatForm.vue` : `<textarea v-model="form.description">`, case `<input type="checkbox" v-model="form.disponible">` (cochée par défaut dans `formulaireVide()`), erreurs `erreurs.description` et `erreurs.disponible` sous chaque champ.
- `PlatList.vue` : description sous le nom, classe `plat-epuise` + badge **Épuisé**, bouton **Épuisé / Remettre** qui émet `basculer`. `CarteView.vue` appelle `api.plats.modifier(id, { disponible: !plat.disponible })` puis `charger()`.
- `CommandeView.vue` : bouton du plat avec `:disabled="!plat.disponible"`.
- `PlatDuJour.vue` : prop `modifiable`, événement `choisir`, message de l'API affiché dans le composant en cas de 409 ; utilisé dans `CarteView` (`modifiable=true`) et `CommandeView` (`modifiable=false`).

**7. Un plat épuisé peut-il quand même être commandé si le bouton est désactivé ? Preuve.**

**Oui.** `:disabled` n'agit que dans le navigateur ; l'API, elle, n'a aucune règle sur `disponible`. `CommandeService::creer()` vérifie seulement que le plat existe (`$plats->find(...)`, lignes 48 à 53), pas qu'il est disponible. N'importe qui (ou un autre client, ou un vieil écran déjà chargé) peut donc commander un plat épuisé :

```bash
curl -i -X POST http://localhost:8080/api/commandes \
     -H "Content-Type: application/json" \
     -d '{"numero_table":2,"lignes":[{"id_plat":7,"quantite":1}]}'
```
Réponse attendue : **201 Created**, alors que le *Mi sao* (id 7) est épuisé. Le trou sera fermé au niveau 2 en ajoutant la vérification dans `CommandeService` (409). La règle de gestion doit toujours être dans le service, l'interface ne fait que faciliter la vie de l'utilisateur.

---

## E. CSS

### 1.11 et 1.12 — ce qui est prévu

Nouvelle section numérotée dans `style.css` : `.badge` / `.badge-epuise`, `.plat-epuise` (opacité réduite, `text-decoration: line-through` sur `.plat-nom`), `.plat-description` (petite taille, légèrement transparente, `display: block`), et `.plat-du-jour` (bannière avec `--moutarde` et `--ardoise`).

Couleurs en dur trouvées hors de `:root` (`grep -n "#" src/style.css`) :

| Ligne | Règle | Valeur | Variable à créer |
|---|---|---|---|
| 107 | `.ardoise` (bordure) | `#8a6a43` | `--cadre` (cadre en bois) |
| 188 | `.lien-danger` | `#f0a493` | `--danger-clair` |
| 229 | `.tableau-cliquable tr.selectionnee` | `#fbefd2` | `--fond-selection` |
| 235 | `.alerte-succes` (fond) | `#dcefe2` | `--fond-succes` |
| 236 | `.alerte-erreur` (fond) | `#f6ddd7` | `--fond-erreur` |

Chaque valeur est déplacée dans `:root` avec un nom qui dit **à quoi elle sert**, puis la règle utilise `var(--...)`. Pour la preuve, seules les valeurs de `:root` changent (ardoise bleu nuit, accent vert) : deux captures d'écran, avant et après.

---

## Validation du niveau 1

- [ ] `reset.sh`, puis `niveau1_schema.sql`, puis `niveau1_donnees.sql` s'exécutent sans erreur.
- [ ] Les 8 requêtes du tableau 1.7 donnent le code attendu (aucun 500).
- [ ] La carte affiche descriptions, plats épuisés et plat du jour ; bascule épuisé et choix du plat du jour depuis l'interface.
- [ ] `PlatDuJour.vue` utilisé dans deux écrans avec deux comportements.
- [ ] Plus aucune couleur en dur hors de `:root` ; deux captures d'écran.
- [x] Réponses aux questions 1 à 7 dans `tp/reponses-niveau-1.md`.
