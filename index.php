<?php
/**
 * The main template file
 *
 * @package AdivasClinic
 */

get_header();
?>

<main id="primary" class="site-main default-archive-main">
    <div class="adivas-container">
        <header class="page-hero-header">
            <h1 class="page-title"><?php esc_html_e( 'Latest News & Clinical Insights', 'adivasclinic' ); ?></h1>
            <p class="page-lead-text"><?php esc_html_e( 'Expert articles, treatment guides, and aesthetic updates from Adiva\'s Clinic.', 'adivasclinic' ); ?></p>
        </header>

        <div class="blog-posts-grid">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card' ); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>" class="blog-thumb-link">
                                <?php the_post_thumbnail( 'adivas-treatment-card' ); ?>
                            </a>
                        <?php endif; ?>
                        <div class="blog-card-body">
                            <span class="blog-date"><?php echo esc_html( get_the_date() ); ?></span>
                            <h2 class="blog-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <p class="blog-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
                            <a href="<?php the_permalink(); ?>" class="blog-read-more"><?php esc_html_e( 'Read Article', 'adivasclinic' ); ?> &rarr;</a>
                        </div>
                    </article>
                    <?php
                endwhile;

                the_posts_pagination( array(
                    'prev_text' => '&larr; ' . esc_html__( 'Previous', 'adivasclinic' ),
                    'next_text' => esc_html__( 'Next', 'adivasclinic' ) . ' &rarr;',
                ) );
            else :
                ?>
                <p class="no-posts-found"><?php esc_html_e( 'No articles found.', 'adivasclinic' ); ?></p>
                <?php
            endif;
            ?>
        </div>
    </div>
</main>

<?php
get_footer();
