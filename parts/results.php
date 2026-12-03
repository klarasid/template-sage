<?php
/**
 * Bootcamp theme: catalogue search results.
 */
$resultKeywords = trim((string) ($keywords ?? ($_GET['keywords'] ?? '')));
$isGridView = $_SESSION['LIST_VIEW'] === 'grid';
$viewAction = $_SERVER['PHP_SELF'] . '?' . http_build_query(array_filter($_GET, static fn($key) => $key !== 'csrf_token', ARRAY_FILTER_USE_KEY));
$hasResults = (int) $engine->getNumRows() > 0;
?>
<main id="bc-main" class="bc-inner-page bc-search-page">
    <div class="bc-inner-heading">
        <span class="bc-section-kicker"><?= __('Library catalogue'); ?></span>
        <h1><?= __('Find a book to read.'); ?></h1>
        <p><?= __('Search by title, author, subject, or keyword.'); ?></p>
    </div>

    <?php $searchVariant = 'inner'; $searchId = 'bc-results-search'; include __DIR__ . '/search.php'; ?>

    <div class="bc-results-layout">
        <details class="bc-filter-panel" data-bc-filter open>
            <summary><?= __('Filter by'); ?></summary>
            <div class="bc-filter-body"><?= $engine->getFilter($opac, true); ?></div>
        </details>

        <section class="bc-results-panel" aria-live="polite">
            <div class="bc-results-toolbar">
                <p class="search-found-info">
                    <?php if ($resultKeywords !== ''): ?>
                        <?= str_replace(
                            '{biblio_list->num_rows}',
                            (int) $engine->getNumRows(),
                            __('Found <strong>{biblio_list->num_rows}</strong> from your keywords')
                        ); ?>:
                        <strong class="search-found-info-keywords" title="<?= bc_e($resultKeywords); ?>"><?= bc_e(bc_truncate($resultKeywords, 40)); ?></strong>
                    <?php else: ?>
                        <?= str_replace(
                            '{biblio_list->num_rows}',
                            (int) $engine->getNumRows(),
                            __('Found <strong>{biblio_list->num_rows}</strong> from your keywords')
                        ); ?>
                    <?php endif; ?>
                </p>
                <div class="bc-results-actions">
                    <?php if (!empty($sort_select)): ?>
                        <label class="bc-sort-control" for="search-order"><?= __('Sort by'); ?>
                            <select id="search-order"><?= $sort_select; ?></select>
                        </label>
                    <?php endif; ?>
                    <form class="bc-view-form" method="post" action="<?= bc_e($viewAction); ?>">
                        <input type="hidden" name="csrf_token" value="<?= bc_e($opac->getCsrf()); ?>">
                        <input type="hidden" name="view" value="<?= $isGridView ? 'list' : 'grid'; ?>">
                        <button type="submit" aria-label="<?= bc_e($isGridView ? __('List view') : __('Grid view')); ?>" title="<?= bc_e($isGridView ? __('List view') : __('Grid view')); ?>">
                            <?= bc_icon($isGridView ? 'list' : 'grid', 16); ?>
                            <span><?= $isGridView ? __('List view') : __('Grid view'); ?></span>
                        </button>
                    </form>
                </div>
            </div>

            <?php if (ENVIRONMENT == 'development' && !empty($engine->getError())): ?>
                <div class="alert alert-danger"><?= $engine->getError(); ?></div>
            <?php endif; ?>

            <?php if (!$hasResults): ?>
                <div class="bc-empty-state">
                    <span aria-hidden="true"><?= bc_icon('search', 22); ?></span>
                    <h2><?= __('No Result'); ?></h2>
                    <p><?= __('Please try again'); ?></p>
                    <a class="bc-button bc-button--ghost" href="index.php?search=search"><?= __('Browse all collections'); ?></a>
                </div>
            <?php else: ?>
                <div class="bc-results-content bc-view-<?= $isGridView ? 'grid' : 'list'; ?>"><?= $main_content; ?></div>
            <?php endif; ?>
        </section>
    </div>
</main>
