<?php
// V5.5 — API REST complétée : lecture ET écriture.
//
//   GET    /api/formations        → 200 + liste
//   GET    /api/formations/{id}   → 200 + une formation, ou 404
//   POST   /api/formations        → 201 + la formation créée, ou 400 si invalide
//   DELETE /api/formations/{id}   → 204 (pas de contenu), ou 404
//   autre combinaison             → 405
require __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

// CORS (inutile avec le proxy de Vite, utile si l'on appelle localhost:8000 directement)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function repondre(int $code, $donnees = null): void
{
    http_response_code($code);
    if ($donnees !== null) {
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    }
    exit;
}

const NIVEAUX = ['L1', 'L2', 'L3'];

// Validation côté serveur : TOUJOURS, même si le front valide déjà.
// Renvoie la liste des erreurs (tableau vide si tout va bien).
function valider(array $f): array
{
    $erreurs = [];
    if (trim($f['titre'] ?? '') === '')        $erreurs['titre'] = 'Le titre est obligatoire.';
    elseif (preg_match_all('/./u', $f['titre']) > 80)       $erreurs['titre'] = '80 caractères au maximum.';
    if (trim($f['description'] ?? '') === '') $erreurs['description'] = 'La description est obligatoire.';
    if (!in_array($f['niveau'] ?? '', NIVEAUX, true)) $erreurs['niveau'] = 'Niveau attendu : L1, L2 ou L3.';
    return $erreurs;
}

$methode = $_SERVER['REQUEST_METHOD'];
$chemin  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parties = array_values(array_filter(explode('/', $chemin)));

if (($parties[0] ?? '') !== 'api' || ($parties[1] ?? '') !== 'formations') {
    repondre(404, ['erreur' => 'Ressource inconnue']);
}

$db = getDb();
$id = $parties[2] ?? null;

function trouver(PDO $db, $id)
{
    $stmt = $db->prepare('SELECT * FROM formations WHERE id = ?');
    $stmt->execute([(int)$id]);
    return $stmt->fetch();
}

// ---------- Collection : /api/formations ----------
if ($id === null) {
    switch ($methode) {
        case 'GET':
            $rows = $db->query('SELECT * FROM formations ORDER BY niveau, titre')->fetchAll();
            repondre(200, $rows);

        case 'POST':
            // Le corps de la requête est du JSON, pas un formulaire : on le lit à la main
            $f = json_decode(file_get_contents('php://input'), true);
            if (!is_array($f)) {
                repondre(400, ['erreur' => 'Corps JSON invalide']);
            }
            $erreurs = valider($f);
            if ($erreurs) {
                repondre(400, ['erreur' => 'Données invalides', 'details' => $erreurs]);
            }
            $stmt = $db->prepare('INSERT INTO formations (titre, description, niveau) VALUES (?, ?, ?)');
            $stmt->execute([trim($f['titre']), trim($f['description']), $f['niveau']]);
            $nouvelId = $db->lastInsertId();

            header('Location: /api/formations/' . $nouvelId);   // où trouver la ressource créée
            repondre(201, trouver($db, $nouvelId));

        default:
            header('Allow: GET, POST');
            repondre(405, ['erreur' => 'Méthode non autorisée']);
    }
}

// ---------- Élément : /api/formations/{id} ----------
$formation = trouver($db, $id);

switch ($methode) {
    case 'GET':
        $formation
            ? repondre(200, $formation)
            : repondre(404, ['erreur' => "Formation $id introuvable"]);

    case 'DELETE':
        if (!$formation) {
            repondre(404, ['erreur' => "Formation $id introuvable"]);
        }
        $db->prepare('DELETE FROM formations WHERE id = ?')->execute([(int)$id]);
        repondre(204);   // succès, rien à renvoyer

    default:
        header('Allow: GET, DELETE');
        repondre(405, ['erreur' => 'Méthode non autorisée']);
}
