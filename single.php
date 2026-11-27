<?php
/**
 * The template for displaying all single posts
 *
 * @package AdivasClinic
 */

get_header();
?>

<main id="primary" class="site-main single-post-main">
    <div class="adivas-container">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?>>
                <header class="entry-header">
                    <div class="entry-meta">
                        <span class="posted-on"><?php echo esc_html( get_the_date() ); ?></span>
                    </div>
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-featured-image">
                        <?php the_post_thumbnail( 'large' ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
            <?php
        endwhile;
        ?>
    </div>
</main>

<?php
get_footer();
