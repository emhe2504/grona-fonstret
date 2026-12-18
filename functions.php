<?php

// Laddar in CSS- och JavaScript-filer som byggts med Vite
function grona_fonstret_enqueue_assets()
{

    $manifest_path = get_theme_file_path('/assets/.vite/manifest.json');

    if (!file_exists($manifest_path)) {
        return;
    }

    $manifest = json_decode(file_get_contents($manifest_path), true);

    if (!is_array($manifest)) {
        return;
    }

    $js_entry = $manifest['src/js/main.js'] ?? null;
    $css_entry = $manifest['src/css/main.css'] ?? null;

    if (!empty($css_entry['file'])) {
        wp_enqueue_style(
            'grona-fonstret-style',
            get_theme_file_uri('/assets/' . $css_entry['file']),
            [],
            null
        );
    }

    if (!empty($js_entry['file'])) {
        wp_enqueue_script(
            'grona-fonstret-main',
            get_theme_file_uri('/assets/' . $js_entry['file']),
            [],
            null,
            true
        );
    }
}

add_action('wp_enqueue_scripts', 'grona_fonstret_enqueue_assets');


// Grundinställningar för WordPress-temat
function grona_fonstret_theme_setup()
{
    // Aktivera stöd för automatiska sidtitlar
    add_theme_support('title-tag');

    // Aktivera stöd för logotyp
    add_theme_support('custom-logo');

    // Aktivera stöd för utvalda bilder
    add_theme_support('post-thumbnails');

    // Registrera menyplatser
    register_nav_menus([
        'primary' => 'Huvudmeny'
    ]);
}

add_action('after_setup_theme', 'grona_fonstret_theme_setup');
