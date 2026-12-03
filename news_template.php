<?php
/**
 * Bootcamp theme: news list item.
 * Called by lib/contents/news.inc.php as echo news_list_tpl(...).
 */

require_once __DIR__ . '/parts/helpers.php';

function news_list_tpl($title, $path, $date, $summary)
{
    global $sysconf;
    if (isset($_COOKIE['select_lang'])) {
        $sysconf['default_lang'] = trim(strip_tags($_COOKIE['select_lang']));
    }

    $formatted = '';
    if (!empty($date)) {
        try {
            $formatted = \Carbon\Carbon::parse($date)->locale($sysconf['default_lang'])->isoFormat('dddd, LL');
        } catch (\Throwable $e) {
            $formatted = bc_text($date);
        }
    }

    $url = SWB . 'index.php?p=' . urlencode($path);

    return '<article class="bc-news-card">'
        . ($formatted !== '' ? '<time class="bc-news-date">' . bc_icon('clock', 14) . '<span>' . bc_e($formatted) . '</span></time>' : '')
        . '<h2 class="bc-news-title"><a href="' . bc_e($url) . '">' . bc_text($title) . '</a></h2>'
        . '<p class="bc-news-summary">' . bc_text($summary) . '…</p>'
        . '<a class="bc-text-link" href="' . bc_e($url) . '">' . __('Read More') . ' <span aria-hidden="true">↗</span></a>'
        . '</article>';
}
