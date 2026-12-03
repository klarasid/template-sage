<?php
/**
 * Bootcamp theme: document head, page chrome and primary navigation.
 * Included by index_template.inc.php, so every variable defined there is in scope.
 */

$requestUri = urlencode(strip_tags(urldecode($_SERVER['REQUEST_URI'] ?? '')));
$host = $_SERVER['SERVER_NAME'] ?? '';
$favicon = SWB . 'webicon.ico';
if (!empty($sysconf['webicon']) && $imagesDisk->isExists($iconPath = 'default/' . $sysconf['webicon'])) {
    $favicon = SWB . 'lib/minigalnano/createthumb.php?filename=images/' . $iconPath . '&width=130';
}
$logoUrl = '';
if (!empty($sysconf['logo_image']) && $imagesDisk->isExists($logoPath = 'default/' . $sysconf['logo_image'])) {
    $logoUrl = SWB . 'lib/minigalnano/createthumb.php?filename=images/' . $logoPath . '&width=240';
}
$ogImage = $isDetail && !empty($image_src)
    ? '//' . $host . SWB . $image_src
    : ($logoUrl !== '' ? '//' . $host . $logoUrl : '');
$metaDescription = $isDetail && !empty($notes)
    ? bc_truncate($notes, 152)
    : $description;
$langCode = str_replace('_', '-', $sysconf['default_lang'] ?? 'en_US');
$langShort = strtoupper(explode('-', $langCode)[0]);
$basketCount = isset($_SESSION['m_mark_biblio']) && is_array($_SESSION['m_mark_biblio']) ? count($_SESSION['m_mark_biblio']) : 0;
$activeMenu = bc_active_menu();
$selectedLang = $_COOKIE['select_lang'] ?? ($sysconf['default_lang'] ?? 'en_US');
?>
<!doctype html>
<html lang="<?= bc_e($langCode); ?>">
<head>
    <meta charset="utf-8">
    <title><?= bc_e($browserTitle); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="<?= bc_e($metaDescription); ?>">
    <meta name="keywords" content="<?= bc_e($isDetail && !empty($subject) ? $subject : $librarySubtitle); ?>">
    <meta name="generator" content="<?= bc_e(SENAYAN_VERSION); ?>">
    <meta name="theme-color" content="#e9e9e8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta property="og:locale" content="<?= bc_e(str_replace('-', '_', $langCode)); ?>">
    <meta property="og:type" content="<?= $isDetail ? 'book' : 'website'; ?>">
    <meta property="og:title" content="<?= bc_e($browserTitle); ?>">
    <meta property="og:description" content="<?= bc_e($metaDescription); ?>">
    <meta property="og:url" content="//<?= bc_e($host) . $requestUri; ?>">
    <meta property="og:site_name" content="<?= bc_e($libraryName); ?>">
    <?php if ($ogImage !== ''): ?>
        <meta property="og:image" content="<?= bc_e($ogImage); ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= bc_e($browserTitle); ?>">
    <?= $metadata ?? ''; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $coreAssets; ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $coreAssets; ?>css/tailwind.min.css">
    <link rel="stylesheet" href="<?= $coreAssets; ?>css/style.css">
    <link rel="stylesheet" href="<?= $coreAssets; ?>plugin/font-awesome/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="<?= JWB; ?>toastr/toastr.min.css">
    <link rel="stylesheet" href="<?= JWB; ?>colorbox/colorbox.css">
    <link rel="stylesheet" href="<?= JWB; ?>ion.rangeSlider/css/ion.rangeSlider.min.css">
    <link rel="stylesheet" href="<?= JWB; ?>ckeditor5/ckeditor5.css">
    <link rel="stylesheet" href="<?= $themeAssets; ?>css/bootcamp.css?v=<?= bc_e($assetVersion); ?>">
    <link rel="stylesheet" href="<?= $themeAssets; ?>css/bootcamp-components.css?v=<?= bc_e($assetVersion); ?>">
    <link rel="shortcut icon" href="<?= bc_e($favicon); ?>" type="image/x-icon">
    <script src="<?= $coreAssets; ?>js/vue.min.js"></script>
    <script src="<?= $coreAssets; ?>js/jquery.min.js"></script>
    <script src="<?= $coreAssets; ?>js/masonry.pkgd.min.js"></script>
    <script src="<?= $coreAssets; ?>js/bootstrap.bundle.min.js"></script>
    <script src="<?= JWB; ?>toastr/toastr.min.js"></script>
    <script src="<?= JWB; ?>colorbox/jquery.colorbox-min.js"></script>
    <script src="<?= JWB . v('gui.js'); ?>"></script>
    <script src="<?= JWB; ?>fancywebsocket.js"></script>
    <script src="<?= JWB; ?>ion.rangeSlider/js/ion.rangeSlider.min.js"></script>
    <?php if (!empty($js)) echo $js; ?>
</head>
<body class="bc-site<?= $isHome ? ' bc-is-home' : ''; ?>">
<a class="bc-skip-link" href="#bc-main"><?= __('Skip to content'); ?></a>
<div class="bc-background-shape bc-background-shape--one" aria-hidden="true"></div>
<div class="bc-background-shape bc-background-shape--two" aria-hidden="true"></div>
<div class="bc-frame">
    <?php if (!$isVisitor): ?>
    <header class="bc-header">
        <a class="bc-brand" href="<?= $homeUrl; ?>" aria-label="<?= bc_e($libraryName); ?> — <?= bc_e(__('Home')); ?>">
            <?php if ($logoUrl !== ''): ?>
                <img class="bc-brand-logo" src="<?= bc_e($logoUrl); ?>" alt="">
            <?php endif; ?>
            <strong><?= bc_e($libraryName); ?></strong>
        </a>

        <button class="bc-menu-toggle" type="button" aria-label="<?= bc_e(__('Open navigation')); ?>" aria-expanded="false" aria-controls="bc-navigation">
            <span></span><span></span><span></span>
        </button>

        <nav class="bc-navigation" id="bc-navigation" aria-label="<?= bc_e(__('Main navigation')); ?>">
            <?php foreach (bc_main_menus() as $key => $menu): ?>
                <a href="<?= bc_e($menu['url']); ?>"
                   class="<?= $activeMenu === $key ? 'is-active' : ''; ?>"
                   <?= $activeMenu === $key ? 'aria-current="page"' : ''; ?>
                   <?= !empty($menu['external']) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>><?= bc_e($menu['text']); ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="bc-header-actions">
            <div class="bc-dropdown" data-bc-dropdown>
                <button class="bc-icon-button" type="button" aria-haspopup="true" aria-expanded="false" aria-label="<?= bc_e(__('Select Language')); ?>" data-bc-dropdown-toggle>
                    <?= bc_icon('globe', 16); ?><span><?= bc_e($langShort); ?></span>
                </button>
                <div class="bc-dropdown-menu" role="menu">
                    <p class="bc-dropdown-label"><?= __('Select Language'); ?></p>
                    <?php foreach (($available_languages ?? []) as $language): ?>
                        <a role="menuitem" class="<?= $language[0] === $selectedLang ? 'is-active' : ''; ?>" href="index.php?select_lang=<?= bc_e($language[0]); ?>">
                            <span><?= bc_e($language[1]); ?></span>
                            <?php if ($language[0] === $selectedLang): ?><?= bc_icon('check', 14); ?><?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if ($isLoggedIn): ?>
                <a class="bc-icon-button bc-basket-link" href="index.php?p=member&sec=title_basket" aria-label="<?= bc_e(__('Title Basket')); ?>">
                    <?= bc_icon('basket', 16); ?>
                    <span class="bc-badge" id="count-basket"><?= $basketCount; ?></span>
                </a>
                <div class="bc-dropdown" data-bc-dropdown>
                    <button class="bc-account-button" type="button" aria-haspopup="true" aria-expanded="false" data-bc-dropdown-toggle>
                        <img src="<?= bc_e(bc_image_url(!empty($_SESSION['m_image']) ? $_SESSION['m_image'] : 'person.png', 'persons', 80)); ?>" alt="">
                        <span><?= bc_e($_SESSION['m_name'] ?? ''); ?></span>
                    </button>
                    <div class="bc-dropdown-menu bc-dropdown-menu--right" role="menu">
                        <a role="menuitem" href="index.php?p=member"><?= bc_icon('user', 15); ?><span><?= __('Profile'); ?></span></a>
                        <a role="menuitem" href="index.php?p=member&sec=bookmark"><?= bc_icon('bookmark', 15); ?><span><?= __('Bookmark'); ?></span></a>
                        <a role="menuitem" href="index.php?p=member&sec=title_basket"><?= bc_icon('basket', 15); ?><span><?= __('Title Basket'); ?></span></a>
                        <a role="menuitem" href="index.php?p=member&logout=1"><?= bc_icon('logout', 15); ?><span><?= __('Logout'); ?></span></a>
                    </div>
                </div>
            <?php else: ?>
                <a class="bc-header-button" href="<?= $memberUrl; ?>"><?= __('Login'); ?></a>
            <?php endif; ?>
        </div>
    </header>
    <?php endif; ?>
