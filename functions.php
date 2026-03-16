<?php
/**
 * David Portfolio Theme Functions
 * * @package DavidPortfolio
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * 1. Theme Setup
 */
function david_portfolio_setup() {
    // Make theme available for translation
    load_plugin_textdomain( 'david-portfolio-elementor', get_template_directory() . '/languages' );

    // Core WP Features
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Register Menus
    register_nav_menus( [
        'primary'  => esc_html__( 'Primary Menu', 'david-portfolio-elementor' ),
        'footer-1' => esc_html__( 'Footer 1', 'david-portfolio-elementor' ),
    ] );
}
add_action( 'after_setup_theme', 'david_portfolio_setup' );

/**
 * 2. Enqueue Global Assets
 * Only styles/scripts used across the whole site (Header/Footer/Global)
 */
function david_portfolio_scripts() {
    // Main Stylesheet (style.css)
    wp_enqueue_style( 'david-main-style', get_stylesheet_uri(), [], '1.0.0' );
    
    // Custom Global CSS
    wp_enqueue_style( 'david-custom-global', get_template_directory_uri() . '/assets/css/style.css', ['david-main-style'], '1.0.0' );

    // Main JS
    wp_enqueue_script( 'david-main-js', get_template_directory_uri() . '/assets/js/script.js', ['jquery'], '1.0.0', true );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'david_portfolio_scripts' );

/**
 * 3. Theme Options & Admin Menu
 * Note: These stay in the theme because they control Global Header/Footer 
 * that are NOT part of the Elementor page content.
 */
require_once get_template_directory() . '/inc/admin-options.php';

function dpt_simple_breadcrumb() {
    if (is_front_page()) return;

    echo '<nav class="dpt-breadcrumb dpt-mb-20" style="font-weight: 600; font-size: 0.9rem;">';
    echo '<a href="' . home_url() . '" class="dpt-text-muted">Home</a>';
    echo '<span class="dpt-text-muted" style="margin: 0 10px;">/</span>';

    if (is_single()) {
        $categories = get_the_category();
        if ($categories) {
            echo '<a href="' . get_category_link($categories[0]->term_id) . '" class="dpt-text-muted">' . esc_html($categories[0]->name) . '</a>';
            echo '<span class="dpt-text-muted" style="margin: 0 10px;">/</span>';
        }
        echo '<span class="dpt-gradient-txt">' . get_the_title() . '</span>';
    }
    echo '</nav>';
}

/**
 * 4. TGM Plugin Activation
 */
require_once get_template_directory() . '/inc/class-tgm-plugin-activation.php';

function david_portfolio_register_required_plugins() {
    $plugins = [
        // Required: Elementor
        [
            'name'      => 'Elementor Page Builder',
            'slug'      => 'elementor',
            'required'  => true,
        ],
        // Recommended: Contact Form 7
        [
            'name'      => 'Contact Form 7',
            'slug'      => 'contact-form-7',
            'required'  => false,
        ],
        // Example of a Bundled Plugin (if you had one in your theme)
        [
            'name'               => 'David Core Plugin',
            'slug'               => 'david-core',
            'source'             => get_template_directory() . '/inc/david-portfolio-elementor.zip',
            'required'           => true,
            'version'            => '1.0.0',
        ],
    ];

    $config = [
        'id'           => 'david-portfolio',        // Unique ID for hashing notices
        'default_path' => '',                      // Default absolute path to bundled plugins
        'menu'         => 'tgmpa-install-plugins', // Menu slug
        'has_notices'  => true,                    // Show admin notices
        'dismissable'  => true,                    // If false, user cannot dismiss notice
        'is_automatic' => false,                   // Automatically activate plugins after installation
        'message'      => '',                      // Message to output right before the plugins table
    ];

    tgmpa( $plugins, $config );
}
add_action( 'tgmpa_register', 'david_portfolio_register_required_plugins' );

/**
 * 5. Auto-setup Menu and Front Page
 */
function david_portfolio_theme_setup_automation() {
    // 1. Define Menu Name
    $menu_name = 'Primary Menu';
    $location  = 'primary'; // Matches your register_nav_menus() slug

    // Check if the location is already assigned
    $locations = get_theme_mod( 'nav_menu_locations' );
    
    if ( empty( $locations[ $location ] ) ) {
        
        // Check if menu exists by name, if not, create it
        $menu_id = wp_get_nav_menu_object( $menu_name );
        if ( ! $menu_id ) {
            $menu_id = wp_create_nav_menu( $menu_name );
        }

        // Add "Home" Link
        wp_update_nav_menu_item( $menu_id, 0, [
            'menu-item-title'  => 'Home',
            'menu-item-url'    => home_url( '/' ),
            'menu-item-status' => 'publish',
            'menu-item-type'   => 'custom',
        ]);

        // Add Custom Link: "Portfolio"
        wp_update_nav_menu_item( $menu_id, 0, [
            'menu-item-title'  => 'Portfolio',
            'menu-item-url'    => '#portfolio',
            'menu-item-status' => 'publish',
            'menu-item-type'   => 'custom',
        ]);

        // Assign the menu to the location
        $locations[ $location ] = $menu_id;
        set_theme_mod( 'nav_menu_locations', $locations );
    }

    // 2. Set Home Page Template
    if ( get_option( 'show_on_front' ) !== 'page' ) {
        $home_title = 'Home';
        $home_page = get_page_by_title( $home_title );

        if ( ! $home_page ) {
            $home_id = wp_insert_post([
                'post_title'   => $home_title,
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_content' => '', 
            ]);
        } else {
            $home_id = $home_page->ID;
        }

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $home_id );
        
        // Set Elementor Full Width template if you want
        update_post_meta( $home_id, '_wp_page_template', 'elementor_header_footer' );
    }
}
// Use 'after_setup_theme' instead of 'after_switch_theme' temporarily to force it to run
add_action( 'after_setup_theme', 'david_portfolio_theme_setup_automation' );