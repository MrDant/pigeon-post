<?php
// PigeonExpress short links.
//   POST {payload, arrive_at, notify_email?} → {id}
//   GET  ?id=abc12345                        → {payload}
// The message itself stays encrypted in `payload`, as in the long links.

const PIGEON_CONFIG = __DIR__ . '/../pigeon-config.php'; // next to the subdomain folder, outside the web root
$cfg = require PIGEON_CONFIG;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store'); // the host's Varnish must not keep answers
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $cfg['origins'], true)) {
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Headers: Content-Type');
    header('Vary: Origin');
}
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

function reply(int $code, array $body): void {
    http_response_code($code);
    echo json_encode($body);
    exit;
}

$db = new PDO($cfg['db_dsn'], $cfg['db_user'], $cfg['db_pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$db->exec("SET time_zone = '+00:00'"); // every date is UTC

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'] ?? '';
    if (!preg_match('/^[A-Za-z0-9]{8}$/', $id)) reply(400, ['error' => 'id']);
    $q = $db->prepare('SELECT payload FROM pigeons WHERE id = ?');
    $q->execute([$id]);
    $payload = $q->fetchColumn();
    $payload === false ? reply(404, ['error' => 'not_found']) : reply(200, ['payload' => $payload]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405, ['error' => 'method']);
if ($origin && !in_array($origin, $cfg['origins'], true)) reply(403, ['error' => 'origin']);

$in = json_decode(file_get_contents('php://input', false, null, 0, 20000), true);
$payload = $in['payload'] ?? '';
$arrive = strtotime($in['arrive_at'] ?? '');
$email = trim($in['notify_email'] ?? '');

// ponytail: size and date checks only; add a per-IP rate limit (table or file) if the API gets abused.
if (!is_string($payload) || !preg_match('/^[A-Za-z0-9_-]{20,8000}$/', $payload)) reply(400, ['error' => 'payload']);
if (!$arrive || $arrive < time() - 60 || $arrive > time() + 366 * 86400) reply(400, ['error' => 'arrive_at']);
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) reply(400, ['error' => 'email']);

$alphabet = 'abcdefghijkmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // no 0/O, 1/l/I
$insert = $db->prepare('INSERT INTO pigeons (id, payload, arrive_at, notify_channel, notify_to) VALUES (?, ?, ?, ?, ?)');
for ($try = 0; $try < 5; $try++) {
    $id = '';
    for ($i = 0; $i < 8; $i++) $id .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    try {
        $insert->execute([$id, $payload, gmdate('Y-m-d H:i:s', $arrive), $email ? 'email' : 'none', $email ?: null]);
        reply(201, ['id' => $id]);
    } catch (PDOException $e) {
        if ($e->getCode() !== '23000') throw $e; // 23000 = duplicate id: draw again
    }
}
reply(500, ['error' => 'id']);
