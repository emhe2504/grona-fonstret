<?php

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
