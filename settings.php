<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';

$flash = '';
$options = [
    'auto' => 0,
    'on' => 0,
    'theme' => 0,
    'pattern' => 0,
];

try {
    $options = getOptions($pdo);
} catch (Throwable $e) {
    $flash = 'Could not load options from database.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['toggle_auto'])) {
            $newValue = ((int)$options['auto'] === 1) ? 0 : 1;
            updateOptionField($pdo, 'auto', $newValue);
            header('Location: settings.php?updated=auto');
            exit;
        }

        if (isset($_POST['toggle_lights'])) {
            $newValue = ((int)$options['on'] === 1) ? 0 : 1;
            updateOptionField($pdo, 'on', $newValue);
            header('Location: settings.php?updated=lights');
            exit;
        }

        if (isset($_POST['done'])) {
            header('Location: index.php');
            exit;
        }
    } catch (Throwable $e) {
        $flash = 'Failed to update settings.';
    }
}

if (isset($_GET['updated'])) {
    if ($_GET['updated'] === 'auto') {
        $flash = 'Auto setting updated.';
    } elseif ($_GET['updated'] === 'lights') {
        $flash = 'Light power updated.';
    } else {
        $flash = 'Updated.';
    }
}

try {
    $options = getOptions($pdo);
} catch (Throwable $e) {
    // keep previous/default values
}

$autoOn = ((int)$options['auto'] === 1);
$lightsOn = ((int)$options['on'] === 1);

renderPageStart('Settings');
?>

<?php if ($flash !== ''): ?>
    <div class="flash"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<div class="button-row">
    <?php
    iconButtonForm(
        'toggle_auto',
        $autoOn ? 'ics/auto_on.png' : 'ics/auto_off.png',
        256
    );

    iconButtonForm(
        'toggle_lights',
        $lightsOn ? 'ics/lights_on.png' : 'ics/lights_off.png',
        256
    );
    ?>

    <div style="display:flex; flex-direction:column; align-items:center; gap:10px;">
        <div class="icon-button disabled" style="cursor:not-allowed; opacity:.45;">
            <img src="ics/bluetooth_off.png" alt="" style="width: 256px; height: 256px;">
        </div>
        <div style="max-width:220px; text-align:center; color:#9aa3b2; font-size:0.95rem; line-height:1.35;">
            Bluetooth can only be turned on from Controller
        </div>
    </div>
</div>

<div class="button-row">
    <?php linkIconButton('themes.php?mode=schedule', 'ics/theme_control.png', 196); ?>
</div>

<div class="ok-wrap">
    <?php iconButtonForm('done', 'ics/ok.png', 96); ?>
</div>

<?php renderPageEnd(); ?>
