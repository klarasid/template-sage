<?php
/**
 * Bootcamp theme: wrapper used by login, forgot password, new password and visitor counter pages.
 * Those pages render their own content into $main_content, then hand over to the main layout.
 */
if (!defined('INDEX_AUTH') || INDEX_AUTH != 1) {
    die('can not access this file directly');
}

// Login-style pages set the title on the OPAC instance; the visitor counter sets $page_title directly.
if (($_GET['p'] ?? '') !== 'visitor' && isset($opac)) {
    $page_title = $opac->page_title ?? ($page_title ?? '');
}

include __DIR__ . '/index_template.inc.php';
