<?php
declare(strict_types=1);

header('Content-Type: application/json');

$raw = file_get_contents('php://input');

if ($raw === false || trim($raw) === '') {
    http_response_code(400);
    echo json_encode([
        'ok' => false,
        'error' => 'No JSON body received'
    ]);
    exit;
}

$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode([
        'ok' => false,
        'error' => 'Invalid JSON'
    ]);
    exit;
}

// temp debug log
file_put_contents(
    __DIR__ . '/sync_debug.json',
    json_encode($data, JSON_PRETTY_PRINT) . PHP_EOL . str_repeat('-', 60) . PHP_EOL,
    FILE_APPEND
);

require_once __DIR__ . '/../../lights_config.php';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Database connection failed',
        'details' => $e->getMessage()
    ]);
    exit;
}

$received = [
    'options' => false,
    'leds' => false,
    'schedules' => false,
];

$counts = [
    'options' => 0,
    'leds' => 0,
    'schedules' => 0,
];

try {
    $pdo->beginTransaction();

    // -------------------------------------------------
    // OPTIONS
    // singleton table: update existing row, insert if empty
    // -------------------------------------------------
    if (isset($data['options']) && is_array($data['options'])) {
        $received['options'] = true;
        $opt = $data['options'];

        $auto    = (int)($opt['sensor'] ?? 0);
        $on      = (int)($opt['on'] ?? 0);
        $theme   = (int)($opt['theme'] ?? 0);
        $pattern = (int)($opt['ptrn'] ?? 0);

        $rowCount = (int)$pdo->query("SELECT COUNT(*) FROM options")->fetchColumn();

        if ($rowCount === 0) {
            $stmt = $pdo->prepare("
                INSERT INTO options (`auto`, `on`, theme, pattern)
                VALUES (:auto, :on, :theme, :pattern)
            ");
        } else {
            $stmt = $pdo->prepare("
                UPDATE options
                SET `auto` = :auto,
                    `on` = :on,
                    theme = :theme,
                    pattern = :pattern
            ");
        }

        $stmt->execute([
            ':auto'    => $auto,
            ':on'      => $on,
            ':theme'   => $theme,
            ':pattern' => $pattern,
        ]);

        // Safety cleanup: if somehow multiple rows exist, keep exactly one.
        $rowCount = (int)$pdo->query("SELECT COUNT(*) FROM options")->fetchColumn();
        if ($rowCount > 1) {
            $pdo->exec("DELETE FROM options LIMIT " . ($rowCount - 1));
        }

        $counts['options'] = 1;
    }

    // -------------------------------------------------
    // LEDS
    // requires UNIQUE KEY on led_name
    // -------------------------------------------------
    if (isset($data['leds']) && is_array($data['leds'])) {
        $received['leds'] = true;

        $stmt = $pdo->prepare("
            INSERT INTO led_info (
                led_name,
                led_group,
                pin_red,
                red_value,
                pin_grn,
                grn_value,
                pin_blu,
                blu_value
            )
            VALUES (
                :led_name,
                :led_group,
                :pin_red,
                :red_value,
                :pin_grn,
                :grn_value,
                :pin_blu,
                :blu_value
            )
            ON DUPLICATE KEY UPDATE
                led_group = VALUES(led_group),
                pin_red   = VALUES(pin_red),
                red_value = VALUES(red_value),
                pin_grn   = VALUES(pin_grn),
                grn_value = VALUES(grn_value),
                pin_blu   = VALUES(pin_blu),
                blu_value = VALUES(blu_value)
        ");

        foreach ($data['leds'] as $led) {
            if (!is_array($led)) {
                continue;
            }

            $ledName = trim((string)($led['name'] ?? ''));
            if ($ledName === '') {
                continue;
            }

            $stmt->execute([
                ':led_name'  => $ledName,
                ':led_group' => (int)($led['group'] ?? 0),
                ':pin_red'   => (int)($led['redPin'] ?? 0),
                ':red_value' => (int)($led['redVal'] ?? 0),
                ':pin_grn'   => (int)($led['grnPin'] ?? 0),
                ':grn_value' => (int)($led['grnVal'] ?? 0),
                ':pin_blu'   => (int)($led['bluPin'] ?? 0),
                ':blu_value' => (int)($led['bluVal'] ?? 0),
            ]);

            $counts['leds']++;
        }
    }

    // -------------------------------------------------
    // SCHEDULES
    // requires UNIQUE KEY on theme_id
    // -------------------------------------------------
    if (isset($data['schedules']) && is_array($data['schedules'])) {
        $received['schedules'] = true;

        $stmt = $pdo->prepare("
            INSERT INTO schedule (
                theme_id,
                theme_name,
                theme_enabled,
                start_date,
                start_time,
                end_date,
                end_time
            )
            VALUES (
                :theme_id,
                :theme_name,
                :theme_enabled,
                :start_date,
                :start_time,
                :end_date,
                :end_time
            )
            ON DUPLICATE KEY UPDATE
                theme_name    = VALUES(theme_name),
                theme_enabled = VALUES(theme_enabled),
                start_date    = VALUES(start_date),
                start_time    = VALUES(start_time),
                end_date      = VALUES(end_date),
                end_time      = VALUES(end_time)
        ");

        foreach ($data['schedules'] as $sch) {
            if (!is_array($sch)) {
                continue;
            }

            if (!isset($sch['themeID'])) {
                continue;
            }

            $stmt->execute([
                ':theme_id'      => (int)$sch['themeID'],
                ':theme_name'    => (string)($sch['name'] ?? ''),
                ':theme_enabled' => (int)($sch['enabled'] ?? 0),
                ':start_date'    => (string)($sch['sDate'] ?? ''),
                ':start_time'    => (string)($sch['sTime'] ?? ''),
                ':end_date'      => (string)($sch['eDate'] ?? ''),
                ':end_time'      => (string)($sch['eTime'] ?? ''),
            ]);

            $counts['schedules']++;
        }
    }
file_put_contents(
    __DIR__ . '/sync_steps.log',
    date('Y-m-d H:i:s') .
    " received=" . json_encode($received) .
    " counts=" . json_encode($counts) . PHP_EOL,
    FILE_APPEND
);
    $pdo->commit();

    echo json_encode([
        'ok' => true,
        'message' => 'Sync processed',
        'device' => $data['device'] ?? null,
        'received' => $received,
        'counts' => $counts
    ]);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Sync failed',
        'details' => $e->getMessage(),
        'received' => $received,
        'counts' => $counts
    ]);
}
