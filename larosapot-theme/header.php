<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="marquee-container">
            <div class="marquee-text">
                <?php echo get_theme_mod('larosapot_topbar_text', 'Dapatkan Ruang Hijau Impianmu Disini'); ?>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="site-header">
        <div class="container header-container">
            <div class="logo">
                <div class="placeholder-image logo-placeholder">LAROSAPOT</div>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#service">Service</a></li>
                    <li><a href="#product">Product</a></li>
                    <li><a href="#testimoni">Testimoni</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="header-cta">
                <a href="#contact" class="btn btn-primary">Hubungi Kami</a>
            </div>
            <button class="mobile-menu-toggle">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>
