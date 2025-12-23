    <!-- Footer -->
    <footer id="contact" class="site-footer">
        <div class="container footer-grid">
            <div class="footer-info">
                <h3>Larosapot</h3>
                <p><?php echo get_theme_mod('larosapot_address', 'Jl. Perikanan Darat No.51, RT.01/RW.02, Kedung Waringin, Kec. Tanah Sereal, Kota Bogor, Jawa Barat 16164'); ?></p>
                <p><?php echo get_theme_mod('larosapot_phone', '0812-3779-8282'); ?></p>
                <p><?php echo get_theme_mod('larosapot_email', 'larosapot@gmail.com'); ?></p>
            </div>
            <div class="footer-form" id="form">
                <h3>Konsultasikan Secara Gratis Ruangan Hijau Impianmu di Larosa</h3>
                <form>
                     <input type="text" placeholder="Nama Anda">
                     <input type="text" placeholder="No WhatsApp">
                     <textarea placeholder="Pesan Anda"></textarea>
                     <button type="submit" class="btn btn-primary">Kirim</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom text-center">
            <p>&copy; 2025 Larosapot. All rights reserved.</p>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
