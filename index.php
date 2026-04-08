<?php
declare(strict_types=1);

$buttonsTop = [
    [
        'name' => 'Delta All',
        'icon' => 'ics/da.png',
        'href' => 'delta_all.php',
    ],
    [
        'name' => 'Delta Group',
        'icon' => 'ics/dg.png',
        'href' => 'delta_group.php',
    ],
];

$buttonsBottom = [
    [
        'name' => 'Themes',
        'icon' => 'ics/themes.png',
        'href' => 'themes.php',
    ],
    [
        'name' => 'Patterns',
        'icon' => 'ics/pattern.png',
        'href' => 'patterns.php',
    ],
    [
        'name' => 'Settings',
        'icon' => 'ics/settings.png',
        'href' => 'settings.php',
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lights Home</title>
    <style>
:root {
    --bg: #0b0b0d;
    --panel: #15161a;
    --panel-hover: #1c1e24;
    --border: #2a2d36;
    --text: #f2f2f2;
    --muted: #9aa3b2;
    --gap: 24px;
    --radius: 22px;
    --shadow: 0 18px 50px rgba(0, 0, 0, 0.45);
}
* { box-sizing: border-box; }
html, body {
    margin: 0;
    min-height: 100%;
    background: var(--bg);
    color: var(--text);
    font-family: Arial, Helvetica, sans-serif;
}
body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 28px;
}
.home-shell {
    width: min(1200px, 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: var(--gap);
}
.button-row {
    width: 100%;
    display: flex;
    justify-content: center;
    gap: var(--gap);
    flex-wrap: wrap;
}
.img-button {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 384px;
    height: 150px;
    padding: 10px 14px 28px;
    border-radius: var(--radius);
    border: 1px solid var(--border);
    background: linear-gradient(180deg, #181a20 0%, #121318 100%);
    box-shadow: var(--shadow);
    text-decoration: none;
    transition: transform 0.15s ease, background 0.15s ease, border-color 0.15s ease;
    position: relative;
    overflow: hidden;
}
.img-button:hover {
    transform: translateY(-2px);
    background: linear-gradient(180deg, #1d2028 0%, #151820 100%);
    border-color: #3b404c;
}
.img-button:active { transform: translateY(0); }
.img-button img {
    display: block;
    width: auto;
    height: 100px;
    max-width: 90%;
    object-fit: contain;
    pointer-events: none;
    user-select: none;
}
.img-button .label {
    position: absolute;
    left: 18px;
    right: 18px;
    bottom: 10px;
    text-align: center;
    font-size: 0.95rem;
    color: var(--muted);
    letter-spacing: 0.04em;
}
@media (max-width: 980px) {
    .img-button { width: 320px; height: 135px; }
    .img-button img { height: 86px; }
}
@media (max-width: 700px) {
    body { padding: 16px; }
    .home-shell, .button-row { gap: 16px; }
    .img-button {
        width: 100%;
        height: 120px;
        border-radius: 18px;
    }
    .img-button img { height: 72px; }
}
    </style>
</head>
<body>
    <main class="home-shell">
        <section class="button-row">
            <?php foreach ($buttonsTop as $button): ?>
                <a class="img-button" href="<?= htmlspecialchars($button['href'], ENT_QUOTES, 'UTF-8') ?>">
                    <img
                        src="<?= htmlspecialchars($button['icon'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($button['name'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <span class="label"><?= htmlspecialchars($button['name'], ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            <?php endforeach; ?>
        </section>

        <section class="button-row">
            <?php foreach ($buttonsBottom as $button): ?>
                <a class="img-button" href="<?= htmlspecialchars($button['href'], ENT_QUOTES, 'UTF-8') ?>">
                    <img
                        src="<?= htmlspecialchars($button['icon'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($button['name'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <span class="label"><?= htmlspecialchars($button['name'], ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>
