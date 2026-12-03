<?php
/**
 * Bootcamp theme: generic content pages (information, news, help, librarian, member, detail, login ...).
 */
$pageKey = isset($_GET['p']) && is_string($_GET['p']) ? $_GET['p'] : '';
$isMember = $pageKey === 'member';
$pageClasses = 'bc-inner-page bc-content-page' . ($pageKey !== '' ? ' bc-page-' . preg_replace('/[^a-z0-9_-]/i', '', $pageKey) : '');
if ($isVisitor) {
    echo '<main id="bc-main" class="bc-visitor-page">' . ($main_content ?? '') . '</main>';
    return;
}
?>
<main id="bc-main" class="<?= bc_e($pageClasses); ?>">
    <?php if (!$isDetail): ?>
        <div class="bc-inner-heading">
            <span class="bc-section-kicker"><?= bc_e($libraryName); ?></span>
            <h1><?= bc_e($isMember ? __('Member Area') : preg_replace('/\s*\|\s*' . preg_quote($libraryName, '/') . '\s*$/u', '', $browserTitle)); ?></h1>
        </div>
    <?php endif; ?>
    <?php if (!in_array($pageKey, ['login', 'forgot', 'newpass', 'visitor'], true) && !($isMember && $isLoggedIn)): ?>
        <?php $searchVariant = 'inner'; $searchId = 'bc-page-search'; include __DIR__ . '/search.php'; ?>
    <?php endif; ?>
    <div class="bc-content-body"><?= $main_content ?? ''; ?></div>
</main>
