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
        'primary' => 'Huvudmeny',
        'footer-menu' => 'Footer-meny'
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



// Anpassa innehållet i footern
function grona_fonstret_footer_customize_register($wp_customize)
{
    // Skapa en egen sektion
    $wp_customize->add_section('footer_settings', [
        'title' => 'Footer-inställningar',
        'priority' => 31
    ]);

    // Fält för adress
    $wp_customize->add_setting('footer_address', [
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('footer_address', [
        'label' => 'Adress',
        'section' => 'footer_settings',
        'type' => 'text'
    ]);

    // Fält för telefonnummer
    $wp_customize->add_setting('footer_phone', [
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('footer_phone', [
        'label' => 'Telefonnummer',
        'section' => 'footer_settings',
        'type' => 'text'
    ]);

    // Fält för e-post
    $wp_customize->add_setting('footer_email', [
        'default' => '',
        'sanitize_callback' => 'sanitize_email'
    ]);

    $wp_customize->add_control('footer_email', [
        'label' => 'E-postadress',
        'section' => 'footer_settings',
        'type' => 'email'
    ]);


    // Extra adressrad: postnummer och ort
    $wp_customize->add_setting('footer_postal_address', [
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('footer_postal_address', [
        'label' => 'Postnummer och ort',
        'section' => 'footer_settings',
        'type' => 'text'
    ]);

    // Öppettider måndag–fredag
    $wp_customize->add_setting('footer_hours_weekdays', [
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('footer_hours_weekdays', [
        'label' => 'Öppettider Måndag–fredag',
        'section' => 'footer_settings',
        'type' => 'text'
    ]);

    // Öppettider lördag
    $wp_customize->add_setting('footer_hours_saturday', [
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('footer_hours_saturday', [
        'label' => 'Öppettider Lördag',
        'section' => 'footer_settings',
        'type' => 'text'
    ]);

    // Öppettider söndag
    $wp_customize->add_setting('footer_hours_sunday', [
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('footer_hours_sunday', [
        'label' => 'Öppettider Söndag',
        'section' => 'footer_settings',
        'type' => 'text'
    ]);

    // Rubrik för kontaktuppgifter
    $wp_customize->add_setting('footer_contact_heading', [
        'default' => 'Hitta hit',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('footer_contact_heading', [
        'label' => 'Rubrik för kontaktuppgifter',
        'section' => 'footer_settings',
        'type' => 'text'
    ]);

    // Rubrik för öppettider
    $wp_customize->add_setting('footer_hours_heading', [
        'default' => 'Öppettider',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('footer_hours_heading', [
        'label' => 'Rubrik för öppettider',
        'section' => 'footer_settings',
        'type' => 'text'
    ]);

    // Rubrik för utforska
    $wp_customize->add_setting('footer_explore_heading', [
        'default' => 'Utforska',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('footer_explore_heading', [
        'label' => 'Rubrik för utforska',
        'section' => 'footer_settings',
        'type' => 'text'
    ]);
}
add_action('customize_register', 'grona_fonstret_footer_customize_register');



// Anpassa startsidans innehåll
function grona_fonstret_homepage_customize_register($wp_customize)
{

    //Lägga till sektion
    $wp_customize->add_section('homepage_settings', [
        'title' => 'Startsida',
        'priority' => 32
    ]);

    //Spara valt bild-ID
    $wp_customize->add_setting('hero_image', [
        'default' => '',
        'sanitize_callback' => 'absint'
    ]);

    //Möjlighet att välja bild
    $wp_customize->add_control(
        new WP_Customize_Media_Control($wp_customize, 'hero_image', [
            'label' => 'Hero-bild',
            'section' => 'homepage_settings',
            'mime_type' => 'image'
        ])
    );

    //Sparar startsidans underrubrik
    $wp_customize->add_setting('start_subtitle', [
        'default' => 'Blommor för livets alla stunder',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    //Skapar ett textfält där administratören kan ändra underrubriken
    $wp_customize->add_control('start_subtitle', [
        'label' => 'Underrubrik på startsidan',
        'section' => 'homepage_settings',
        'type' => 'text'
    ]);

    //Sparar startsidans dekorationsbild
    $wp_customize->add_setting('decoration_image', [
        'default' => '',
        'sanitize_callback' => 'absint'
    ]);

    //Skapar möjlighet för administratören att välja en dekorationsbild
    $wp_customize->add_control(
        new WP_Customize_Media_Control($wp_customize, 'decoration_image', [
            'label' => 'Dekorations-bild',
            'section' => 'homepage_settings',
            'mime_type' => 'image'
        ])
    );

    //Sparar startsidans första sektionsrubrik
    $wp_customize->add_setting('start_sectionhead_one', [
        'default' => 'Hur kan vi hjälpa dig?',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    //Skapar ett textfält, möjlighet att ändra första sektionsrubriken
    $wp_customize->add_control('start_sectionhead_one', [
        'label' => 'Sektionsrubrik ett',
        'section' => 'homepage_settings',
        'type' => 'text'
    ]);

    //Sparar startsidans andra sektionsrubrik
    $wp_customize->add_setting('start_sectionhead_two', [
        'default' => 'Aktuellt just nu',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    //Skapar ett textfält, möjlighet att ändra andra sektionsrubriken
    $wp_customize->add_control('start_sectionhead_two', [
        'label' => 'Sektionsrubrik två',
        'section' => 'homepage_settings',
        'type' => 'text'
    ]);
}
add_action('customize_register', 'grona_fonstret_homepage_customize_register');


// Registrera innehållstypen Produkter
function grona_fonstret_register_products()
{
    register_post_type('product', [
        'labels' => [
            'name' => 'Produkter',
            'singular_name' => 'Produkt',
            'add_new' => 'Lägg till produkt',
            'add_new_item' => 'Lägg till ny produkt',
            'edit_item' => 'Redigera produkt',
            'all_items' => 'Alla produkter'
        ],

        'public' => true,
        'has_archive' => false,
        'menu_icon' => 'dashicons-basket',

        'supports' => [
            'title',
            'editor',
            'thumbnail'
        ],

        'show_in_rest' => true
    ]);
}

add_action('init', 'grona_fonstret_register_products');

// Registrera kategorier för produkter
function grona_fonstret_register_product_categories()
{
    register_taxonomy('product_category', 'product', [
        'labels' => [
            'name' => 'Produktkategorier',
            'singular_name' => 'Produktkategori',
            'all_items' => 'Alla produktkategorier',
            'edit_item' => 'Redigera kategori',
            'add_new_item' => 'Lägg till ny kategori'
        ],

        'hierarchical' => true,
        'show_in_rest' => true
    ]);
}

add_action('init', 'grona_fonstret_register_product_categories');


// Inställningar för Essential Form
add_filter('essential_form_settings', function ($options) {

    return array_merge($options, [
        'email_to' => get_option('admin_email'),
    ]);
});
