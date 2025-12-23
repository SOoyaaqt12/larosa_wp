<?php
function larosapot_scripts() {
    // Enqueue styles
    wp_enqueue_style('larosapot-style', get_stylesheet_uri());
    
    // Enqueue Google Fonts
    wp_enqueue_style('larosapot-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap', array(), null);

    // Enqueue scripts
    wp_enqueue_script('larosapot-script', get_template_directory_uri() . '/script.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'larosapot_scripts');

function larosapot_setup() {
    // Add dynamic title tag support
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'larosapot_setup');

// Customizer Settings
function larosapot_customize_register($wp_customize) {
    // 1. Top Bar Section
    $wp_customize->add_section('larosapot_topbar_section', array(
        'title' => __('Top Bar Settings', 'larosapot'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('larosapot_topbar_text', array(
        'default' => 'Dapatkan Ruang Hijau Impianmu Disini',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('larosapot_topbar_text', array(
        'label' => __('Marquee Text', 'larosapot'),
        'section' => 'larosapot_topbar_section',
        'type' => 'text',
    ));

    // 2. Hero Section
    $wp_customize->add_section('larosapot_hero_section', array(
        'title' => __('Hero Section', 'larosapot'),
        'priority' => 31,
    ));

    $wp_customize->add_setting('larosapot_hero_tag', array('default' => 'Temukan Ruang Hijaumu'));
    $wp_customize->add_control('larosapot_hero_tag', array(
        'label' => __('Hero Tag', 'larosapot'),
        'section' => 'larosapot_hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('larosapot_hero_title', array('default' => 'Custom Pot & Plant Supply untuk Semua Kebutuhan Landscape Anda'));
    $wp_customize->add_control('larosapot_hero_title', array(
        'label' => __('Hero Title', 'larosapot'),
        'section' => 'larosapot_hero_section',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('larosapot_hero_desc', array('default' => 'Larosa adalah perusahaan untuk pemenuhan kebutuhan ruang hijau mulai dari rumah, kantor, kafe, resto, resort, hingga hotel.'));
    $wp_customize->add_control('larosapot_hero_desc', array(
        'label' => __('Hero Description', 'larosapot'),
        'section' => 'larosapot_hero_section',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('larosapot_hero_image');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'larosapot_hero_image', array(
        'label' => __('Hero Image (Right Side)', 'larosapot'),
        'section' => 'larosapot_hero_section',
    )));

    // 3. Stats Section
    $wp_customize->add_section('larosapot_stats_section', array('title' => __('Stats Section', 'larosapot'), 'priority' => 32));
    
    $wp_customize->add_setting('larosapot_stat_number', array('default' => '600+'));
    $wp_customize->add_control('larosapot_stat_number', array('label' => 'Stat Number', 'section' => 'larosapot_stats_section', 'type' => 'text'));
    
    $wp_customize->add_setting('larosapot_stat_label', array('default' => 'Perusahaan'));
    $wp_customize->add_control('larosapot_stat_label', array('label' => 'Stat Label', 'section' => 'larosapot_stats_section', 'type' => 'text'));

    // 4. Why Choose Us
    $wp_customize->add_section('larosapot_why_section', array('title' => __('Why Choose Us', 'larosapot'), 'priority' => 33));
    
    $wp_customize->add_setting('larosapot_why_title', array('default' => 'The Top Choice Luxury Pottery in Indonesia'));
    $wp_customize->add_control('larosapot_why_title', array('label' => 'Section Title', 'section' => 'larosapot_why_section', 'type' => 'text'));

    $wp_customize->add_setting('larosapot_why_desc', array('default' => 'Kami berkomitmen untuk selalu memberikan yang terbaik...'));
    $wp_customize->add_control('larosapot_why_desc', array('label' => 'Section Description', 'section' => 'larosapot_why_section', 'type' => 'textarea'));

    // Features 1-3
    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("larosapot_feature_{$i}_title", array('default' => "Feature $i Title"));
        $wp_customize->add_control("larosapot_feature_{$i}_title", array('label' => "Feature $i Title", 'section' => 'larosapot_why_section', 'type' => 'text'));
        
        $wp_customize->add_setting("larosapot_feature_{$i}_desc", array('default' => "Description for feature $i"));
        $wp_customize->add_control("larosapot_feature_{$i}_desc", array('label' => "Feature $i Desc", 'section' => 'larosapot_why_section', 'type' => 'textarea'));
    }

    // 5. Services Section
    $wp_customize->add_section('larosapot_services_section', array('title' => __('Services Section', 'larosapot'), 'priority' => 34));
    $wp_customize->add_setting('larosapot_services_title', array('default' => '3 Layanan'));
    $wp_customize->add_control('larosapot_services_title', array('label' => 'Section Title', 'section' => 'larosapot_services_section', 'type' => 'text'));

    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("larosapot_service_{$i}_tag", array('default' => "Service Tag $i"));
        $wp_customize->add_control("larosapot_service_{$i}_tag", array('label' => "Service $i Tag", 'section' => 'larosapot_services_section', 'type' => 'text'));

        $wp_customize->add_setting("larosapot_service_{$i}_title", array('default' => "Service Title $i"));
        $wp_customize->add_control("larosapot_service_{$i}_title", array('label' => "Service $i Title", 'section' => 'larosapot_services_section', 'type' => 'text'));

        $wp_customize->add_setting("larosapot_service_{$i}_desc", array('default' => "Service Description $i"));
        $wp_customize->add_control("larosapot_service_{$i}_desc", array('label' => "Service $i Desc", 'section' => 'larosapot_services_section', 'type' => 'textarea'));

        $wp_customize->add_setting("larosapot_service_{$i}_image");
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "larosapot_service_{$i}_image", array(
            'label' => "Service $i Image",
            'section' => 'larosapot_services_section',
        )));
    }

    // 6. Products Section
    $wp_customize->add_section('larosapot_products_section', array('title' => __('Products Section', 'larosapot'), 'priority' => 35));
    $wp_customize->add_setting('larosapot_products_title', array('default' => 'Produk'));
    $wp_customize->add_control('larosapot_products_title', array('label' => 'Section Title', 'section' => 'larosapot_products_section', 'type' => 'text'));

    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("larosapot_product_{$i}_name", array('default' => "Product $i"));
        $wp_customize->add_control("larosapot_product_{$i}_name", array('label' => "Product $i Name", 'section' => 'larosapot_products_section', 'type' => 'text'));
        
        $wp_customize->add_setting("larosapot_product_{$i}_image");
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "larosapot_product_{$i}_image", array(
            'label' => "Product $i Image",
            'section' => 'larosapot_products_section',
        )));
    }

    // 7. Testimonials
    $wp_customize->add_section('larosapot_testimonials_section', array('title' => __('Testimonials', 'larosapot'), 'priority' => 36));
    $wp_customize->add_setting('larosapot_testi_title', array('default' => 'Testimoni by Google Review'));
    $wp_customize->add_control('larosapot_testi_title', array('label' => 'Section Title', 'section' => 'larosapot_testimonials_section', 'type' => 'text'));
    
    $wp_customize->add_setting('larosapot_testi_desc', array('default' => 'Excellent, Trusted, Best...'));
    $wp_customize->add_control('larosapot_testi_desc', array('label' => 'Section Desc', 'section' => 'larosapot_testimonials_section', 'type' => 'textarea'));

    for ($i = 1; $i <= 2; $i++) {
        $wp_customize->add_setting("larosapot_testi_{$i}_text", array('default' => "Review content..."));
        $wp_customize->add_control("larosapot_testi_{$i}_text", array('label' => "Testimonial $i Text", 'section' => 'larosapot_testimonials_section', 'type' => 'textarea'));

        $wp_customize->add_setting("larosapot_testi_{$i}_user", array('default' => "User Name $i"));
        $wp_customize->add_control("larosapot_testi_{$i}_user", array('label' => "Testimonial $i User", 'section' => 'larosapot_testimonials_section', 'type' => 'text'));
    }

    // 8. Gallery
    $wp_customize->add_section('larosapot_gallery_section', array('title' => __('Gallery', 'larosapot'), 'priority' => 37));
    $wp_customize->add_setting('larosapot_gallery_title', array('default' => 'Produk Larosa di Pelanggan'));
    $wp_customize->add_control('larosapot_gallery_title', array('label' => 'Section Title', 'section' => 'larosapot_gallery_section', 'type' => 'text'));
    
    $wp_customize->add_setting('larosapot_gallery_desc', array('default' => 'Jelajahi inspirasi...'));
    $wp_customize->add_control('larosapot_gallery_desc', array('label' => 'Section Desc', 'section' => 'larosapot_gallery_section', 'type' => 'textarea'));

    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("larosapot_gallery_{$i}_image");
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "larosapot_gallery_{$i}_image", array(
            'label' => "Gallery Image $i",
            'section' => 'larosapot_gallery_section',
        )));
    }

    // 9. CTA Bottom
    $wp_customize->add_section('larosapot_cta_section', array('title' => __('CTA Bottom', 'larosapot'), 'priority' => 38));
    $wp_customize->add_setting('larosapot_cta_title', array('default' => 'Bringing Luxury in Every Green Space'));
    $wp_customize->add_control('larosapot_cta_title', array('label' => 'CTA Title', 'section' => 'larosapot_cta_section', 'type' => 'text'));

    $wp_customize->add_setting('larosapot_cta_text', array('default' => 'Mereka sudah mencobanya, sekarang giliranmu...'));
    $wp_customize->add_control('larosapot_cta_text', array('label' => 'CTA Text', 'section' => 'larosapot_cta_section', 'type' => 'textarea'));

    // 10. Contact Info (Footer)
    $wp_customize->add_section('larosapot_contact_section', array(
        'title' => __('Contact Info', 'larosapot'),
        'priority' => 39,
    ));

    $wp_customize->add_setting('larosapot_address', array('default' => 'Jl. Perikanan Darat No.51...'));
    $wp_customize->add_control('larosapot_address', array('label' => 'Address', 'section' => 'larosapot_contact_section', 'type' => 'textarea'));

    $wp_customize->add_setting('larosapot_phone', array('default' => '0812-3779-8282'));
    $wp_customize->add_control('larosapot_phone', array('label' => 'Phone', 'section' => 'larosapot_contact_section', 'type' => 'text'));

    $wp_customize->add_setting('larosapot_email', array('default' => 'larosapot@gmail.com'));
    $wp_customize->add_control('larosapot_email', array('label' => 'Email', 'section' => 'larosapot_contact_section', 'type' => 'text'));
}
add_action('customize_register', 'larosapot_customize_register');
