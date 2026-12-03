<?php
/**
 * Bootcamp theme: home page sections.
 * Collections, subjects and readers are filled by bootcamp.js from the OPAC JSON API.
 */

$heroImage = bc_option('bootcamp_hero_image', '');
$newsItems = bc_flag('bootcamp_latest_news') ? bc_latest_news($dbs, 2) : [];

$highlights = [[
    'label' => __('New Arrived'),
    'title' => __('Have you choosen a good book?'),
    'url' => '#latest',
    'primary' => true,
]];
foreach ($newsItems as $item) {
    $stamp = strtotime($item['publish_date'] ?: $item['last_update']);
    $highlights[] = [
        'label' => __('News') . ($stamp ? ' · ' . date('d M Y', $stamp) : ''),
        'title' => bc_truncate($item['content_title'], 70),
        'url' => 'index.php?p=' . urlencode($item['content_path']),
    ];
}
$fallbacks = [
    ['label' => __('Information'), 'title' => __('Opening hours, services and library rules'), 'url' => 'index.php?p=libinfo'],
    ['label' => __('Member Area'), 'title' => __('Track your loans and keep a reading list'), 'url' => $memberUrl],
];
while (count($highlights) < 3 && $fallbacks) {
    $highlights[] = array_shift($fallbacks);
}

$contactDesc = bc_option('bootcamp_contact_desc', '');
$mapLink = bc_option('bootcamp_map_link', '');
$hasSocial = (bool) array_filter([
    bc_option('bootcamp_fb_link', ''), bc_option('bootcamp_twitter_link', ''),
    bc_option('bootcamp_youtube_link', ''), bc_option('bootcamp_instagram_link', ''),
]);
$showContact = bc_flag('bootcamp_contact') && ($contactDesc !== '' || $mapLink !== '' || $hasSocial);
?>
<main id="bc-main" class="bc-home">
    <section class="bc-hero">
        <div class="bc-hero-copy">
            <h1><?= __('Find the book'); ?><br><?= __('you’re looking for'); ?><br><?= __('easier to read.'); ?></h1>
            <p><?= bc_e($librarySubtitle); ?></p>
            <?php $searchVariant = 'hero'; $searchId = 'bc-home-search'; include __DIR__ . '/search.php'; ?>
        </div>

        <div class="bc-hero-visual">
            <div class="bc-hero-image-wrap">
                <?php if ($heroImage !== ''): ?>
                    <img class="bc-hero-image" src="<?= bc_e($heroImage); ?>" alt="" fetchpriority="high">
                <?php endif; ?>
            </div>
            <div class="bc-floating-card bc-floating-card--mint" aria-hidden="true">
                <svg viewBox="0 0 40 40" fill="none"><path d="M20 5.5 23.2 9l4.7-.5 1.9 4.3 4.4 1.9-.5 4.7 3.3 3.5-2.5 4-1.2 4.6-4.6 1.2-3.9 2.6-4-2.6-4.6-1.2-1.2-4.6-2.6-4 3.4-3.5-.5-4.7 4.3-1.9L20 5.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M20 14.5v12m-5.2-6h10.4M16.2 17.8l7.6 7.6m0-7.6-7.6 7.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </div>
            <div class="bc-floating-card bc-floating-card--violet" aria-hidden="true">
                <svg viewBox="0 0 40 40" fill="none"><path d="M20 5.5 24 8l4.8-.1 1.5 4.5 4.1 2.5-1.2 4.7 1.2 4.7-4.1 2.5-1.5 4.5-4.8-.1-4 2.5-4-2.5-4.8.1-1.5-4.5-4.1-2.5 1.2-4.7-1.2-4.7 4.1-2.5 1.5-4.5 4.8.1 4-2.5Z" stroke="currentColor" stroke-width="1.5"/><path d="m20 13 2.1 4.3 4.8.7-3.5 3.4.8 4.8-4.2-2.3-4.2 2.3.8-4.8-3.5-3.4 4.8-.7L20 13Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
            </div>
            <div class="bc-floating-card bc-floating-card--peach" aria-hidden="true">
                <svg viewBox="0 0 40 40" fill="none"><circle cx="18" cy="20" r="12" stroke="currentColor" stroke-width="1.5"/><circle cx="18" cy="20" r="7" stroke="currentColor" stroke-width="1.5"/><circle cx="18" cy="20" r="2" fill="currentColor"/><path d="m19.5 18.5 11-11m-5 0h5v5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
        </div>
    </section>

    <section class="bc-feature-strip" aria-label="<?= bc_e(__('Reading highlights')); ?>">
        <?php foreach ($highlights as $highlight): ?>
            <a class="bc-feature<?= !empty($highlight['primary']) ? ' bc-feature--primary' : ''; ?>" href="<?= bc_e($highlight['url']); ?>">
                <span class="bc-feature-label"><?= bc_e($highlight['label']); ?></span>
                <strong><?= bc_e($highlight['title']); ?></strong>
            </a>
        <?php endforeach; ?>
    </section>

    <?php if (bc_flag('bootcamp_topics')): ?>
        <section class="bc-discovery bc-discovery--topics" id="catalogue">
            <div class="bc-section-heading">
                <div>
                    <span class="bc-section-kicker"><?= __('Browse the catalogue'); ?></span>
                    <h2><?= __('Select the topic you are interested in'); ?></h2>
                </div>
                <a href="index.php?search=search" class="bc-text-link"><?= __('Explore all books'); ?> <span aria-hidden="true">↗</span></a>
            </div>
            <ul class="bc-topic-grid">
                <?php foreach (bc_dewey_topics() as $number => $label): ?>
                    <li>
                        <a class="bc-topic bc-topic--tone-<?= $number % 3; ?>" href="index.php?callnumber=<?= $number; ?>&amp;search=search">
                            <span class="bc-topic-number" aria-hidden="true"><?= $number; ?></span>
                            <span class="bc-topic-label"><?= bc_e($label); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <?php if (bc_flag('bootcamp_popular_collection')): ?>
        <section class="bc-discovery" id="popular">
            <div class="bc-section-heading">
                <div>
                    <span class="bc-section-kicker"><?= __('Popular collection'); ?></span>
                    <h2><?= __('Books readers come back to.'); ?></h2>
                </div>
                <a href="index.php?search=search" class="bc-text-link"><?= __('Explore all books'); ?> <span aria-hidden="true">↗</span></a>
            </div>
            <?php if (bc_flag('bootcamp_popular_subject')): ?>
                <div class="bc-subject-row" data-bc-subjects="index.php?p=api/subject/popular" hidden></div>
            <?php endif; ?>
            <div class="bc-collection-area" data-bc-collection="index.php?p=api/biblio/popular"></div>
        </section>
    <?php endif; ?>

    <?php if (bc_flag('bootcamp_new_collection')): ?>
        <section class="bc-discovery bc-discovery--latest" id="latest">
            <div class="bc-section-heading">
                <div>
                    <span class="bc-section-kicker"><?= __('New arrived'); ?></span>
                    <h2><?= __('Fresh additions to the library.'); ?></h2>
                </div>
                <a href="index.php?search=search" class="bc-text-link"><?= __('See catalogue'); ?> <span aria-hidden="true">↗</span></a>
            </div>
            <div class="bc-collection-area" data-bc-collection="index.php?p=api/biblio/latest"></div>
        </section>
    <?php endif; ?>

    <?php if (bc_flag('bootcamp_top_reader')): ?>
        <section class="bc-discovery bc-discovery--readers" id="readers" data-bc-readers-section hidden>
            <div class="bc-section-heading">
                <div>
                    <span class="bc-section-kicker"><?= __('Top reader of the year'); ?></span>
                    <h2><?= __('Our most active readers.'); ?></h2>
                </div>
            </div>
            <div class="bc-reader-grid" data-bc-readers="index.php?p=api/member/top"></div>
        </section>
    <?php endif; ?>

    <?php if ($showContact): ?>
        <section class="bc-discovery bc-contact" id="contact">
            <div class="bc-contact-copy">
                <span class="bc-section-kicker"><?= __('Visit us'); ?></span>
                <h2><?= bc_e($libraryName); ?></h2>
                <?php if ($contactDesc !== ''): ?>
                    <div class="bc-contact-desc"><?= $contactDesc; ?></div>
                <?php endif; ?>
            </div>
            <?php if ($mapLink !== ''): ?>
                <div class="bc-contact-map">
                    <iframe src="<?= bc_e($mapLink); ?>" title="<?= bc_e(__('Library location map')); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>
