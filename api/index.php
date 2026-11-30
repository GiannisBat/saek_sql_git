<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

require_once __DIR__ . '/../database/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$route = $_SERVER['PATH_INFO'] ?? ($_GET['route'] ?? '');

if ($route === '') {
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    if ($scriptDir !== '' && str_starts_with($uriPath, $scriptDir)) {
        $route = substr($uriPath, strlen($scriptDir));
    } else {
        $route = $uriPath;
    }
    $route = preg_replace('#^/index\.php#', '', $route);
}

$route = '/' . ltrim((string) $route, '/');

function jsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function getJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function requireAuthUser(PDO $db): array
{
    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        jsonResponse(['error' => 'Unauthorized'], 401);
    }

    $stmt = $db->prepare('SELECT id, email, name, role, avatar, is_active, created_at FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch();

    if (!$user || !(int) $user['is_active']) {
        unset($_SESSION['user_id']);
        jsonResponse(['error' => 'Unauthorized'], 401);
    }

    return $user;
}

$db = getDb();

// Health check
if ($method === 'GET' && $route === '/health') {
    jsonResponse([
        'status' => 'ok',
        'mode' => 'educational-saek',
        'timestamp' => gmdate('c'),
    ]);
}

// Login (ACTIVE)
if ($method === 'POST' && $route === '/auth/login') {
    $body = getJsonBody();
    $email = trim((string) ($body['email'] ?? ''));
    $password = (string) ($body['password'] ?? '');

    if ($email === '' || $password === '') {
        jsonResponse(['error' => 'Συμπληρώστε email και κωδικό πρόσβασης.'], 422);
    }

    $stmt = $db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        jsonResponse(['error' => 'Λάθος email ή κωδικός πρόσβασης.'], 401);
    }

    if (!(int) $user['is_active']) {
        jsonResponse(['error' => 'Ο λογαριασμός είναι απενεργοποιημένος.'], 403);
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];

    jsonResponse([
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'avatar' => $user['avatar'],
            'createdAt' => $user['created_at'],
        ],
    ]);
}

// Current user (ACTIVE)
if ($method === 'GET' && $route === '/auth/me') {
    $user = requireAuthUser($db);
    jsonResponse([
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'avatar' => $user['avatar'],
            'createdAt' => $user['created_at'],
        ],
    ]);
}

// Session refresh (ACTIVE)
if ($method === 'POST' && $route === '/auth/refresh') {
    requireAuthUser($db);
    jsonResponse(['status' => 'ok']);
}

// Logout (ACTIVE)
if ($method === 'POST' && $route === '/auth/logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    jsonResponse(['message' => 'Logged out']);
}

// Disabled auth actions (register, forgot-password, reset-password)
if (str_starts_with($route, '/auth/')) {
    jsonResponse(['error' => 'Η λειτουργία είναι απενεργοποιημένη στην εκπαιδευτική έκδοση.'], 403);
}

// All other API endpoints: require login, then return presentation/disabled responses
$authUser = requireAuthUser($db);

if ($method !== 'GET') {
    jsonResponse(['error' => 'Η λειτουργία είναι απενεργοποιημένη στην εκπαιδευτική έκδοση.'], 403);
}

$userEmail = strtolower((string) $authUser['email']);

if (str_starts_with($route, '/clients')) {
    if ($authUser['role'] === 'ADMIN') {
        jsonResponse([
            'disabled' => true,
            'clients' => [
                [
                    'id' => 'cli_001',
                    'user_id' => 'usr_client_001',
                    'company' => 'Επιχείρηση Demo Α.Ε.',
                    'phone' => '210 0000001',
                    'user' => ['id' => 'usr_client_001', 'name' => 'Πελάτης Demo', 'email' => 'client@saek-demo.gr'],
                ],
                [
                    'id' => 'cli_002',
                    'user_id' => 'usr_student_001',
                    'company' => 'Σπουδαστής SAEK',
                    'phone' => '210 0000002',
                    'user' => ['id' => 'usr_student_001', 'name' => 'Σπουδαστής SAEK', 'email' => 'student@saek-demo.gr'],
                ],
            ],
            'client' => null,
        ]);
    }
    jsonResponse(['disabled' => true, 'clients' => [], 'client' => null]);
}
if (str_starts_with($route, '/events')) {
    jsonResponse(['disabled' => true, 'events' => []]);
}
if (str_starts_with($route, '/messages')) {
    jsonResponse(['disabled' => true, 'conversations' => [], 'messages' => []]);
}
if (str_starts_with($route, '/notifications')) {
    $stmt = $db->prepare('
        SELECT id, title, body, type, is_read, created_at
        FROM notifications
        WHERE user_id = :user_id
        ORDER BY created_at DESC
    ');
    $stmt->execute([':user_id' => $authUser['id']]);
    $rows = $stmt->fetchAll();

    $notifications = array_map(static fn(array $row): array => [
        'id' => $row['id'],
        'title' => $row['title'],
        'body' => $row['body'],
        'type' => $row['type'],
        'read' => (bool) $row['is_read'],
        'created_at' => str_replace(' ', 'T', $row['created_at']) . 'Z',
    ], $rows);

    jsonResponse(['disabled' => true, 'notifications' => $notifications]);
}
if (str_starts_with($route, '/ledger')) {
    $balance = match ($userEmail) {
        'client@saek-demo.gr' => 350.00,
        'student@saek-demo.gr' => 250.00,
        default => 0.00,
    };

    jsonResponse([
        'disabled' => true,
        'connected' => true,
        'total_debit' => $balance,
        'total_credit' => 0.00,
        'balance' => $balance,
        'found' => false,
        'entries' => [],
    ]);
}

jsonResponse(['error' => 'Η λειτουργία είναι απενεργοποιημένη στην εκπαιδευτική έκδοση.'], 403);
