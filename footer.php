<?php
$cta_subtitle = get_option('david_footer_cta_subtitle');
$cta_title    = get_option('david_footer_cta_title');
$cta_btn_text = get_option('david_footer_cta_btn_text');
$cta_btn_url  = get_option('david_footer_cta_btn_url');

$about_title  = get_option('david_footer_about_title');
$about_desc   = get_option('david_footer_about_desc');
$fb_url       = get_option('david_footer_fb');
$tw_url       = get_option('david_footer_tw');
$ln_url       = get_option('david_footer_ln');
$ins_url      = get_option('david_footer_ins');

$footer_2_title = get_option('david_footer_2_title', 'Platform');
$footer_3_title = get_option('david_footer_3_title', 'Company');
$footer_4_title = get_option('david_footer_4_title', 'Resources & Tips');

$copyright_text = get_option('david_footer_copyright', '&copy; ' . date('Y') . ' David Portfolio Theme');
?>

<!-- CTA Section -->
<?php if ($cta_title || $cta_subtitle): ?>
<section class="dpt-footer-cta-area">
    <div class="dpt-container">
        <div class="dpt-footer-cta-glass">
            <div class="dpt-grid-row" style="align-items: center;">
                <div class="dpt-grid-desktop-8 dpt-grid-tablet-12 dpt-grid-mobile-12">
                    <div class="dpt-footer-cta-content">
                        <?php if ($cta_subtitle): ?>
                        <span class="dpt-footer-badge-premium"><?php echo esc_html($cta_subtitle); ?></span>
                        <?php endif; ?>
                        <?php if ($cta_title): ?>
                        <h2><?php echo wp_kses_post($cta_title); ?></h2>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($cta_btn_text && $cta_btn_url): ?>
                <div class="dpt-grid-desktop-4 dpt-grid-tablet-12 dpt-grid-mobile-12">
                    <div class="dpt-footer-cta-action" style="text-align: right;">
                        <a href="<?php echo esc_url($cta_btn_url); ?>" class="dpt-btn dpt-btn-primary dpt-footer-btn-primary dpt-footer-btn-lg">
                            <?php echo esc_html($cta_btn_text); ?> <i class="fa fa-calendar"></i>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Footer -->
<footer class="dpt-footer-premium">
    <div class="dpt-container">
        <div class="dpt-grid-row">

            <!-- About Section -->
            <div class="dpt-grid-desktop-6 dpt-grid-tablet-6 dpt-grid-mobile-12">
                <div class="dpt-footer-col-brand">
    <?php if ($about_title): ?>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="dpt-footer-logo">
            <?php echo esc_html($about_title); ?>
        </a>
    <?php endif; ?>

    <?php if ($about_desc): ?>
        <p class="dpt-footer-desc"><?php echo wp_kses_post($about_desc); ?></p>
    <?php endif; ?>

    <div class="dpt-footer-social-stack">
        <?php if ($fb_url): ?>
            <a href="<?php echo esc_url($fb_url); ?>" class="dpt-footer-social-link" aria-label="Facebook">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/></svg>
            </a>
        <?php endif; ?>

        <?php if ($tw_url): ?>
            <a href="<?php echo esc_url($tw_url); ?>" class="dpt-footer-social-link" aria-label="Twitter">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231 5.451-6.231Zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77Z"/></svg>
            </a>
        <?php endif; ?>

        <?php if ($ln_url): ?>
            <a href="<?php echo esc_url($ln_url); ?>" class="dpt-footer-social-link" aria-label="LinkedIn">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M20.5 2h-17A1.5 1.5 0 0 0 2 3.5v17A1.5 1.5 0 0 0 3.5 22h17a1.5 1.5 0 0 0 1.5-1.5v-17A1.5 1.5 0 0 0 20.5 2ZM8 19H5v-9h3v9ZM6.5 8.25a1.75 1.75 0 1 1 0-3.5 1.75 1.75 0 0 1 0 3.5ZM19 19h-3v-4.74c0-1.42-.6-1.93-1.38-1.93A1.74 1.74 0 0 0 13 14.05V19h-3v-9h3v1.24a4.12 4.12 0 0 1 3.25-1.49c2 0 2.75 1.35 2.75 3.1V19Z"/></svg>
            </a>
        <?php endif; ?>

        <?php if ($ins_url): ?>
            <a href="<?php echo esc_url($ins_url); ?>" class="dpt-footer-social-link" aria-label="Instagram">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2c2.717 0 3.056.01 4.122.058 1.066.048 1.79.218 2.427.465a4.902 4.902 0 0 1 1.772 1.153 4.902 4.902 0 0 1 1.153 1.772c.247.637.417 1.361.465 2.427.048 1.066.058 1.405.058 4.122s-.01 3.056-.058 4.122c-.048 1.066-.218 1.79-.465 2.427a4.88 4.88 0 0 1-1.153 1.772 4.88 4.88 0 0 1-1.772 1.153c-.637.247-1.361.417-2.427.465-1.066.048-1.405.058-4.122.058s-3.056-.01-4.122-.058c-1.066-.048-1.79-.218-2.427-.465a4.89 4.89 0 0 1-1.772-1.153 4.904 4.904 0 0 1-1.153-1.772c-.247-.637-.417-1.361-.465-2.427C2.01 15.056 2 14.717 2 12s.01-3.056.058-4.122c.048-1.066.218-1.79.465-2.427a4.88 4.88 0 0 1 1.153-1.772A4.88 4.88 0 0 1 5.45 2.523c.637-.247 1.361-.417 2.427-.465C8.944 2.01 9.283 2 12 2Zm0 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm6.5-.25a1.25 1.25 0 1 0-2.5 0 1.25 1.25 0 0 0 2.5 0ZM12 9a3 3 0 1 1 0 6 3 3 0 0 1 0-6Z"/></svg>
            </a>
        <?php endif; ?>
    </div>
</div>
            </div>

            <!-- Footer Menus -->
            <div class="dpt-grid-desktop-2 dpt-grid-tablet-6 dpt-grid-mobile-12">
                <div class="dpt-footer-col">
                    <h4 class="dpt-footer-title"><?php echo esc_html($footer_2_title); ?></h4>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-1',
                        'menu_class' => 'dpt-footer-links',
                        'container' => false,
                        'fallback_cb' => false,
                    ]);
                    ?>
                </div>
            </div>

            <div class="dpt-grid-desktop-2 dpt-grid-tablet-6 dpt-grid-mobile-12">
                <div class="dpt-footer-col">
                    <h4 class="dpt-footer-title"><?php echo esc_html($footer_3_title); ?></h4>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-2',
                        'menu_class' => 'dpt-footer-links',
                        'container' => false,
                        'fallback_cb' => false,
                    ]);
                    ?>
                </div>
            </div>

            <div class="dpt-grid-desktop-2 dpt-grid-tablet-6 dpt-grid-mobile-12">
                <div class="dpt-footer-col-news">
                    <h4 class="dpt-footer-title"><?php echo esc_html($footer_4_title); ?></h4>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-3',
                        'menu_class' => 'dpt-footer-links',
                        'container' => false,
                        'fallback_cb' => false,
                    ]);
                    ?>
                </div>
            </div>

        </div>

        <!-- Footer Bottom -->
        <div class="dpt-footer-bottom">
            <div class="dpt-footer-bottom-flex">
                <p class="dpt-footer-copyright"><?php echo wp_kses_post($copyright_text); ?></p>
                <div class="dpt-footer-bottom-legal">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-4',
                        'menu_class' => 'dpt-footer-links',
                        'container' => false,
                        'fallback_cb' => false,
                    ]);
                    ?>
                </div>
                <div class="dpt-footer-scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'});" style="cursor: pointer;">
                    Back to Top <i class="fa fa-arrow-up"></i>
                </div>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
