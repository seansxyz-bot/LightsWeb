<?php
declare(strict_types=1);

function renderPageStart(string $title): void
{
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        :root {
            --bg: #0b0b0d;
            --panel: #15161a;
            --panel-hover: #1c1e24;
            --border: #2a2d36;
            --text: #f2f2f2;
            --muted: #9aa3b2;
            --gap: 20px;
            --radius: 22px;
            --shadow: 0 18px 50px rgba(0, 0, 0, 0.45);
            --active: #556070;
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
            justify-content: center;
            align-items: center;
            padding: 24px;
        }

        .page-shell {
            width: min(1200px, 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .button-row {
            width: 100%;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .img-button,
        .icon-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 22px;
            border: 1px solid var(--border);
            background: linear-gradient(180deg, #181a20 0%, #121318 100%);
            box-shadow: var(--shadow);
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.15s ease, background 0.15s ease, border-color 0.15s ease, opacity 0.15s ease;
            position: relative;
            overflow: hidden;
        }

        .img-button:hover,
        .icon-button:hover {
            transform: translateY(-2px);
            background: linear-gradient(180deg, #1d2028 0%, #151820 100%);
            border-color: #3b404c;
        }

        .img-button:active,
        .icon-button:active {
            transform: translateY(0);
        }

        .icon-button {
            padding: 0;
            background: transparent;
            border: none;
            box-shadow: none;
        }

        .icon-button img,
        .img-button img {
            display: block;
            width: auto;
            height: auto;
            max-width: 100%;
            object-fit: contain;
            pointer-events: none;
            user-select: none;
        }

        .img-button.disabled,
        .icon-button.disabled {
            opacity: 0.48;
            pointer-events: none;
            filter: grayscale(0.15);
        }

        .img-button.selected,
        .icon-button.selected {
            opacity: 0.48;
            pointer-events: none;
        }

        .ok-wrap {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-top: 8px;
        }

        .flash {
            width: min(800px, 100%);
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid #3b404c;
            background: #171a21;
            text-align: center;
        }

        .title {
            margin: 0 0 10px 0;
            color: var(--muted);
            font-size: 1rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        @media (max-width: 900px) {
            body { padding: 16px; }
            .page-shell { gap: 16px; }
            .button-row { gap: 8px; }
        }
    </style>
</head>
<body>
    <main class="page-shell">
<?php
}

function renderPageEnd(): void
{
?>
    </main>
</body>
</html>
<?php
}

function iconButtonForm(string $name, string $icon, int $size, array $hidden = [], bool $selected = false): void
{
    $classes = ['icon-button'];
    if ($selected) {
        $classes[] = 'selected';
    }
    ?>
    <form method="post" style="margin:0;">
        <?php foreach ($hidden as $k => $v): ?>
            <input type="hidden" name="<?= htmlspecialchars((string)$k, ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8') ?>">
        <?php endforeach; ?>
        <button class="<?= implode(' ', $classes) ?>" type="submit" name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" value="1">
            <img src="<?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>" alt="" style="width: <?= $size ?>px; height: <?= $size ?>px;">
        </button>
    </form>
    <?php
}

function linkIconButton(string $href, string $icon, int $size): void
{
    ?>
    <a class="icon-button" href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>">
        <img src="<?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>" alt="" style="width: <?= $size ?>px; height: <?= $size ?>px;">
    </a>
    <?php
}
