<?php
/**
 * The template for displaying 404 pages (Not Found)
 * Package: DavidPortfolio (DPT)
 */

get_header(); ?>

<main id="primary" class="site-main dpt-404-wrapper">
    <div class="dpt-container dpt-text-center">
        <div class="dpt-grid-row align-center">
            <div class="dpt-grid-desktop-12">
                
                <div class="dpt-404-content">
                    <h1 class="dpt-404-number dpt-gradient-txt">404</h1>
                    
                    <h2 class="dpt-mb-20" style="font-size: 2.5rem; letter-spacing: -1px;">
                        <?php esc_html_e( 'Oops! Page Not Found', 'david-portfolio-theme' ); ?>
                    </h2>
                    
                    <p class="dpt-text-muted dpt-mb-20" style="max-width: 600px; margin-left: auto; margin-right: auto; font-size: 1.1rem;">
                        <?php esc_html_e( 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'david-portfolio-theme' ); ?>
                    </p>

                    <div class="dpt-404-search dpt-mb-20">
                        <?php get_search_form(); ?>
                    </div>

                    <div class="dpt-404-actions dpt-mt-50">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dpt-btn dpt-btn-primary">
                            <i class="fas fa-home"></i> <?php esc_html_e( 'Back to Home', 'david-portfolio-theme' ); ?>
                        </a>
                        <a href="javascript:history.back()" class="dpt-btn dpt-btn-outline">
                            <i class="fas fa-arrow-left"></i> <?php esc_html_e( 'Go Back', 'david-portfolio-theme' ); ?>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>