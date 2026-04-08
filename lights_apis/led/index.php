<?php
declare(strict_types=1);
require_once __DIR__ . '/../db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT * FROM led_info ORDER BY led_group, led_name");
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
        INSERT INTO led_info (
            led_name, led_group,
            pin_red, red_value,
            pin_grn, grn_value,
            pin_blu, blu_value
        ) VALUES (
            :led_name, :led_group,
            :pin_red, :red_value,
            :pin_grn, :grn_value,
            :pin_blu, :blu_value
        )
        ON DUPLICATE KEY UPDATE
            led_group = VALUES(led_group),
            pin_red   = VALUES(pin_red),
            red_value = VALUES(red_value),
            pin_grn   = VALUES(pin_grn),
            grn_value = VALUES(grn_value),
            pin_blu   = VALUES(pin_blu),
            blu_value = VALUES(blu_value)
    ";

    $stmt = $pdo->prepare($sql);

    if (array_is_list($data)) {
        $pdo->beginTransaction();
        try {
            $pdo->exec("TRUNCATE TABLE led_info");

            foreach ($data as $row) {
                $stmt->execute([
                    ':led_name'  => $row['led_name'],
                    ':led_group' => (int)$row['led_group'],
                    ':pin_red'   => (int)$row['pin_red'],
                    ':red_value' => (int)$row['red_value'],
                    ':pin_grn'   => (int)$row['pin_grn'],
                    ':grn_value' => (int)$row['grn_value'],
                    ':pin_blu'   => (int)$row['pin_blu'],
                    ':blu_value' => (int)$row['blu_value'],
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
                'error' => 'Failed replacing led_info',
                'details' => $e->getMessage()
            ], 500);
        }
    } else {
        $stmt->execute([
            ':led_name'  => $data['led_name'],
            ':led_group' => (int)$data['led_group'],
            ':pin_red'   => (int)$data['pin_red'],
            ':red_value' => (int)$data['red_value'],
            ':pin_grn'   => (int)$data['pin_grn'],
            ':grn_value' => (int)$data['grn_value'],
            ':pin_blu'   => (int)$data['pin_blu'],
            ':blu_value' => (int)$data['blu_value'],
        ]);

        respond([
            'ok' => true,
            'mode' => 'upsert_one',
            'data' => $data
        ]);
    }
}

respond(['ok' => false, 'error' => 'Method not allowed'], 405);
