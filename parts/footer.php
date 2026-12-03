<?php
/**
 * Bootcamp theme: footer, chat launcher, modals and scripts.
 */

$footerAbout = bc_option('bootcamp_footer_about_us', '');
$socials = [
    'facebook' => ['Facebook', bc_option('bootcamp_fb_link', '')],
    'twitter' => ['Twitter', bc_option('bootcamp_twitter_link', '')],
    'youtube' => ['YouTube', bc_option('bootcamp_youtube_link', '')],
    'instagram' => ['Instagram', bc_option('bootcamp_instagram_link', '')],
];
$chatEnabled = !empty($sysconf['chat_system']['enabled']) && !empty($sysconf['chat_system']['opac']);
?>
    <?php if (!$isVisitor): ?>
    <footer class="bc-footer">
        <div class="bc-footer-top">
            <div class="bc-footer-brand">
                <a href="<?= $homeUrl; ?>"><?= bc_e($libraryName); ?></a>
                <?php if ($footerAbout !== ''): ?>
                    <div class="bc-footer-about"><?= $footerAbout; ?></div>
                <?php else: ?>
                    <p><?= bc_e($librarySubtitle); ?></p>
                <?php endif; ?>
            </div>
            <nav class="bc-footer-links" aria-label="<?= bc_e(__('Footer navigation')); ?>">
                <h2><?= __('Explore'); ?></h2>
                <a href="index.php?search=search"><?= __('Catalogue'); ?></a>
                <a href="index.php?p=libinfo"><?= __('Information'); ?></a>
                <a href="index.php?p=news"><?= __('News'); ?></a>
                <a href="index.php?p=help"><?= __('Help'); ?></a>
                <a href="index.php?p=librarian"><?= __('Librarian'); ?></a>
                <a href="<?= $memberUrl; ?>"><?= __('Member Area'); ?></a>
            </nav>
            <div class="bc-footer-search">
                <h2><?= __('Search'); ?></h2>
                <p><?= __('start it by typing one or more keywords for title, author or subject'); ?></p>
                <form class="bc-search-form bc-search-form--footer" action="index.php" method="get" role="search">
                    <input type="hidden" name="search" value="search">
                    <label class="bc-search-input-wrap" for="bc-footer-search">
                        <span class="bc-visually-hidden"><?= __('Search collection'); ?></span>
                        <input id="bc-footer-search" type="search" name="keywords" placeholder="<?= bc_e(__('Enter keywords')); ?>" autocomplete="off">
                    </label>
                    <button type="submit"><?= __('Search'); ?></button>
                </form>
            </div>
        </div>
        <div class="bc-footer-bottom">
            <span class="bc-footer-credit">&copy; <?= date('Y'); ?> <?= bc_e($libraryName); ?> &middot; <?= __('Powered by '); ?><strong>SLiMS</strong></span>
            <?php if (array_filter(array_column($socials, 1))): ?>
                <div class="bc-socials">
                    <?php foreach ($socials as $icon => [$label, $url]): ?>
                        <?php if ($url !== ''): ?>
                            <a href="<?= bc_e($url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= bc_e($label); ?>"><?= bc_icon($icon, 16); ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </footer>
    <?php endif; ?>
    <?php if (!empty($sysconf['page_footer']) && !$isVisitor): ?>
        <div class="bc-system-footer">
            <?= $sysconf['page_footer']; ?>
        </div>
    <?php endif; ?>
</div>

<?php if ($chatEnabled): ?>
    <div id="show-pchat2" class="bc-chat-launcher">
        <button type="button" title="<?= bc_e(__('Chat')); ?>" class="bc-button"><?= bc_icon('chat', 16); ?><span><?= __('Chat'); ?></span></button>
    </div>
    <?php include LIB . 'contents/chat.php'; ?>
<?php endif; ?>

<?php include __DIR__ . '/modals.php'; ?>

<script src="<?= JWB; ?>highlight.js"></script>
<script src="<?= $coreAssets; ?>js/app_jquery.js"></script>
<script>
    window.BOOTCAMP = <?= json_encode([
        'loading' => __('Loading...'),
        'empty' => __('Nothing to show yet.'),
        'failed' => __('Could not load this section.'),
        'retry' => __('Try again'),
        'loans' => __('Loans'),
        'titles' => __('Title'),
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<script src="<?= $themeAssets; ?>js/bootcamp.js?v=<?= $assetVersion; ?>"></script>
<?php if (isset($engine, $opac) && ($searchTerms = (string) $opac->generateKeywords($engine->searchable_fields ?? [])) !== '[]' && $searchTerms !== ''): ?>
    <script>
        $('.bc-book-title, .bc-book-authors, .bc-book-notes').highlight(<?= $searchTerms; ?>);
    </script>
<?php endif; ?>
<?php if ($chatEnabled): ?>
    <script>
        $('#show-pchat').click(function () {
            $('.s-chat').hide();
            $('#show-pchat2').show();
        });
        $('#show-pchat2').click(function () {
            $('.s-chat').show(300, function () {
                $('#show-pchat2').hide();
            });
        });
    </script>
<?php endif; ?>
</body>
</html>
