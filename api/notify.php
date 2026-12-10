<?php
// Cron, every 5 minutes: e-mail the recipients whose pigeon has landed.
// LWS cron command: php /chemin/vers/api.divertydev.com/notify.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$cfg = require __DIR__ . '/../../configs/pigeon-config.php';
$db = new PDO($cfg['db_dsn'], $cfg['db_user'], $cfg['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$db->exec("SET time_zone = '+00:00'");

$due = $db->query("SELECT id, notify_to FROM pigeons
    WHERE notify_channel = 'email' AND notified_at IS NULL AND notify_to IS NOT NULL AND arrive_at <= UTC_TIMESTAMP()
    LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);
$done = $db->prepare('UPDATE pigeons SET notified_at = UTC_TIMESTAMP(), notify_to = NULL WHERE id = ?');

foreach ($due as $p) {
    $link = $cfg['site'] . '/p/' . $p['id'];
    $html = '<p style="font-family:Georgia,serif;font-size:20px">Votre pigeon voyageur vient d\'arriver 🕊️</p>'
          . '<p>Quelqu\'un vous a envoyé un message par PigeonExpress. Il vous attend ici :</p>'
          . '<p><a href="' . htmlspecialchars($link) . '" style="background:#b4232c;color:#fff;padding:12px 20px;border-radius:10px;text-decoration:none">Ouvrir la lettre</a></p>';
    $ch = curl_init('https://api.brevo.com/v3/smtp/email');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => ['api-key: ' . $cfg['brevo_key'], 'Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_POSTFIELDS => json_encode([
            'sender' => ['name' => 'PigeonExpress', 'email' => $cfg['mail_from']],
            'to' => [['email' => $p['notify_to']]],
            'subject' => 'Un pigeon voyageur est arrivé pour vous',
            'htmlContent' => $html,
        ]),
    ]);
    curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($status >= 200 && $status < 300) {
        $done->execute([$p['id']]); // also erases the address
    } else {
        fwrite(STDERR, "pigeon {$p['id']}: Brevo HTTP $status\n"); // retried at next run
    }
}
