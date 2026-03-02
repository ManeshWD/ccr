<?php
/**
 * The template for displaying search results pages
 *
 * @package CCR
 */

get_header();
?>

<main id="primary" class="site-main search-results-page">
    <div class="search-results-header">
        <div class="container text-center">
            <h1 class="page-title">
                <?php
                /* translators: %s: search query. */
                printf( esc_html__( 'Search Results for: %s', 'ccr' ), '<span>' . get_search_query() . '</span>' );
                ?>
            </h1>
            <div class="title-divider">
                <span class="title-line"></span>
                <span class="title-dot"></span>
                <span class="title-line"></span>
            </div>
        </div>
    </div>

    <div class="container container--narrow">
        <div class="search-results-grid">
            <?php 
            $search_query = trim( get_search_query() );
            if ( empty( $search_query ) ) : 
            ?>
                <div class="no-results-found reveal reveal--up">
                    <div class="no-results__icon" style="color: var(--accent-gold);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>
                    </div>
                    <h2 class="no-results__title">Please enter a keyword</h2>
                    <p class="no-results__text">You submitted an empty search. Please enter a word that you want to find in the website.</p>
                </div>

            <?php elseif ( have_posts() ) : ?>

                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'search-result-item' ); ?>>
                        <div class="search-result-item__content">
                            <header class="entry-header">
                                <h2 class="entry-title">
                                    <a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
                                </h2>
                            </header><!-- .entry-header -->

                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div><!-- .entry-summary -->

                            <footer class="entry-footer">
                                <a href="<?php the_permalink(); ?>" class="btn-read-more">Read More &rsaquo;</a>
                                <span class="search-result-type"><?php echo get_post_type(); ?></span>
                            </footer><!-- .entry-footer -->
                        </div>
                    </article><!-- #post-<?php the_ID(); ?> -->
                <?php endwhile; ?>

                <?php
                the_posts_navigation( array(
                    'prev_text' => esc_html__( 'Previous Page', 'ccr' ),
                    'next_text' => esc_html__( 'Next Page', 'ccr' ),
                ) );
                ?>

            <?php else : ?>

                <div class="no-results-found reveal reveal--up">
                    <div class="no-results__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>
                    </div>
                    <h2 class="no-results__title">No match found</h2>
                    <p class="no-results__text">Sorry, but nothing matched your search terms. Please try again with some different keywords.</p>
                </div>

            <?php endif; ?>
        </div>
    </div>
</main>

<?php
get_footer();
