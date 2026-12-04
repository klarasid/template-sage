<?php
/**
 * Sage theme configuration.
 * Values below are defaults; they can be overridden from System > Theme.
 */

$sysconf['template']['base'] = 'php';
$sysconf['template']['responsive'] = true;

$sysconf['template']['sage_app_url'] = $sysconf['template']['sage_app_url'] ?? '';
$sysconf['template']['sage_hero_image'] = $sysconf['template']['sage_hero_image'] ?? 'https://images.unsplash.com/photo-1519682337058-a94d519337bc?auto=format&fit=crop&fm=jpg&q=85&w=1500';
$sysconf['template']['sage_topics'] = $sysconf['template']['sage_topics'] ?? 1;
$sysconf['template']['sage_latest_news'] = $sysconf['template']['sage_latest_news'] ?? 1;
$sysconf['template']['sage_popular_collection'] = $sysconf['template']['sage_popular_collection'] ?? 1;
$sysconf['template']['sage_popular_subject'] = $sysconf['template']['sage_popular_subject'] ?? 1;
$sysconf['template']['sage_new_collection'] = $sysconf['template']['sage_new_collection'] ?? 1;
$sysconf['template']['sage_top_reader'] = $sysconf['template']['sage_top_reader'] ?? 1;
$sysconf['template']['sage_contact'] = $sysconf['template']['sage_contact'] ?? 1;
$sysconf['template']['sage_contact_desc'] = $sysconf['template']['sage_contact_desc'] ?? '';
$sysconf['template']['sage_map_link'] = $sysconf['template']['sage_map_link'] ?? '';
$sysconf['template']['sage_fb_link'] = $sysconf['template']['sage_fb_link'] ?? '';
$sysconf['template']['sage_twitter_link'] = $sysconf['template']['sage_twitter_link'] ?? '';
$sysconf['template']['sage_youtube_link'] = $sysconf['template']['sage_youtube_link'] ?? '';
$sysconf['template']['sage_instagram_link'] = $sysconf['template']['sage_instagram_link'] ?? '';
$sysconf['template']['sage_footer_about_us'] = $sysconf['template']['sage_footer_about_us'] ?? '';
$sysconf['template']['visitor_log_voice'] = $sysconf['template']['visitor_log_voice'] ?? 1;

$sageToggle = [[1, __('Show')], [0, __('Hide')]];

$sysconf['template']['option'][$sysconf['template']['theme']] = [
    'app-url' => [
        'dbfield' => 'sage_app_url',
        'label' => __('Download App URL (leave empty to hide the menu)'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'hero-image' => [
        'dbfield' => 'sage_hero_image',
        'label' => __('Hero Image URL'),
        'type' => 'longtext',
        'default' => 'https://images.unsplash.com/photo-1519682337058-a94d519337bc?auto=format&fit=crop&fm=jpg&q=85&w=1500',
        'width' => '100',
        'max' => 1000
    ],
    'topics' => [
        'dbfield' => 'sage_topics',
        'label' => __('Browse by Topic'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $sageToggle
    ],
    'latest-news' => [
        'dbfield' => 'sage_latest_news',
        'label' => __('Latest News Highlights'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $sageToggle
    ],
    'popular-collection' => [
        'dbfield' => 'sage_popular_collection',
        'label' => __('Popular Collection'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $sageToggle
    ],
    'popular-subject' => [
        'dbfield' => 'sage_popular_subject',
        'label' => __('Popular Subjects'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $sageToggle
    ],
    'new-collection' => [
        'dbfield' => 'sage_new_collection',
        'label' => __('New Collection'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $sageToggle
    ],
    'top-reader' => [
        'dbfield' => 'sage_top_reader',
        'label' => __('Top Reader'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $sageToggle
    ],
    'contact' => [
        'dbfield' => 'sage_contact',
        'label' => __('Contact & Map Section'),
        'type' => 'dropdown',
        'default' => 1,
        'data' => $sageToggle
    ],
    'contact-desc' => [
        'dbfield' => 'sage_contact_desc',
        'label' => __('Contact Description'),
        'type' => 'ckeditor',
        'default' => '',
    ],
    'map-link' => [
        'dbfield' => 'sage_map_link',
        'label' => __('Map URL (Google Maps embed link)'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'fb-link' => [
        'dbfield' => 'sage_fb_link',
        'label' => __('Facebook URL'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'twitter-link' => [
        'dbfield' => 'sage_twitter_link',
        'label' => __('Twitter URL'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'youtube-link' => [
        'dbfield' => 'sage_youtube_link',
        'label' => __('Youtube URL'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'instagram-link' => [
        'dbfield' => 'sage_instagram_link',
        'label' => __('Instagram URL'),
        'type' => 'longtext',
        'default' => '',
        'width' => '100',
        'max' => 1000
    ],
    'footer-about-us' => [
        'dbfield' => 'sage_footer_about_us',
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
