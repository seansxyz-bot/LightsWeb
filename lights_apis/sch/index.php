<?php
declare(strict_types=1);
require_once __DIR__ . '/../db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT * FROM schedule ORDER BY theme_id");
    respond([
        'ok' => true,
        'count' => $stmt->rowCount(),
        'data' => $stmt->fetchAll()
    ]);
}

if ($method === 'POST') {
    $data = getJsonInput();

    if ($data === null) {
        respond(['ok' => false, 'error' => 'Missing JSON body'], 400);
    }

    $sql = "
        INSERT INTO schedule (
            theme_id, theme_name, theme_enabled,
            start_date, start_time, end_date, end_time
        ) VALUES (
            :theme_id, :theme_name, :theme_enabled,
            :start_date, :start_time, :end_date, :end_time
        )
        ON DUPLICATE KEY UPDATE
            theme_name = VALUES(theme_name),
            theme_enabled = VALUES(theme_enabled),
            start_date = VALUES(start_date),
            start_time = VALUES(start_time),
            end_date = VALUES(end_date),
            end_time = VALUES(end_time)
    ";

    $stmt = $pdo->prepare($sql);

    if (array_is_list($data)) {
        $pdo->beginTransaction();
        try {
            $pdo->exec("TRUNCATE TABLE schedule");

            foreach ($data as $row) {
                $stmt->execute([
                    ':theme_id' => (int)$row['theme_id'],
                    ':theme_name' => $row['theme_name'],
                    ':theme_enabled' => (int)$row['theme_enabled'],
                    ':start_date' => $row['start_date'],
                    ':start_time' => $row['start_time'],
                    ':end_date' => $row['end_date'],
                    ':end_time' => $row['end_time'],
                ]);
            }

            $pdo->commit();
            respond([
                'ok' => true,
                'mode' => 'replace_all',
                'count' => count($data)
            ]);
        } catch (Throwable $e) {
            $pdo->rollBack();
            respond([
                'ok' => false,
                'error' => 'Failed replacing schedule',
                'details' => $e->getMessage()
            ], 500);
        }
    } else {
        $stmt->execute([
            ':theme_id' => (int)$data['theme_id'],
            ':theme_name' => $data['theme_name'],
            ':theme_enabled' => (int)$data['theme_enabled'],
            ':start_date' => $data['start_date'],
            ':start_time' => $data['start_time'],
            ':end_date' => $data['end_date'],
            ':end_time' => $data['end_time'],
        ]);

        respond([
            'ok' => true,
            'mode' => 'upsert_one',
            'data' => $data
        ]);
    }
}

respond(['ok' => false, 'error' => 'Method not allowed'], 405);
