<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';

$flash = '';

$rows = [
    [
        ['id' => 1, 'icon' => 'ics/combination.png'],
        ['id' => 2, 'icon' => 'ics/chase.png'],
        ['id' => 3, 'icon' => 'ics/comet.png'],
        ['id' => 4, 'icon' => 'ics/waves.png'],
    ],
    [
        ['id' => 5, 'icon' => 'ics/sloglo.png'],
        ['id' => 6, 'icon' => 'ics/twinkle.png'],
        ['id' => 7, 'icon' => 'ics/fade.png'],
        ['id' => 8, 'icon' => 'ics/alternate.png'],
    ],
    [
        ['id' => 0, 'icon' => 'ics/off.png'],
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['pattern_id'])) {
        $patternId = max(0, min(8, (int)$_POST['pattern_id']));
        updatePatternSelection($pdo, $patternId);
        header('Location: patterns.php?updated=1');
        exit;
    }

    if (isset($_POST['done'])) {
        header('Location: index.php');
        exit;
    }
}

$options = getOptions($pdo);
$currentPattern = (int)$options['pattern'];

if (isset($_GET['updated'])) {
    $flash = 'Pattern updated.';
}

renderPageStart('Patterns');
?>

<?php if ($flash !== ''): ?>
    <div class="flash"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php foreach ($rows as $row): ?>
    <div class="button-row">
        <?php foreach ($row as $button): ?>
            <?php
            iconButtonForm(
                'pick_pattern',
                $button['icon'],
                160,
                ['pattern_id' => $button['id']],
                $currentPattern === $button['id']
            );
            ?>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<div class="ok-wrap">
    <?php iconButtonForm('done', 'ics/ok.png', 96); ?>
</div>

<?php renderPageEnd(); ?>
