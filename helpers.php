<?php
declare(strict_types=1);

function getOptions(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT id, `auto`, `on`, theme, pattern FROM options LIMIT 1");
    $row = $stmt->fetch();

    if (!$row) {
        throw new RuntimeException('No options row found.');
    }

    return $row;
}

function updateOptionField(PDO $pdo, string $field, $value): void
{
    $allowed = ['auto', 'on', 'theme', 'pattern'];
    if (!in_array($field, $allowed, true)) {
        throw new InvalidArgumentException('Invalid options field.');
    }

    $sql = "UPDATE options SET `$field` = :value WHERE id = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['value' => $value]);
}

function updateThemeSelection(PDO $pdo, int $themeId): void
{
    $stmt = $pdo->prepare("UPDATE options SET theme = :theme WHERE id = 1");
    $stmt->execute(['theme' => $themeId]);
}

function updatePatternSelection(PDO $pdo, int $patternId): void
{
    $stmt = $pdo->prepare("UPDATE options SET pattern = :pattern WHERE id = 1");
    $stmt->execute(['pattern' => $patternId]);
}

function updateAllLeds(PDO $pdo, int $r, int $g, int $b): void
{
    $stmt = $pdo->prepare("
        UPDATE led_info
        SET red_value = :r,
            grn_value = :g,
            blu_value = :b
    ");
    $stmt->execute([
        'r' => $r,
        'g' => $g,
        'b' => $b,
    ]);
}

function updateGroupLeds(PDO $pdo, int $group, int $r, int $g, int $b): void
{
    $stmt = $pdo->prepare("
        UPDATE led_info
        SET red_value = :r,
            grn_value = :g,
            blu_value = :b
        WHERE led_group = :grp
    ");
    $stmt->execute([
        'r' => $r,
        'g' => $g,
        'b' => $b,
        'grp' => $group,
    ]);
}

function getFirstLedColor(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT red_value, grn_value, blu_value
        FROM led_info
        ORDER BY led_name
        LIMIT 1
    ");
    $row = $stmt->fetch();

    if (!$row) {
        return ['red_value' => 255, 'grn_value' => 255, 'blu_value' => 255];
    }

    return $row;
}

function getGroupLedColor(PDO $pdo, int $group): array
{
    $stmt = $pdo->prepare("
        SELECT red_value, grn_value, blu_value
        FROM led_info
        WHERE led_group = :grp
        ORDER BY led_name
        LIMIT 1
    ");
    $stmt->execute(['grp' => $group]);
    $row = $stmt->fetch();

    if (!$row) {
        return ['red_value' => 255, 'grn_value' => 255, 'blu_value' => 255];
    }

    return $row;
}
