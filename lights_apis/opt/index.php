<?php
declare(strict_types=1);
require_once __DIR__ . '/../db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT * FROM options WHERE id = 1 LIMIT 1");
    $row = $stmt->fetch();

    respond([
        'ok' => true,
        'data' => $row ?: null
    ]);
}

if ($method === 'POST') {
    $data = getJsonInput();

    if ($data === null) {
        respond(['ok' => false, 'error' => 'Missing JSON body'], 400);
    }

    $stmt = $pdo->prepare("
        INSERT INTO options (id, auto, `on`, theme, pattern)
        VALUES (1, :auto, :on, :theme, :pattern)
        ON DUPLICATE KEY UPDATE
            auto = VALUES(auto),
            `on` = VALUES(`on`),
            theme = VALUES(theme),
            pattern = VALUES(pattern)
    ");

    $stmt->execute([
        ':auto' => (int)$data['auto'],
        ':on' => (int)$data['on'],
        ':theme' => (int)$data['theme'],
        ':pattern' => (int)$data['pattern'],
    ]);

    respond([
        'ok' => true,
        'data' => [
            'id' => 1,
            'auto' => (int)$data['auto'],
            'on' => (int)$data['on'],
            'theme' => (int)$data['theme'],
            'pattern' => (int)$data['pattern'],
        ]
    ]);
}

respond(['ok' => false, 'error' => 'Method not allowed'], 405);
