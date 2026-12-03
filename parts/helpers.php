<?php
/**
 * Bootcamp theme helpers.
 * Every function is prefixed with bc_ and guarded so the file can be included from any template.
 */

if (!defined('INDEX_AUTH') || INDEX_AUTH != 1) {
    die('can not access this file directly');
}

if (!function_exists('bc_e')) {
    function bc_e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('bc_text')) {
    /**
     * Plain-text output for catalogue data: strips markup and keeps existing entities intact.
     */
    function bc_text($value): string
    {
        return htmlspecialchars(strip_tags((string) $value), ENT_QUOTES, 'UTF-8', false);
    }
}

if (!function_exists('bc_option')) {
    function bc_option(string $key, $default = '')
    {
        global $sysconf;
        $value = $sysconf['template'][$key] ?? $default;
        return is_string($value) ? trim($value) : $value;
    }
}

if (!function_exists('bc_flag')) {
    function bc_flag(string $key, bool $default = true): bool
    {
        $value = bc_option($key, $default ? 1 : 0);
        return (bool) (int) $value;
    }
}

if (!function_exists('bc_theme_url')) {
    function bc_theme_url(string $path = ''): string
    {
        global $sysconf;
        $dir = trim($sysconf['template']['dir'] ?? 'template', '/');
        $theme = trim($sysconf['template']['theme'] ?? 'bootcamp', '/');
        return SWB . $dir . '/' . $theme . '/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('bc_core_url')) {
    function bc_core_url(string $path = ''): string
    {
        global $sysconf;
        $dir = trim($sysconf['template']['dir'] ?? 'template', '/');
        return SWB . $dir . '/default/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('bc_image_url')) {
    /**
     * Thumbnail URL for a stored image; falls back to the default cover.
     */
    function bc_image_url(?string $image, string $folder = 'docs', int $width = 240): string
    {
        $image = trim((string) $image);
        $location = $image === ''
            ? 'images/default/image.png'
            : 'images/' . $folder . '/' . $image;
        return SWB . 'lib/minigalnano/createthumb.php?filename=' . urlencode($location) . '&width=' . $width;
    }
}

if (!function_exists('bc_query')) {
    function bc_query(string $key, string $default = ''): string
    {
        return isset($_GET[$key]) && is_string($_GET[$key])
            ? trim(strip_tags($_GET[$key]))
            : $default;
    }
}

if (!function_exists('bc_truncate')) {
    function bc_truncate(?string $text, int $length, string $end = '…'): string
    {
        $text = trim(strip_tags((string) $text));
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return rtrim(mb_substr($text, 0, $length - mb_strlen($end))) . $end;
    }
}

if (!function_exists('bc_latest_news')) {
    function bc_latest_news($dbs, int $limit = 3): array
    {
        $limit = max(1, $limit);
        $query = $dbs->query('SELECT content_title, content_path, publish_date, last_update FROM content WHERE is_news=1 AND is_draft=0 ORDER BY last_update DESC LIMIT ' . $limit);
        $items = [];
        while ($query && ($row = $query->fetch_assoc())) {
            $items[] = $row;
        }
        return $items;
    }
}

if (!function_exists('bc_main_menus')) {
    /**
     * Primary navigation, keyed by the `p` query value used to mark the active item.
     */
    function bc_main_menus(): array
    {
        $menus = [
            'home' => ['text' => __('Home'), 'url' => 'index.php'],
            'catalogue' => ['text' => __('Catalogue'), 'url' => 'index.php?search=search'],
            'libinfo' => ['text' => __('Information'), 'url' => 'index.php?p=libinfo'],
            'news' => ['text' => __('News'), 'url' => 'index.php?p=news'],
            'help' => ['text' => __('Help'), 'url' => 'index.php?p=help'],
            'librarian' => ['text' => __('Librarian'), 'url' => 'index.php?p=librarian'],
        ];

        $app = bc_option('bootcamp_app_url', '');
        if ($app !== '') {
            $menus['app'] = ['text' => __('Download App'), 'url' => $app, 'external' => true];
        }
        return $menus;
    }
}

if (!function_exists('bc_active_menu')) {
    function bc_active_menu(): string
    {
        if (isset($_GET['search'])) {
            return 'catalogue';
        }
        if (isset($_GET['p']) && is_string($_GET['p'])) {
            return $_GET['p'];
        }
        return 'home';
    }
}

if (!function_exists('bc_dewey_topics')) {
    function bc_dewey_topics(): array
    {
        return [
            0 => __('Computer Science, Information & General Works'),
            1 => __('Philosophy & Psychology'),
            2 => __('Religion'),
            3 => __('Social Sciences'),
            4 => __('Language'),
            5 => __('Pure Science'),
            6 => __('Applied Sciences'),
            7 => __('Art & Recreation'),
            8 => __('Literature'),
            9 => __('History & Geography'),
        ];
    }
}

if (!function_exists('bc_icon')) {
    /**
     * Inline 24px stroke icons (no external icon dependency).
     */
    function bc_icon(string $name, int $size = 18): string
    {
        $paths = [
            'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
            'grid' => '<rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/>',
            'list' => '<path d="M8 6h12M8 12h12M8 18h12"/><circle cx="4" cy="6" r="1"/><circle cx="4" cy="12" r="1"/><circle cx="4" cy="18" r="1"/>',
            'basket' => '<path d="M5 9h14l-1.4 9.2a2 2 0 0 1-2 1.8H8.4a2 2 0 0 1-2-1.8L5 9Z"/><path d="M9 9V6.5a3 3 0 0 1 6 0V9"/>',
            'bookmark' => '<path d="M7 4h10a1 1 0 0 1 1 1v15l-6-3.8L6 20V5a1 1 0 0 1 1-1Z"/>',
            'share' => '<circle cx="18" cy="5.5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="18.5" r="2.5"/><path d="m8.2 10.8 7.6-4M8.2 13.2l7.6 4"/>',
            'comment' => '<path d="M5 5h14a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H10l-4.5 3.5V16H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>',
            'quote' => '<path d="M9 7H6a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v2a2 2 0 0 1-2 2M19 7h-3a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v2a2 2 0 0 1-2 2"/>',
            'download' => '<path d="M12 4v11m0 0-4-4m4 4 4-4M5 20h14"/>',
            'user' => '<circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/>',
            'logout' => '<path d="M14 5h4a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-4M10 8l-4 4 4 4M6 12h10"/>',
            'globe' => '<circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17M12 3.5c2.5 2.4 3.6 5.2 3.6 8.5s-1.1 6.1-3.6 8.5c-2.5-2.4-3.6-5.2-3.6-8.5s1.1-6.1 3.6-8.5Z"/>',
            'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
            'chat' => '<path d="M5 5h14a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1h-8l-4.5 3.5V16H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/><path d="M8.5 9.5h7M8.5 12.5h4"/>',
            'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
            'arrow' => '<path d="M7 17 17 7M9 7h8v8"/>',
            'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
            'book' => '<path d="M5 5.5A1.5 1.5 0 0 1 6.5 4H19v14.5H7a2 2 0 0 0-2 2V5.5Z"/><path d="M5 20.5A2 2 0 0 0 7 22.5h12"/>',
            'pin' => '<path d="M12 21s6.5-5.7 6.5-11a6.5 6.5 0 1 0-13 0C5.5 15.3 12 21 12 21Z"/><circle cx="12" cy="10" r="2.3"/>',
            'facebook' => '<path d="M14 8.5h2V5.2h-2.4A3.6 3.6 0 0 0 10 8.8V11H8v3.2h2V20h3.4v-5.8h2.2l.4-3.2h-2.6V9.1c0-.4.2-.6.6-.6Z"/>',
            'twitter' => '<path d="M5 5l5.4 7.2L5.2 19h1.7l4.3-5.6L15.4 19H19l-5.7-7.6L18.2 5h-1.7L12.6 10 8.8 5H5Z"/>',
            'youtube' => '<rect x="3.5" y="6.5" width="17" height="11" rx="3"/><path d="m10.5 9.7 4 2.3-4 2.3V9.7Z"/>',
            'instagram' => '<rect x="4" y="4" width="16" height="16" rx="4.5"/><circle cx="12" cy="12" r="3.6"/><circle cx="16.8" cy="7.2" r=".6"/>',
        ];

        $body = $paths[$name] ?? '';
        return '<svg class="bc-icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $body . '</svg>';
    }
}
