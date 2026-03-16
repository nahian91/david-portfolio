<?php
/**
 * The template for displaying all pages
 * Package: DavidPortfolio (DPT)
 */

get_header(); ?>

<main id="primary" class="site-main dpt-page-wrapper dpt-mt-50">
    <div class="dpt-container">
        
        <?php while ( have_posts() ) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                
                <?php 
                /**
                 * Hide Title & Breadcrumb if Elementor is active on this page
                 * This prevents double titles on landing pages.
                 */
                if ( ! \Elementor\Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor() ) : ?>
                    
                    <header class="dpt-page-header dpt-mb-20">
                        <?php dpt_simple_breadcrumb(); ?>
                        <h1 class="dpt-page-title dpt-mt-50" style="font-size: 3rem; letter-spacing: -2px;">
                            <?php the_title(); ?>
                        </h1>
                    </header>

                <?php endif; ?>

                <div class="dpt-page-content">
                    <?php
                    the_content();

                    wp_link_pages( array(
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'david-portfolio-theme' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>

                <?php
                // If comments are open or we have at least one comment, load up the comment template.
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
                ?>

            </article>

        <?php endwhile; ?>

    </div>
</main>

<?php get_footer(); ?>