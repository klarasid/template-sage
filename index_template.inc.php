<?php
/**
 * Bootcamp theme entry point.
 * Opac::parseToTemplate() requires this file after the requested content has been rendered into $main_content.
 */
if (!defined('INDEX_AUTH') || INDEX_AUTH != 1) {
    die('can not access this file directly');
}

require_once __DIR__ . '/parts/helpers.php';

$imagesDisk = \SLiMS\Filesystems\Storage::images();
$templateDirectory = trim($sysconf['template']['dir'] ?? 'template', '/');
$templateName = trim($sysconf['template']['theme'] ?? 'bootcamp', '/');
$themeAssets = SWB . $templateDirectory . '/' . $templateName . '/assets/';
$coreAssets = SWB . $templateDirectory . '/default/assets/';
$assetVersion = (string) max(
    @filemtime(__DIR__ . '/assets/css/bootcamp.css'),
    @filemtime(__DIR__ . '/assets/css/bootcamp-components.css'),
    @filemtime(__DIR__ . '/assets/js/bootcamp.js')
);

// Result view (list/grid) is kept in session and switched through a CSRF protected POST.
$_SESSION['LIST_VIEW'] = $_POST['view'] ?? $_SESSION['LIST_VIEW'] ?? 'list';
if (!in_array($_SESSION['LIST_VIEW'], ['list', 'grid'], true)) {
    $_SESSION['LIST_VIEW'] = 'list';
}

$isLoggedIn = utility::isMemberLogin();
$isHome = !isset($_GET['p']) && !isset($_GET['search']);
$isSearch = isset($_GET['search']);
$isDetail = isset($_GET['p']) && $_GET['p'] === 'show_detail';
$isVisitor = isset($_GET['p']) && $_GET['p'] === 'visitor';
$libraryName = $sysconf['library_name'] ?? 'Library';
$librarySubtitle = $sysconf['library_subname'] ?? '';
$browserTitle = $page_title ?? $libraryName;
$description = $librarySubtitle !== '' ? $librarySubtitle : $libraryName;
$memberUrl = 'index.php?p=member';
$homeUrl = 'index.php';

include __DIR__ . '/parts/header.php';

if ($isHome) {
    include __DIR__ . '/parts/home.php';
} elseif ($isSearch && isset($engine)) {
    include __DIR__ . '/parts/results.php';
} else {
    include __DIR__ . '/parts/page.php';
}

include __DIR__ . '/parts/footer.php';
