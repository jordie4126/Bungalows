<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

Flight::route('GET /', function (): void {
    if (!current_user()) {
        Flight::redirect('/connexion');
        return;
    }
    render_page('Accueil', 'home.php', ['user' => current_user()]);
});

Flight::route('GET /inscription', function (): void {
    if (current_user()) {
        Flight::redirect('/');
        return;
    }
    render_page('Inscription', 'register.php', ['errors' => [], 'values' => []]);
});

Flight::route('POST /inscription', function (): void {
    if (!csrf_is_valid()) {
        http_response_code(400);
        render_page('Inscription', 'register.php', [
            'errors' => ['Le formulaire a expiré. Rechargez la page puis réessayez.'],
            'values' => [],
        ]);
        return;
    }
    $name = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $confirmation = (string)($_POST['password_confirmation'] ?? '');
    $errors = [];

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors[] = 'Le nom doit contenir entre 2 et 100 caractères.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 254) {
        $errors[] = 'Saisissez une adresse e-mail valide.';
    }
    if (strlen($password) < 10 || strlen($password) > 4096) {
        $errors[] = 'Le mot de passe doit contenir au moins 10 caractères.';
    }
    if (!hash_equals($password, $confirmation)) {
        $errors[] = 'Les deux mots de passe ne correspondent pas.';
    }

    if (!$errors) {
        try {
            $statement = database()->prepare(
                "INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :hash, 'utilisateur')"
            );
            $statement->execute([
                ':name' => $name,
                ':email' => $email,
                ':hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            Flight::redirect('/connexion?inscription=ok');
            return;
        } catch (PDOException $exception) {
            if (str_contains($exception->getMessage(), 'UNIQUE')) {
                $errors[] = 'Cette adresse e-mail est déjà utilisée.';
            } else {
                error_log('Registration database error: ' . $exception->getMessage());
                http_response_code(500);
                $errors[] = 'L’inscription est momentanément indisponible. Réessayez plus tard.';
            }
        }
    }

    http_response_code(422);
    render_page('Inscription', 'register.php', [
        'errors' => $errors,
        'values' => ['name' => $name, 'email' => $email],
    ]);
});

Flight::route('GET /connexion', function (): void {
    if (current_user()) {
        Flight::redirect('/');
        return;
    }
    render_page('Connexion', 'login.php', [
        'error' => null,
        'email' => '',
        'registered' => ($_GET['inscription'] ?? '') === 'ok',
    ]);
});

Flight::route('POST /connexion', function (): void {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $user = null;
    try {
        if (csrf_is_valid() && filter_var($email, FILTER_VALIDATE_EMAIL) && $password !== '') {
            $statement = database()->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = :email LIMIT 1');
            $statement->execute([':email' => $email]);
            $candidate = $statement->fetch();
            if ($candidate && password_verify($password, $candidate['password_hash'])) {
                $user = $candidate;
            }
        }
    } catch (PDOException $exception) {
        error_log('Login database error: ' . $exception->getMessage());
    }
    if (!$user) {
        http_response_code(422);
        render_page('Connexion', 'login.php', [
            'error' => 'Adresse e-mail ou mot de passe incorrect.',
            'email' => $email,
            'registered' => false,
        ]);
        return;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
    unset($_SESSION['csrf']);
    Flight::redirect('/');
});

Flight::route('POST /deconnexion', function (): void {
    if (!csrf_is_valid()) {
        http_response_code(400);
        echo 'Requête invalide. Rechargez la page.';
        return;
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
    Flight::redirect('/connexion');
});

Flight::map('notFound', function (): void {
    http_response_code(404);
    render_page('Page introuvable', 'not-found.php');
});

Flight::start();
