<?php
/**
 * Bootcamp theme: bibliographic record rendering for OPAC search results.
 *
 * The search engine includes this file and calls biblio_list_format() once per record,
 * so the function name and signature are part of the SLiMS theme contract.
 */

use SLiMS\Url;

require_once __DIR__ . '/parts/helpers.php';

if (!function_exists('bc_biblio_availability')) {
    /**
     * Number of copies that can be borrowed right now.
     */
    function bc_biblio_availability($dbs, int $biblio_id): array
    {
        $query = $dbs->query(
            'SELECT (SELECT COUNT(*) FROM item WHERE biblio_id=' . $biblio_id . ') AS total,
                    (SELECT COUNT(*) FROM loan AS l INNER JOIN item AS i ON l.item_code=i.item_code
                     WHERE l.is_lent=1 AND l.is_return=0 AND i.biblio_id=' . $biblio_id . ') AS borrowed'
        );
        $row = $query ? $query->fetch_assoc() : ['total' => 0, 'borrowed' => 0];
        $total = (int) ($row['total'] ?? 0);
        return [
            'total' => $total,
            'available' => max(0, $total - (int) ($row['borrowed'] ?? 0)),
        ];
    }
}

if (!function_exists('bc_biblio_actions')) {
    /**
     * Comment, bookmark, share, cite and MARC actions shared by list and grid cards.
     * Class names (bookMarkBook, add-to-chart-button, #mediaSocialModal) are wired by the core OPAC scripts.
     */
    function bc_biblio_actions(int $biblio_id, string $title, string $detail_url, string $cite_url): string
    {
        $isLogin = utility::isMemberLogin();
        $commentUrl = $isLogin
            ? Url::getSlimsBaseUri('?p=show_detail&id=' . $biblio_id . '#comment')
            : Url::getSlimsBaseUri('?p=member&destination=' . Url::getSlimsBaseUri('?p=show_detail&id=' . $biblio_id . '#comment')->encode());

        $bookmarked = isset($_SESSION['bookmark'][$biblio_id]);
        $bookmarkLabel = $bookmarked ? __('Bookmarked') : __('Bookmark');
        $shareTitle = bc_e(strip_tags($title));
        $citeTitle = bc_e(str_replace('{title}', mb_substr(strip_tags($title), 0, 50), __('Citation for: {title}')));

        $html = '<div class="bc-book-actions">';
        $html .= '<a class="bc-action" href="' . bc_e($commentUrl) . '">' . bc_icon('comment', 15) . '<span>' . __('Comment') . '</span></a>';
        $html .= '<a class="bc-action bookMarkBook' . ($bookmarked ? ' bg-success' : '') . '" href="#" role="button" data-id="' . $biblio_id . '">' . bc_icon('bookmark', 15) . '<span id="label-' . $biblio_id . '">' . $bookmarkLabel . '</span></a>';
        $html .= '<a class="bc-action" href="javascript:void(0)" role="button" data-toggle="modal" data-target="#mediaSocialModal" data-id="' . $biblio_id . '" data-title="' . $shareTitle . '">' . bc_icon('share', 15) . '<span>' . __('Share') . '</span></a>';
        $html .= '<a class="bc-action openPopUp citationLink" href="' . bc_e($cite_url) . '" title="' . $citeTitle . '" target="_blank">' . bc_icon('quote', 15) . '<span>' . __('Cite') . '</span></a>';
        $html .= '<a class="bc-action" href="' . bc_e($detail_url) . '&MARC=true" title="' . bc_e(__('Download detail data in MARC')) . '" target="_blank">' . bc_icon('download', 15) . '<span>' . __('MARC Download') . '</span></a>';
        $html .= '</div>';
        return $html;
    }
}

if (!function_exists('biblio_list_format')) {
    /**
     * Format a bibliographic record for the OPAC result list.
     *
     * @param object $dbs
     * @param array  $biblio_detail
     * @param int    $n
     * @param array  $settings
     * @param array  $return_back
     */
    function biblio_list_format($dbs, $biblio_detail, $n, $settings = array(), &$return_back = array())
    {
        global $sysconf;

        $biblio_id = (int) $biblio_detail['biblio_id'];
        $title = (string) $biblio_detail['title'];
        $keywords = (string) ($settings['keywords'] ?? '');
        $detail_url = SWB . 'index.php?p=show_detail&id=' . $biblio_id . '&keywords=' . urlencode($keywords);
        $cite_url = SWB . 'index.php?p=cite&id=' . $biblio_id . '&keywords=' . urlencode($keywords);
        $thumb_url = bc_image_url($biblio_detail['image'] ?? '', 'docs', 240);
        $isGrid = ($_POST['view'] ?? $_SESSION['LIST_VIEW'] ?? 'list') === 'grid';

        $stock = bc_biblio_availability($dbs, $biblio_id);
        $isAvailable = $stock['available'] > 0;
        $availabilityText = $isAvailable ? __('Available') : __('Not available');

        // authors
        $authors = $biblio_detail['author'] ?? biblio_list_model::getAuthors($dbs, $biblio_id, true);
        if ($authors && !is_array($authors)) {
            $authors = explode(' - ', $authors);
        }
        $authorLinks = '';
        foreach (($authors ?: []) as $author) {
            $author = trim($author);
            if ($author === '') {
                continue;
            }
            $authorLinks .= '<a class="bc-chip" href="index.php?author=' . urlencode($author) . '&search=Search">' . bc_text($author) . '</a>';
        }

        // supplementary fields configured in custom_frontpage_record.inc.php
        $meta = '';
        if (!empty($settings['enable_custom_frontpage']) && !empty($settings['custom_fields'])) {
            foreach ($settings['custom_fields'] as $field => $options) {
                if ((int) $options[0] !== 1) {
                    continue;
                }
                $value = trim((string) ($biblio_detail[$field] ?? ''));
                if ($value === '') {
                    continue;
                }
                $meta .= '<div><dt>' . bc_text($options[1]) . '</dt><dd>' . bc_text($value) . '</dd></div>';
            }
        }

        $publisher = trim(implode(', ', array_filter([
            trim((string) ($biblio_detail['publisher'] ?? '')),
            trim((string) ($biblio_detail['publish_year'] ?? '')),
        ])));
        $gmd = trim((string) ($biblio_detail['gmd'] ?? ''));

        $coverClass = 'bc-book-cover' . ($isAvailable ? '' : ' is-unavailable');
        $cover = '<a class="' . $coverClass . '" href="' . bc_e($detail_url) . '" tabindex="-1" aria-hidden="true">'
            . '<img loading="lazy" src="' . bc_e($thumb_url) . '" alt="">'
            . '</a>';
        $status = '<span class="bc-stock ' . ($isAvailable ? 'is-available' : 'is-out') . '">'
            . '<i></i>' . $availabilityText
            . ($stock['total'] > 0 ? ' · ' . $stock['available'] . '/' . $stock['total'] : '')
            . '</span>';
        $basket = '<button type="button" class="bc-basket-button add-to-chart-button" data-biblio="' . $biblio_id . '">'
            . bc_icon('basket', 16) . '<span>' . __('Add to basket') . '</span></button>';

        if ($isGrid) {
            $output = '<article id="card-' . $biblio_id . '" class="bc-book-card bc-book-card--grid">';
            $output .= $cover;
            $output .= '<div class="bc-book-body">';
            if ($gmd !== '') {
                $output .= '<span class="bc-book-gmd">' . bc_text($gmd) . '</span>';
            }
            $output .= '<h3 class="bc-book-title"><a href="' . bc_e($detail_url) . '">' . bc_text($title) . '</a></h3>';
            if ($authorLinks !== '') {
                $output .= '<div class="bc-book-authors">' . $authorLinks . '</div>';
            }
            $output .= $status;
            $output .= '<div class="bc-book-foot">' . $basket . '</div>';
            $output .= '</div>';
            $output .= '</article>';
            return $output;
        }

        $notes = trim(strip_tags((string) ($biblio_detail['notes'] ?? '')));
        if ($notes === '') {
            $query = $dbs->query('SELECT notes FROM biblio WHERE biblio_id=' . $biblio_id);
            $row = $query ? $query->fetch_row() : null;
            $notes = trim(strip_tags((string) ($row[0] ?? '')));
        }

        $output = '<article id="card-' . $biblio_id . '" class="bc-book-card">';
        $output .= $cover;
        $output .= '<div class="bc-book-body">';
        $output .= '<div class="bc-book-kicker">';
        if ($gmd !== '') {
            $output .= '<span class="bc-book-gmd">' . bc_text($gmd) . '</span>';
        }
        if ($publisher !== '') {
            $output .= '<span class="bc-book-publisher">' . bc_text($publisher) . '</span>';
        }
        $output .= '</div>';
        $output .= '<h3 class="bc-book-title"><a title="' . bc_e(__('View record detail description for this title')) . '" href="' . bc_e($detail_url) . '">' . bc_text($title) . '</a></h3>';
        if ($authorLinks !== '') {
            $output .= '<div class="bc-book-authors">' . $authorLinks . '</div>';
        }
        if ($notes !== '') {
            $output .= '<p class="bc-book-notes">' . bc_text(bc_truncate($notes, 260)) . '</p>';
        }
        if ($meta !== '') {
            $output .= '<dl class="bc-book-meta">' . $meta . '</dl>';
        }
        $output .= bc_biblio_actions($biblio_id, $title, $detail_url, $cite_url);
        $output .= '</div>';
        $output .= '<aside class="bc-book-side">' . $status . $basket . '</aside>';
        $output .= '</article>';

        return $output;
    }
}
