<?php
/**
 * Bootcamp theme configuration.
 * Values below are defaults; they can be overridden from System > Theme.
 */

$sysconf['template']['base'] = 'php';
$sysconf['template']['responsive'] = true;

$sysconf['template']['bootcamp_app_url'] = $sysconf['template']['bootcamp_app_url'] ?? '';
$sysconf['template']['bootcamp_hero_image'] = $sysconf['template']['bootcamp_hero_image'] ?? 'https://images.unsplash.com/photo-1519682337058-a94d519337bc?auto=format&fit=crop&fm=jpg&q=85&w=1500';
$sysconf['template']['bootcamp_topics'] = $sysconf['template']['bootcamp_topics'] ?? 1;
$sysconf['template']['bootcamp_latest_news'] = $sysconf['template']['bootcamp_latest_news'] ?? 1;
$sysconf['template']['bootcamp_popular_collection'] = $sysconf['template']['bootcamp_popular_collection'] ?? 1;
$sysconf['template']['bootcamp_popular_subject'] = $sysconf['template']['bootcamp_popular_subject'] ?? 1;
$sysconf['template']['bootcamp_new_collection'] = $sysconf['template']['bootcamp_new_collection'] ?? 1;
$sysconf['template']['bootcamp_top_reader'] = $sysconf['template']['bootcamp_top_reader'] ?? 1;
$sysconf['template']['bootcamp_contact'] = $sysconf['template']['bootcamp_contact'] ?? 1;
$sysconf['template']['bootcamp_contact_desc'] = $sysconf['template']['bootcamp_contact_desc'] ?? '';
$sysconf['template']['bootcamp_map_link'] = $sysconf['template']['bootcamp_map_link'] ?? '';
$sysconf['template']['bootcamp_fb_link'] = $sysconf['template']['bootcamp_fb_link'] ?? '';
$sysconf['template']['bootcamp_twitter_link'] = $sysconf['template']['bootcamp_twitter_link'] ?? '';
$sysconf['template']['bootcamp_youtube_link'] = $sysconf['template']['bootcamp_youtube_link'] ?? '';
$sysconf['template']['bootcamp_instagram_link'] = $sysconf['template']['bootcamp_instagram_link'] ?? '';
$sysconf['template']['bootcamp_footer_about_us'] = $sysconf['template']['bootcamp_footer_about_us'] ?? '';
$sysconf['template']['visitor_log_voice'] = $sysconf['template']['visitor_log_voice'] ?? 1;

$bootcampToggle = [[1, __('Show')], [0, __('Hide')]];

$sysconf['template']['option'][$sysconf['template']['theme']] = [
    'app-url' => [
        'dbfield' => 'bootcamp_app_url',
        'label' => __('Download App URL (leave empty to hide the menu)'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'hero-image' => [
        'dbfield' => 'bootcamp_hero_image',
        'label' => __('Hero Image URL'),
        'type' => 'longtext',
        'default' => 'https://images.unsplash.com/photo-1519682337058-a94d519337bc?auto=format&fit=crop&fm=jpg&q=85&w=1500',
        'width' => '100',
        'max' => 1000
    ],
    'topics' => [
        'dbfield' => 'bootcamp_topics',
        'label' => __('Browse by Topic'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $bootcampToggle
    ],
    'latest-news' => [
        'dbfield' => 'bootcamp_latest_news',
        'label' => __('Latest News Highlights'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $bootcampToggle
    ],
    'popular-collection' => [
        'dbfield' => 'bootcamp_popular_collection',
        'label' => __('Popular Collection'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $bootcampToggle
    ],
    'popular-subject' => [
        'dbfield' => 'bootcamp_popular_subject',
        'label' => __('Popular Subjects'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $bootcampToggle
    ],
    'new-collection' => [
        'dbfield' => 'bootcamp_new_collection',
        'label' => __('New Collection'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $bootcampToggle
    ],
    'top-reader' => [
        'dbfield' => 'bootcamp_top_reader',
        'label' => __('Top Reader'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $bootcampToggle
    ],
    'contact' => [
        'dbfield' => 'bootcamp_contact',
        'label' => __('Contact & Map Section'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $bootcampToggle
    ],
    'contact-desc' => [
        'dbfield' => 'bootcamp_contact_desc',
        'label' => __('Contact Description'),
        'type' => 'ckeditor',
        'default' => '',
    ],
    'map-link' => [
        'dbfield' => 'bootcamp_map_link',
        'label' => __('Map URL (Google Maps embed link)'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'fb-link' => [
        'dbfield' => 'bootcamp_fb_link',
        'label' => __('Facebook URL'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'twitter-link' => [
        'dbfield' => 'bootcamp_twitter_link',
        'label' => __('Twitter URL'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'youtube-link' => [
        'dbfield' => 'bootcamp_youtube_link',
        'label' => __('Youtube URL'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'instagram-link' => [
        'dbfield' => 'bootcamp_instagram_link',
        'label' => __('Instagram URL'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'footer-about-us' => [
        'dbfield' => 'bootcamp_footer_about_us',
        'label' => __('Footer About Us'),
        'type' => 'ckeditor',
        'default' => '',
    ],
    'visitor-voice' => [
        'dbfield' => 'visitor_log_voice',
        'label' => __('Visitor log voice'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => [[1, __('Enable')], [0, __('Disable')]]
    ],
];
