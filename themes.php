<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';

$mode = ($_GET['mode'] ?? '') === 'schedule' ? 'schedule' : 'normal';
$schedulerMode = ($mode === 'schedule');
$flash = '';

if ($schedulerMode) {
    $rows = [
        [
            ['id' => 1, 'icon' => 'ics/newyear.png'],
            ['id' => 2, 'icon' => 'ics/valentine.png'],
            ['id' => 3, 'icon' => 'ics/dad.png'],
            ['id' => 4, 'icon' => 'ics/spd.png'],
        ],
        [
            ['id' => 5, 'icon' => 'ics/sean.png'],
            ['id' => 6, 'icon' => 'ics/easter.png'],
            ['id' => 7, 'icon' => 'ics/memorial.png'],
            ['id' => 8, 'icon' => 'ics/july4.png'],
            ['id' => 9, 'icon' => 'ics/anniversary.png'],
        ],
        [
            ['id' => 10, 'icon' => 'ics/mom.png'],
            ['id' => 11, 'icon' => 'ics/labor.png'],
            ['id' => 12, 'icon' => 'ics/halloween.png'],
            ['id' => 13, 'icon' => 'ics/thanksgiving.png'],
            ['id' => 14, 'icon' => 'ics/christmas.png'],
        ],
        [
            ['id' => 16, 'icon' => 'ics/seahawks.png'],
            ['id' => 17, 'icon' => 'ics/kraken.png'],
            ['id' => 18, 'icon' => 'ics/mariners.png'],
        ],
    ];
} else {
    $rows = [
        [
            ['id' => 0, 'icon' => 'ics/none.png'],
            ['id' => 1, 'icon' => 'ics/newyear.png'],
            ['id' => 2, 'icon' => 'ics/valentine.png'],
            ['id' => 3, 'icon' => 'ics/dad.png'],
            ['id' => 4, 'icon' => 'ics/spd.png'],
        ],
        [
            ['id' => 5, 'icon' => 'ics/sean.png'],
            ['id' => 6, 'icon' => 'ics/easter.png'],
            ['id' => 7, 'icon' => 'ics/memorial.png'],
            ['id' => 8, 'icon' => 'ics/july4.png'],
            ['id' => 9, 'icon' => 'ics/anniversary.png'],
        ],
        [
            ['id' => 10, 'icon' => 'ics/mom.png'],
            ['id' => 11, 'icon' => 'ics/labor.png'],
            ['id' => 12, 'icon' => 'ics/halloween.png'],
            ['id' => 13, 'icon' => 'ics/thanksgiving.png'],
            ['id' => 14, 'icon' => 'ics/christmas.png'],
        ],
        [
            ['id' => 15, 'icon' => 'ics/cops.png'],
            ['id' => 16, 'icon' => 'ics/seahawks.png'],
            ['id' => 17, 'icon' => 'ics/kraken.png'],
            ['id' => 18, 'icon' => 'ics/mariners.png'],
        ],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$schedulerMode && isset($_POST['theme_id'])) {
        $themeId = max(0, min(18, (int)$_POST['theme_id']));
        updateThemeSelection($pdo, $themeId);
        header('Location: themes.php?updated=1');
        exit;
    }

    if (isset($_POST['done'])) {
        header('Location: ' . ($schedulerMode ? 'settings.php' : 'index.php'));
        exit;
    }
}

$options = getOptions($pdo);
$currentTheme = (int)$options['theme'];

if (isset($_GET['updated'])) {
    $flash = 'Theme updated.';
}

renderPageStart($schedulerMode ? 'Theme Control' : 'Themes');
?>

<?php if ($flash !== ''): ?>
    <div class="flash"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php foreach ($rows as $row): ?>
    <div class="button-row">
        <?php foreach ($row as $button): ?>
            <?php if ($schedulerMode): ?>
                <?php linkIconButton('theme_scheduler.php?theme_id=' . urlencode((string)$button['id']), $button['icon'], 160); ?>
            <?php else: ?>
                <?php
                iconButtonForm(
                    'pick_theme',
                    $button['icon'],
                    160,
                    ['theme_id' => $button['id']],
                    $currentTheme === $button['id']
                );
                ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<div class="ok-wrap">
    <?php iconButtonForm('done', 'ics/ok.png', 96); ?>
</div>

<?php renderPageEnd(); ?>
