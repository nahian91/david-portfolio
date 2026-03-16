<?php
/**
 * The template for displaying all single posts
 * Package: DavidPortfolio (DPT)
 */

get_header(); ?>

<main id="primary" class="site-main dpt-mt-50">
    <div class="dpt-container">
        
        <?php dpt_simple_breadcrumb(); ?>

        <div class="dpt-grid-row">
            <div class="dpt-grid-desktop-8 dpt-grid-tablet-12 dpt-grid-mobile-12">
                
                <?php while ( have_posts() ) : the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class('dpt-bg-alt'); ?> style="padding: 40px; border-radius: var(--dpt-radius);">
                        
                        <header class="entry-header">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="post-thumbnail dpt-mb-20">
                                    <?php the_post_thumbnail('full', ['class' => 'img-fluid']); ?>
                                </div>
                            <?php endif; ?>

                            <div class="entry-meta dpt-text-muted" style="font-size: 0.9rem; gap: 15px; display: flex;">
                                <span><i class="far fa-calendar-alt"></i> <?php echo get_the_date(); ?></span>
                                <span><i class="far fa-user"></i> <?php the_author(); ?></span>
                            </div>

                            <h1 class="entry-title dpt-mt-50 dpt-mb-20" style="font-size: clamp(2rem, 5vw, 3rem); letter-spacing: -1px;">
                                <?php the_title(); ?>
                            </h1>
                        </header>

                        <div class="entry-content dpt-text-main">
                            <?php the_content(); ?>
                        </div>

                        <footer class="entry-footer dpt-mt-50" style="border-top: 1px solid var(--dpt-gray); padding-top: 20px;">
                            <?php if ( has_tag() ) : ?>
                                <div class="dpt-tags">
                                    <span class="dpt-text-muted">Tags: </span>
                                    <?php the_tags('', ' ', ''); ?>
                                </div>
                            <?php endif; ?>
                        </footer>

                    </article>

                    <div class="dpt-grid-row dpt-mt-50">
                        <div class="dpt-grid-desktop-6">
                            <?php previous_post_link('%link', '<div class="dpt-btn dpt-btn-outline"><i class="fas fa-arrow-left"></i> Previous</div>'); ?>
                        </div>
                        <div class="dpt-grid-desktop-6 dpt-text-right" style="text-align: right;">
                            <?php next_post_link('%link', '<div class="dpt-btn dpt-btn-primary">Next <i class="fas fa-arrow-right"></i></div>'); ?>
                        </div>
                    </div>

                <?php endwhile; ?>
            </div>

            <div class="dpt-grid-desktop-4 dpt-grid-tablet-12 dpt-grid-mobile-12">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>