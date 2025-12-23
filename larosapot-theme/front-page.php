<?php get_header(); ?>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container hero-container-split">
            <div class="hero-text">
                <div class="hero-tag"><?php echo esc_html(get_theme_mod('larosapot_hero_tag', 'Temukan Ruang Hijaumu')); ?></div>
                <h1><?php echo esc_html(get_theme_mod('larosapot_hero_title', 'Custom Pot & Plant Supply untuk Semua Kebutuhan Landscape Anda')); ?></h1>
                <p><?php echo esc_html(get_theme_mod('larosapot_hero_desc', 'Larosa adalah perusahaan untuk pemenuhan kebutuhan ruang hijau mulai dari rumah, kantor, kafe, resto, resort, hingga hotel.')); ?></p>
                <div class="hero-buttons">
                    <a href="#form" class="btn btn-primary">Dapatkan katalog Kami</a>
                </div>
            </div>
            <div class="hero-image">
                <?php if (get_theme_mod('larosapot_hero_image')) : ?>
                    <img src="<?php echo esc_url(get_theme_mod('larosapot_hero_image')); ?>" alt="Hero Image" class="hero-img-placeholder" style="object-fit: cover;">
                <?php else : ?>
                    <div class="placeholder-image hero-img-placeholder">Image</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stat-item">
                <h2><?php echo esc_html(get_theme_mod('larosapot_stat_number', '600+')); ?></h2>
                <p><?php echo esc_html(get_theme_mod('larosapot_stat_label', 'Perusahaan')); ?></p>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section id="about" class="why-choose-section">
        <div class="container">
            <div class="section-header text-center">
                <h2><?php echo esc_html(get_theme_mod('larosapot_why_title', 'The Top Choice Luxury Pottery in Indonesia')); ?></h2>
                <p><?php echo esc_html(get_theme_mod('larosapot_why_desc', 'Kami berkomitmen untuk selalu memberikan yang terbaik...')); ?></p>
            </div>
            <div class="features-grid">
                <?php for ($i = 1; $i <= 3; $i++) : ?>
                <div class="feature-card">
                    <div class="icon-placeholder placeholder-image">Icon</div>
                    <h3><?php echo esc_html(get_theme_mod("larosapot_feature_{$i}_title", "Feature $i")); ?></h3>
                    <p><?php echo esc_html(get_theme_mod("larosapot_feature_{$i}_desc", "Description...")); ?></p>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="service" class="services-section">
        <div class="container">
            <h2 class="section-title text-center"><?php echo esc_html(get_theme_mod('larosapot_services_title', '3 Layanan')); ?></h2>
            <div class="services-grid">
                <?php 
                $service_layouts = [
                    1 => 'text-left',
                    2 => 'image-left',
                    3 => 'text-left'
                ];
                
                for ($i = 1; $i <= 3; $i++) : 
                    // Dynamic Content
                    $tag = get_theme_mod("larosapot_service_{$i}_tag", "Service Tag $i");
                    $title = get_theme_mod("larosapot_service_{$i}_title", "Service Title $i");
                    $desc = get_theme_mod("larosapot_service_{$i}_desc", "Description...");
                    $img = get_theme_mod("larosapot_service_{$i}_image");
                ?>
                
                <div class="service-card">
                    <?php if ($service_layouts[$i] == 'image-left') : ?>
                        <!-- Image Left Layout -->
                        <div class="service-image <?php echo !$img ? 'placeholder-image' : ''; ?>" 
                             style="<?php echo $img ? "background: url(" . esc_url($img) . ") center/cover no-repeat;" : ''; ?>">
                             <?php if(!$img) echo "Image"; ?>
                        </div>
                        <div class="service-content">
                            <div class="service-tag"><?php echo esc_html($tag); ?></div>
                            <h4><?php echo esc_html($title); ?></h4>
                            <p><?php echo esc_html($desc); ?></p>
                        </div>
                    <?php else : ?>
                        <!-- Text Left Layout -->
                        <div class="service-content">
                            <div class="service-tag"><?php echo esc_html($tag); ?></div>
                            <h4><?php echo esc_html($title); ?></h4>
                            <p><?php echo esc_html($desc); ?></p>
                        </div>
                        <div class="service-image <?php echo !$img ? 'placeholder-image' : ''; ?>" 
                             style="<?php echo $img ? "background: url(" . esc_url($img) . ") center/cover no-repeat;" : ''; ?>">
                             <?php if(!$img) echo "Image"; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- Products Preview -->
    <section id="product" class="products-section">
        <div class="container">
            <h2 class="section-title"><?php echo esc_html(get_theme_mod('larosapot_products_title', 'Produk')); ?></h2>
            <div class="products-grid">
                <?php for ($i = 1; $i <= 4; $i++) : 
                    $p_name = get_theme_mod("larosapot_product_{$i}_name", "Product $i");
                    $p_img = get_theme_mod("larosapot_product_{$i}_image");
                ?>
                <div class="product-card <?php echo !$p_img ? 'placeholder-image' : ''; ?>"
                     style="<?php echo $p_img ? "background: url(" . esc_url($p_img) . ") center/cover no-repeat;" : ''; ?>">
                    <?php if(!$p_img) echo esc_html($p_name); ?>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimoni" class="testimonials-section">
        <div class="container">
            <h2 class="section-title text-center"><?php echo esc_html(get_theme_mod('larosapot_testi_title', 'Testimoni')); ?></h2>
            <p class="text-center"><?php echo esc_html(get_theme_mod('larosapot_testi_desc', 'Excellent...')); ?></p>
            <div class="testimonials-grid">
                <?php for ($i = 1; $i <= 2; $i++) : ?>
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p><?php echo esc_html(get_theme_mod("larosapot_testi_{$i}_text", "Review...")); ?></p>
                    <div class="user"><?php echo esc_html(get_theme_mod("larosapot_testi_{$i}_user", "User Name")); ?></div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- Gallery -->
    <section class="gallery-section">
        <div class="container">
            <h2 class="section-title text-center"><?php echo esc_html(get_theme_mod('larosapot_gallery_title', 'Galeri')); ?></h2>
            <p class="text-center"><?php echo esc_html(get_theme_mod('larosapot_gallery_desc', 'Jelajahi...')); ?></p>
            <div class="gallery-grid">
                <?php for ($i = 1; $i <= 4; $i++) : 
                    $g_img = get_theme_mod("larosapot_gallery_{$i}_image");
                ?>
                <div class="gallery-item <?php echo !$g_img ? 'placeholder-image' : ''; ?>"
                     style="<?php echo $g_img ? "background: url(" . esc_url($g_img) . ") center/cover no-repeat;" : ''; ?>">
                     <?php if(!$g_img) echo "Gallery $i"; ?>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container text-center">
            <h2><?php echo esc_html(get_theme_mod('larosapot_cta_title', 'Bringing Luxury...')); ?></h2>
            <p><?php echo esc_html(get_theme_mod('larosapot_cta_text', 'Mereka sudah mencobanya...')); ?></p>
             <div class="cta-buttons">
                <a href="#contact" class="btn btn-primary">Konsultasikan Sekarang</a>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
