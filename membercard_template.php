<?php
/**
 * Bootcamp theme: digital member card.
 * Included by lib/contents/member.inc.php (sec=membercard) for a logged-in member.
 * Available: $sysconf, $card_conf, $card_logo, $size and the member session data.
 */
if (!defined('INDEX_AUTH') || INDEX_AUTH != 1) {
    die('can not access this file directly');
}

require_once __DIR__ . '/parts/helpers.php';

$memberId = (string) ($_SESSION['mid'] ?? '');
$memberName = (string) ($_SESSION['m_name'] ?? '');
$memberType = (string) ($_SESSION['m_member_type'] ?? '');
$memberExpire = (string) ($_SESSION['m_expire_date'] ?? '');
$memberImage = trim((string) ($_SESSION['m_image'] ?? ''));
$memberInitial = mb_strtoupper(mb_substr($memberName, 0, 1));

$cardLabel = trim(strip_tags((string) ($card_conf['front_header1_text'] ?? ''), '<br>')) ?: __('Library Member Card');
$cardOwner = trim(strip_tags((string) ($card_conf['front_header2_text'] ?? ''), '<br>')) ?: ($sysconf['library_name'] ?? '');

$imagesDisk = \SLiMS\Filesystems\Storage::images();
$logo = $card_logo;
if (!empty($sysconf['logo_image']) && $imagesDisk->isExists($logoPath = 'default/' . $sysconf['logo_image'])) {
    $logo = SWB . 'lib/minigalnano/createthumb.php?filename=images/' . $logoPath . '&width=160';
}

$expireDate = '';
if ($memberExpire !== '') {
    $stamp = strtotime($memberExpire);
    $expireDate = $stamp ? date('d M Y', $stamp) : $memberExpire;
}
$isExpired = $memberExpire !== '' && strtotime($memberExpire) && strtotime($memberExpire) < strtotime('today');

$barcodeFile = SWB . IMG . '/barcodes/' . str_replace(' ', '_', $memberId) . '.png';
$barcodeSource = SWB . 'lib/phpbarcode/barcode.php?code=' . urlencode($memberId)
    . '&encoding=' . urlencode($sysconf['barcode_encoding'] ?? 'code128')
    . '&scale=' . (int) $size . '&mode=png';
?>
<!doctype html>
<html lang="<?= bc_e(str_replace('_', '-', $sysconf['default_lang'] ?? 'en_US')); ?>">
<head>
    <meta charset="utf-8">
    <title><?= bc_e(__('Library Member Card')); ?> | <?= bc_e($sysconf['library_name'] ?? ''); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #20202b;
            --muted: #85848d;
            --line: #ecebe8;
            --green: #a7cb98;
            --green-dark: #81ab73;
            --w: min(92vw, 560px);
        }

        * { box-sizing: border-box; }

        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 22px;
            margin: 0;
            padding: 28px 16px;
            background: #e9e9e8;
            color: var(--ink);
            font-family: 'DM Sans', Arial, sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .card {
            position: relative;
            width: var(--w);
            aspect-ratio: 85.6 / 54;
            overflow: hidden;
            border-radius: 1.6em;
            background: #fff;
            box-shadow: 0 24px 60px rgba(30, 30, 40, .18), 0 2px 0 rgba(255, 255, 255, .8) inset;
            font-size: calc(var(--w) / 36);
            display: grid;
            grid-template-rows: auto 1fr;
        }

        .card::before,
        .card::after {
            position: absolute;
            border-radius: 50%;
            content: '';
            pointer-events: none;
        }

        .card::before {
            top: -7em;
            right: -5em;
            width: 17em;
            height: 17em;
            background: rgba(167, 203, 152, .38);
        }

        .card::after {
            bottom: -9em;
            left: 12em;
            width: 15em;
            height: 15em;
            background: rgba(153, 156, 190, .2);
        }

        .card-head {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: .9em;
            padding: 1.1em 1.5em .3em;
        }

        .card-logo {
            width: 2.6em;
            height: 2.6em;
            flex: 0 0 2.6em;
            border-radius: .7em;
            object-fit: contain;
        }

        .card-owner {
            min-width: 0;
            flex: 1;
        }

        .card-owner strong {
            display: block;
            overflow: hidden;
            font-family: 'Manrope', sans-serif;
            font-size: 1.15em;
            font-weight: 800;
            letter-spacing: -.02em;
            line-height: 1.2;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .card-owner span {
            color: var(--muted);
            font-size: .72em;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .card-body {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 7.2em 1fr;
            gap: 1.4em;
            align-items: center;
            padding: .6em 1.5em 1.3em;
        }

        .card-photo {
            display: flex;
            width: 7.2em;
            height: 9.2em;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: .22em solid #fff;
            border-radius: 1em;
            background: #e4f0dc;
            box-shadow: 0 .6em 1.4em rgba(30, 30, 36, .16);
        }

        .card-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-photo span {
            font-family: 'Manrope', sans-serif;
            font-size: 3em;
            font-weight: 800;
        }

        .card-info {
            min-width: 0;
        }

        .card-name {
            margin: 0 0 .25em;
            overflow-wrap: anywhere;
            font-family: 'Manrope', sans-serif;
            font-size: 1.55em;
            font-weight: 800;
            letter-spacing: -.03em;
            line-height: 1.15;
        }

        .card-type {
            display: inline-block;
            padding: .15em .8em;
            border-radius: 999px;
            background: #e4f0dc;
            color: #3f6636;
            font-size: .8em;
            font-weight: 700;
        }

        .card-meta {
            display: flex;
            gap: 1.6em;
            margin: .9em 0 .8em;
        }

        .card-meta dt {
            color: var(--muted);
            font-size: .62em;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .card-meta dd {
            margin: .1em 0 0;
            font-size: 1em;
            font-weight: 700;
        }

        .card-meta dd.is-expired {
            color: #b4513a;
        }

        .card-barcode {
            display: inline-flex;
            min-width: 11em;
            min-height: 3.6em;
            align-items: center;
            justify-content: center;
            padding: .4em .9em;
            border: 1px solid var(--line);
            border-radius: .8em;
            background: #fff;
        }

        .card-barcode img {
            display: block;
            max-width: 100%;
            height: 2.8em;
            object-fit: contain;
        }

        .card-barcode img[hidden] {
            display: none;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            padding: 0 22px;
            border: 1px solid var(--ink);
            border-radius: 999px;
            background: var(--ink);
            color: #fff;
            cursor: pointer;
            font: 700 14px 'DM Sans', sans-serif;
            text-decoration: none;
        }

        .btn--ghost {
            border-color: #dedcd6;
            background: #fff;
            color: var(--ink);
        }

        .btn:hover { opacity: .88; }

        @media print {
            @page { size: 85.6mm 54mm; margin: 0; }

            :root { --w: 85.6mm; }

            body {
                display: block;
                min-height: 0;
                padding: 0;
                background: #fff;
            }

            .card { border-radius: 0; box-shadow: none; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
<article class="card" aria-label="<?= bc_e(__('Library Member Card')); ?>">
    <header class="card-head">
        <img class="card-logo" src="<?= bc_e($logo); ?>" alt="">
        <div class="card-owner">
            <strong><?= bc_e(strip_tags($cardOwner)); ?></strong>
            <span><?= bc_e(strip_tags($cardLabel)); ?></span>
        </div>
    </header>
    <div class="card-body">
        <div class="card-photo">
            <?php if ($memberImage !== ''): ?>
                <img src="<?= bc_e(bc_image_url($memberImage, 'persons', 300)); ?>" alt="<?= bc_e($memberName); ?>" onerror="this.replaceWith(Object.assign(document.createElement('span'), {textContent: '<?= bc_e($memberInitial); ?>'}))">
            <?php else: ?>
                <span><?= bc_e($memberInitial); ?></span>
            <?php endif; ?>
        </div>
        <div class="card-info">
            <h1 class="card-name"><?= bc_e($memberName); ?></h1>
            <?php if ($memberType !== ''): ?><span class="card-type"><?= bc_e($memberType); ?></span><?php endif; ?>
            <dl class="card-meta">
                <div><dt><?= bc_e(__('Member ID')); ?></dt><dd><?= bc_e($memberId); ?></dd></div>
                <?php if ($expireDate !== ''): ?>
                    <div><dt><?= bc_e(__('Expire Date')); ?></dt><dd class="<?= $isExpired ? 'is-expired' : ''; ?>"><?= bc_e($expireDate); ?></dd></div>
                <?php endif; ?>
            </dl>
            <div class="card-barcode"><img id="barcode" src="" alt="<?= bc_e(__('Barcode')); ?> <?= bc_e($memberId); ?>" hidden></div>
        </div>
    </div>
</article>

<div class="actions">
    <a class="btn btn--ghost" href="index.php?p=member"><?= bc_e(__('Back To Previous')); ?></a>
    <button class="btn" type="button" onclick="window.print()"><?= bc_e(__('Print')); ?></button>
</div>

<script>
    // The barcode image is generated on demand by the core barcode script, then loaded from images/barcodes.
    (function () {
        var image = document.getElementById('barcode');
        fetch(<?= json_encode($barcodeSource); ?>, { credentials: 'same-origin' })
            .then(function (response) {
                if (!response.ok) { throw new Error('barcode'); }
                image.src = <?= json_encode($barcodeFile); ?> + '?t=' + Date.now();
                image.hidden = false;
            })
            .catch(function () {
                image.parentNode.textContent = <?= json_encode($memberId); ?>;
            });
    }());
</script>
</body>
</html>
