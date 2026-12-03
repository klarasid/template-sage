<?php
/**
 * Bootcamp theme: catalogue search box with search-by chips, advanced search and recent searches.
 * Expects $searchVariant ('hero' or 'inner') and $searchId to be set by the includer.
 */

$searchVariant = $searchVariant ?? 'hero';
$searchId = $searchId ?? 'bc-search-input';
$searchModes = [
    'keywords' => __('ALL'),
    'author' => __('Author'),
    'subject' => __('Subject'),
    'isbn' => __('ISBN/ISSN'),
];
$searchMode = 'keywords';
$searchValue = '';
foreach (array_keys($searchModes) as $mode) {
    if (isset($_GET[$mode]) && is_string($_GET[$mode]) && trim($_GET[$mode]) !== '') {
        $searchMode = $mode;
        $searchValue = trim(strip_tags($_GET[$mode]));
        break;
    }
}
?>
<div class="bc-search bc-search--<?= bc_e($searchVariant); ?>" data-bc-search data-mode="<?= bc_e($searchMode); ?>">
    <form class="bc-search-form<?= $searchVariant === 'inner' ? ' bc-search-form--inner' : ''; ?>" action="index.php" method="get" role="search" data-bc-search-form>
        <input type="hidden" name="search" value="search">
        <label class="bc-search-input-wrap" for="<?= bc_e($searchId); ?>">
            <span class="bc-visually-hidden"><?= __('Search collection'); ?></span>
            <input id="<?= bc_e($searchId); ?>" type="search" name="<?= bc_e($searchMode); ?>" value="<?= bc_e($searchValue); ?>" placeholder="<?= bc_e(__('Find your favorite book here...')); ?>" autocomplete="off" data-bc-search-input aria-controls="<?= bc_e($searchId); ?>-panel">
        </label>
        <button type="submit"><?= __('Search'); ?></button>
    </form>

    <div class="bc-search-panel" id="<?= bc_e($searchId); ?>-panel" data-bc-search-panel hidden>
        <p class="bc-panel-label"><?= __('Search by :'); ?></p>
        <div class="bc-chip-row" role="group" aria-label="<?= bc_e(__('Search by :')); ?>">
            <?php foreach ($searchModes as $mode => $label): ?>
                <button type="button" class="bc-filter-chip<?= $mode === $searchMode ? ' is-active' : ''; ?>" data-search-by="<?= bc_e($mode); ?>" aria-pressed="<?= $mode === $searchMode ? 'true' : 'false'; ?>"><?= bc_e($label); ?></button>
            <?php endforeach; ?>
            <button type="button" class="bc-filter-chip bc-filter-chip--outline" data-toggle="modal" data-target="#adv-modal"><?= __('Advanced Search'); ?></button>
        </div>
        <div class="bc-search-history" data-bc-search-history hidden>
            <div class="bc-search-history-head">
                <p class="bc-panel-label"><?= __('Last search:'); ?></p>
                <button type="button" class="bc-link-button" data-bc-search-clear><?= __('Clear'); ?></button>
            </div>
            <ul data-bc-search-history-list></ul>
        </div>
    </div>
</div>
