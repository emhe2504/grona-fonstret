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


// Laddar Google Fonts
function grona_fonstret_enqueue_fonts()
{
    wp_enqueue_style(
        'grona-fonstret-google-fonts',
        'https://fonts.googleapis.com/css2?family=Tangerine:wght@400;700&family=Lora:ital,wght@0,400..700;1,400..700&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap',
        [],
        null
    );
}

add_action('wp_enqueue_scripts', 'grona_fonstret_enqueue_fonts');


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

// Anpassa underrubriken i headern
function grona_fonstret_customize_register($wp_customize)
{
    $wp_customize->add_section('header_settings', [
        'title' => 'Header-inställningar',
        'priority' => 30
    ]);

    $wp_customize->add_setting('header_subtitle', [
        'default' => 'BLOMSTERHANDEL OCH FLORIST',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('header_subtitle', [
        'label' => 'Underrubrik i headern',
        'section' => 'header_settings',
        'type' => 'text'
    ]);
}

add_action('customize_register', 'grona_fonstret_customize_register');
