<?php
/**
 * The header for our theme
 *
 * @package David_Portfolio_Theme
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'david-portfolio-elementor' ); ?></a>

	<nav class="dpt-nav-wrapper">
    <div class="dpt-nav-container">
        <div class="dpt-container dpt-nav-flex">

            <a href="<?php echo esc_url(home_url('/')); ?>" class="dpt-logo">
                <?php 
                $logo = get_option('david_header_logo');
                echo $logo ? '<img src="'.esc_url($logo).'" alt="Logo">' : get_bloginfo('name');
                ?>
            </a>

            <div class="dpt-mobile-overlay"></div>

            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'menu_class' => 'dpt-nav-links', // This is what slides in
                'container' => false,
                'fallback_cb' => false,
            ]);
            ?>

            <div class="dpt-nav-actions">
                <?php 
                $btn_text = get_option('david_header_btn_text');
                $btn_url  = get_option('david_header_btn_url');
                if ($btn_text && $btn_url) {
                    echo '<a href="'.esc_url($btn_url).'" class="dpt-btn dpt-btn-nav">'.esc_html($btn_text).'</a>';
                }
                ?>

                <button class="dpt-mobile-toggle" aria-label="Toggle Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>
</nav>
