<?php
/**
 * Theme Options for David Portfolio (DPT)
 * Features: Color Pickers, Media Upload, Typography, and Dynamic CSS Output.
 * Version: 1.5.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * 1. Register All Settings
 */
function david_portfolio_register_settings() {
    $settings = [
        // Header Group
        'david_portfolio_header' => [
            'david_header_logo',
            'david_header_btn_text',
            'david_header_bg_color' 
        ],
        // Footer Group
        'david_portfolio_footer' => [
            'david_footer_bg_color',
            'david_footer_cta_subtitle',
            'david_footer_cta_title',
            'david_footer_cta_btn_text',
            'david_footer_cta_btn_url',
            'david_footer_about_title',
            'david_footer_about_desc',
            'david_footer_fb',
            'david_footer_tw',
            'david_footer_ln',
            'david_footer_ins',
            'david_footer_2_title',
            'david_footer_3_title',
            'david_footer_4_title',
            'david_footer_copyright'
        ],
        // Typography Group
        'david_portfolio_typography' => [
            'david_body_font',
            'david_heading_font'
        ]
    ];

    foreach ( $settings as $group => $options ) {
        foreach ( $options as $option ) {
            // Validation Logic
            if ( strpos($option, 'color') !== false ) {
                $callback = 'sanitize_hex_color';
            } elseif ( strpos($option, 'desc') !== false || strpos($option, 'title') !== false || strpos($option, 'copyright') !== false ) {
                $callback = 'wp_kses_post';
            } else {
                $callback = 'sanitize_text_field';
            }
            
            register_setting( $group, $option, [ 'sanitize_callback' => $callback ] );
        }
    }
}
add_action( 'admin_init', 'david_portfolio_register_settings' );

/**
 * 2. Admin Menu & Assets
 */
function david_portfolio_admin_menu() {
    add_menu_page(
        esc_html__( 'David Portfolio', 'david-portfolio' ), 
        esc_html__( 'David Portfolio', 'david-portfolio' ), 
        'manage_options', 
        'david-portfolio-settings', 
        'david_portfolio_settings_page', 
        'dashicons-admin-customizer', 
        61
    );
}
add_action( 'admin_menu', 'david_portfolio_admin_menu' );

function david_portfolio_admin_assets( $hook ) {
    if ( 'toplevel_page_david-portfolio-settings' !== $hook ) return;
    
    wp_enqueue_media();
    wp_enqueue_style( 'wp-color-picker' );
    wp_enqueue_script( 'wp-color-picker' );

    wp_add_inline_style( 'wp-admin', '
        .david-admin-wrap { margin-top: 20px; max-width: 1000px; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        .david-settings-card { background: #fff; padding: 30px; border: 1px solid #dcdcde; border-radius: 12px; margin-top: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .david-settings-card h2 { margin-top: 0; border-bottom: 2px solid #f0f0f1; padding-bottom: 15px; color: #1d2327; font-size: 1.4em; }
        .nav-tab-wrapper { border-bottom: none; margin-bottom: 20px; }
        .nav-tab { border-radius: 6px 6px 0 0; border: 1px solid #ccc; background: #e5e5e5; }
        .nav-tab-active { background: #fff; border-bottom: 2px solid #fff; color: #2271b1; }
        .form-table th { width: 280px; font-weight: 600; }
        .regular-text { border-radius: 4px; border: 1px solid #8c8f94; }
        .david-upload-btn { background: #2271b1 !important; color: #fff !important; border: none !important; padding: 0 15px !important; }
    ' );
}
add_action( 'admin_enqueue_scripts', 'david_portfolio_admin_assets' );

/**
 * 3. Settings Page UI
 */
function david_portfolio_settings_page() {
    $active_tab = isset( $_GET['tab'] ) ? sanitize_text_field( $_GET['tab'] ) : 'header';
    ?>
    <div class="wrap david-admin-wrap">
        <h1><?php esc_html_e( 'Theme Customization Panel', 'david-portfolio' ); ?></h1>

        <h2 class="nav-tab-wrapper">
            <a href="?page=david-portfolio-settings&tab=header" class="nav-tab <?php echo $active_tab == 'header' ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Header Settings', 'david-portfolio' ); ?></a>
            <a href="?page=david-portfolio-settings&tab=footer" class="nav-tab <?php echo $active_tab == 'footer' ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Footer Settings', 'david-portfolio' ); ?></a>
            <a href="?page=david-portfolio-settings&tab=typography" class="nav-tab <?php echo $active_tab == 'typography' ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Typography', 'david-portfolio' ); ?></a>
        </h2>

        <form method="post" action="options.php">
            <?php
            if ( $active_tab == 'header' ) {
                settings_fields( 'david_portfolio_header' );
                ?>
                <div class="david-settings-card">
                    <h2><?php esc_html_e( 'Header & Branding', 'david-portfolio' ); ?></h2>
                    <table class="form-table">
                        <tr>
                            <th><?php esc_html_e( 'Logo Upload', 'david-portfolio' ); ?></th>
                            <td>
                                <input type="text" name="david_header_logo" id="david_header_logo" value="<?php echo esc_attr( get_option( 'david_header_logo' ) ); ?>" class="regular-text">
                                <button class="button david-upload-btn" type="button" data-target="#david_header_logo"><?php esc_html_e( 'Upload', 'david-portfolio' ); ?></button>
                            </td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e( 'Header Background Color', 'david-portfolio' ); ?></th>
                            <td><input type="text" name="david_header_bg_color" value="<?php echo esc_attr( get_option( 'david_header_bg_color', '#ffffff' ) ); ?>" class="david-color-picker"></td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e( 'Button Text', 'david-portfolio' ); ?></th>
                            <td><input type="text" name="david_header_btn_text" value="<?php echo esc_attr( get_option( 'david_header_btn_text' ) ); ?>" class="regular-text" placeholder="Contact Me"></td>
                        </tr>
                    </table>
                </div>
                <?php
            } elseif ( $active_tab == 'footer' ) {
                settings_fields( 'david_portfolio_footer' );
                ?>
                <div class="david-settings-card">
                    <h2><?php esc_html_e( 'Footer Styling', 'david-portfolio' ); ?></h2>
                    <table class="form-table">
                        <tr>
                            <th><?php esc_html_e( 'Global Footer Background', 'david-portfolio' ); ?></th>
                            <td><input type="text" name="david_footer_bg_color" value="<?php echo esc_attr( get_option( 'david_footer_bg_color', '#111111' ) ); ?>" class="david-color-picker"></td>
                        </tr>
                    </table>
                </div>

                <div class="david-settings-card">
                    <h2><?php esc_html_e( 'CTA Section Content', 'david-portfolio' ); ?></h2>
                    <table class="form-table">
                        <tr><th><?php esc_html_e( 'Subtitle', 'david-portfolio' ); ?></th><td><input type="text" name="david_footer_cta_subtitle" value="<?php echo esc_attr( get_option( 'david_footer_cta_subtitle' ) ); ?>" class="regular-text"></td></tr>
                        <tr><th><?php esc_html_e( 'Title', 'david-portfolio' ); ?></th><td><input type="text" name="david_footer_cta_title" value="<?php echo esc_attr( get_option( 'david_footer_cta_title' ) ); ?>" class="regular-text"></td></tr>
                        <tr><th><?php esc_html_e( 'Btn Text', 'david-portfolio' ); ?></th><td><input type="text" name="david_footer_cta_btn_text" value="<?php echo esc_attr( get_option( 'david_footer_cta_btn_text' ) ); ?>" class="regular-text"></td></tr>
                        <tr><th><?php esc_html_e( 'Btn URL', 'david-portfolio' ); ?></th><td><input type="url" name="david_footer_cta_btn_url" value="<?php echo esc_attr( get_option( 'david_footer_cta_btn_url' ) ); ?>" class="regular-text"></td></tr>
                    </table>
                </div>

                <div class="david-settings-card">
                    <h2><?php esc_html_e( 'Social Links & About', 'david-portfolio' ); ?></h2>
                    <table class="form-table">
                        <tr><th><?php esc_html_e( 'Footer About Title', 'david-portfolio' ); ?></th><td><input type="text" name="david_footer_about_title" value="<?php echo esc_attr( get_option( 'david_footer_about_title' ) ); ?>" class="regular-text"></td></tr>
                        <tr><th><?php esc_html_e( 'Description', 'david-portfolio' ); ?></th><td><textarea name="david_footer_about_desc" class="large-text" rows="3"><?php echo esc_textarea( get_option( 'david_footer_about_desc' ) ); ?></textarea></td></tr>
                        <tr><th><?php esc_html_e( 'Facebook URL', 'david-portfolio' ); ?></th><td><input type="url" name="david_footer_fb" value="<?php echo esc_attr( get_option( 'david_footer_fb' ) ); ?>" class="regular-text"></td></tr>
                        <tr><th><?php esc_html_e( 'Twitter (X) URL', 'david-portfolio' ); ?></th><td><input type="url" name="david_footer_tw" value="<?php echo esc_attr( get_option( 'david_footer_tw' ) ); ?>" class="regular-text"></td></tr>
                        <tr><th><?php esc_html_e( 'LinkedIn URL', 'david-portfolio' ); ?></th><td><input type="url" name="david_footer_ln" value="<?php echo esc_attr( get_option( 'david_footer_ln' ) ); ?>" class="regular-text"></td></tr>
                        <tr><th><?php esc_html_e( 'Instagram URL', 'david-portfolio' ); ?></th><td><input type="url" name="david_footer_ins" value="<?php echo esc_attr( get_option( 'david_footer_ins' ) ); ?>" class="regular-text"></td></tr>
                    </table>
                </div>

                <div class="david-settings-card">
                    <h2><?php esc_html_e( 'Copyright & Column Titles', 'david-portfolio' ); ?></h2>
                    <table class="form-table">
                        <tr><th><?php esc_html_e( 'Col 2 Title', 'david-portfolio' ); ?></th><td><input type="text" name="david_footer_2_title" value="<?php echo esc_attr( get_option( 'david_footer_2_title' ) ); ?>" class="regular-text"></td></tr>
                        <tr><th><?php esc_html_e( 'Col 3 Title', 'david-portfolio' ); ?></th><td><input type="text" name="david_footer_3_title" value="<?php echo esc_attr( get_option( 'david_footer_3_title' ) ); ?>" class="regular-text"></td></tr>
                        <tr><th><?php esc_html_e( 'Col 4 Title', 'david-portfolio' ); ?></th><td><input type="text" name="david_footer_4_title" value="<?php echo esc_attr( get_option( 'david_footer_4_title' ) ); ?>" class="regular-text"></td></tr>
                        <tr><th><?php esc_html_e( 'Copyright HTML', 'david-portfolio' ); ?></th><td><input type="text" name="david_footer_copyright" value="<?php echo esc_attr( get_option( 'david_footer_copyright' ) ); ?>" class="large-text"></td></tr>
                    </table>
                </div>
                <?php
            } elseif ( $active_tab == 'typography' ) {
                settings_fields( 'david_portfolio_typography' );
                ?>
                <div class="david-settings-card">
                    <h2><?php esc_html_e( 'Global Fonts', 'david-portfolio' ); ?></h2>
                    <table class="form-table">
                        <tr><th><?php esc_html_e( 'Body Font Family', 'david-portfolio' ); ?></th><td><input type="text" name="david_body_font" value="<?php echo esc_attr( get_option( 'david_body_font', 'Inter, sans-serif' ) ); ?>" class="regular-text"></td></tr>
                        <tr><th><?php esc_html_e( 'Heading Font Family', 'david-portfolio' ); ?></th><td><input type="text" name="david_heading_font" value="<?php echo esc_attr( get_option( 'david_heading_font', 'Montserrat, sans-serif' ) ); ?>" class="regular-text"></td></tr>
                    </table>
                </div>
                <?php
            }
            submit_button();
            ?>
        </form>
    </div>

    <script>
    jQuery(document).ready(function($){
        // Init Color Picker
        $('.david-color-picker').wpColorPicker();

        // Media Upload
        $('.david-upload-btn').click(function(e){
            e.preventDefault();
            var target = $(this).data('target');
            var mediaUploader = wp.media({
                title: 'Select Image',
                button: { text: 'Apply to Theme' },
                multiple: false
            }).on('select', function(){
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $(target).val(attachment.url);
            }).open();
        });
    });
    </script>
    <?php
}

/**
 * 4. Output Dynamic CSS to Frontend
 */
function david_portfolio_dynamic_css() {
    $header_bg = get_option('david_header_bg_color', '#ffffff');
    $footer_bg = get_option('david_footer_bg_color', '#111111');
    $body_font = get_option('david_body_font', 'Inter, sans-serif');
    $head_font = get_option('david_heading_font', 'Montserrat, sans-serif');

    echo "<style type='text/css'>
        :root {
            --dpt-header-bg: {$header_bg};
            --dpt-footer-bg: {$footer_bg};
            --dpt-body-font: {$body_font};
            --dpt-heading-font: {$head_font};
        }
        body { font-family: var(--dpt-body-font); }
        h1, h2, h3, h4, h5, h6 { font-family: var(--dpt-heading-font); }
        .dpt-nav-container, .dpt-nav-wrapper { background-color: var(--dpt-header-bg); }
        .dpt-footer-premium { background-color: var(--dpt-footer-bg); }
    </style>";
}
add_action( 'wp_head', 'david_portfolio_dynamic_css' );