<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';

$selectedGroup = 0;

if (isset($_GET['group'])) {
    $selectedGroup = (int)$_GET['group'];
}
$selectedGroup = max(0, min(2, $selectedGroup));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group = max(0, min(2, (int)($_POST['group'] ?? 0)));
    $r = max(0, min(255, (int)($_POST['r'] ?? 0)));
    $g = max(0, min(255, (int)($_POST['g'] ?? 0)));
    $b = max(0, min(255, (int)($_POST['b'] ?? 0)));

    updateGroupLeds($pdo, $group, $r, $g, $b);
    header('Location: delta_group.php?group=' . $group . '&updated=1');
    exit;
}

$current = getGroupLedColor($pdo, $selectedGroup);
$r0 = (int)$current['red_value'];
$g0 = (int)$current['grn_value'];
$b0 = (int)$current['blu_value'];

$message = '';
if (isset($_GET['updated'])) {
    $groupName = 'Cap';
    if ($selectedGroup === 1) {
        $groupName = 'Front';
    } elseif ($selectedGroup === 2) {
        $groupName = 'Back';
    }
    $message = $groupName . ' updated.';
}

renderPageStart('Delta Group');
?>

<style>
.card {
    width: min(1000px, 100%);
    background: linear-gradient(180deg, #181a20 0%, #121318 100%);
    border: 1px solid #2a2d36;
    border-radius: 22px;
    box-shadow: 0 18px 50px rgba(0,0,0,0.45);
    padding: 20px;
}
.msg {
    width: min(1000px, 100%);
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid #3b404c;
    background: #171a21;
    text-align: center;
}
.picker-header {
    font-size: 1.15rem;
    font-weight: bold;
    margin-bottom: 16px;
    text-align: center;
}
.field-row {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
}
.field-row label {
    display: flex;
    flex-direction: column;
    gap: 6px;
    color: #f2f2f2;
}
.field-row select {
    min-height: 42px;
    min-width: 180px;
    border-radius: 12px;
    border: 1px solid #2a2d36;
    background: #111318;
    color: #f2f2f2;
    padding: 10px 12px;
}
.picker-layout {
    display: grid;
    grid-template-columns: minmax(320px, 360px) minmax(240px, 1fr);
    gap: 24px;
    align-items: start;
}
.picker-left, .picker-right {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.rgb-inputs {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.rgb-inputs label {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.rgb-inputs input {
    min-height: 42px;
    min-width: 90px;
    border-radius: 12px;
    border: 1px solid #2a2d36;
    background: #111318;
    color: #f2f2f2;
    padding: 10px 12px;
}
.bottom-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 52px;
    padding: 12px 18px;
    border-radius: 16px;
    border: 1px solid #2a2d36;
    background: linear-gradient(180deg, #181a20 0%, #121318 100%);
    color: #f2f2f2;
    text-decoration: none;
    cursor: pointer;
}
.action-btn img {
    width: 30px;
    height: 30px;
    object-fit: contain;
}
.wheel-canvas, .bar-canvas {
    border: 1px solid #2a2d36;
    border-radius: 16px;
    background: #0d0f13;
    display: block;
}
@media (max-width: 860px) {
    .picker-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<?php if ($message !== ''): ?>
    <div class="msg"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<div class="card">
    <div class="picker-header">Change LED Group</div>

    <form method="get" style="margin-bottom: 18px;">
        <div class="field-row">
            <label>
                Group
                <select name="group" onchange="this.form.submit()" required>
                    <option value="0" <?= $selectedGroup === 0 ? 'selected' : '' ?>>Cap</option>
                    <option value="1" <?= $selectedGroup === 1 ? 'selected' : '' ?>>Front</option>
                    <option value="2" <?= $selectedGroup === 2 ? 'selected' : '' ?>>Back</option>
                </select>
            </label>
        </div>
    </form>

    <form method="post">
        <input type="hidden" name="group" value="<?= htmlspecialchars((string)$selectedGroup, ENT_QUOTES, 'UTF-8') ?>">

        <div class="picker-layout">
            <div class="picker-left">
                <canvas id="wheel" class="wheel-canvas" width="320" height="320"></canvas>
                <canvas id="bar" class="bar-canvas" width="320" height="36"></canvas>
            </div>

            <div class="picker-right">
                <div id="preview" style="width:100%; height:80px; border-radius:16px; border:1px solid #2a2d36;"></div>

                <div class="rgb-inputs">
                    <label>
                        Red
                        <input id="rInput" type="number" name="r" min="0" max="255" value="<?= htmlspecialchars((string)$r0, ENT_QUOTES, 'UTF-8') ?>" required>
                    </label>

                    <label>
                        Green
                        <input id="gInput" type="number" name="g" min="0" max="255" value="<?= htmlspecialchars((string)$g0, ENT_QUOTES, 'UTF-8') ?>" required>
                    </label>

                    <label>
                        Blue
                        <input id="bInput" type="number" name="b" min="0" max="255" value="<?= htmlspecialchars((string)$b0, ENT_QUOTES, 'UTF-8') ?>" required>
                    </label>
                </div>

                <div class="bottom-actions">
                    <button type="submit" class="action-btn">
                        <img src="ics/ok.png" alt="">
                        <span>Apply</span>
                    </button>

                    <a class="action-btn" href="index.php">
                        <img src="ics/cancel.png" alt="">
                        <span>Cancel</span>
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="assets/colorwheel.js"></script>
<script>
new HtmlColorWheelPicker({
    wheelId: 'wheel',
    barId: 'bar',
    rInputId: 'rInput',
    gInputId: 'gInput',
    bInputId: 'bInput',
    previewId: 'preview'
});
</script>

<?php renderPageEnd(); ?>
