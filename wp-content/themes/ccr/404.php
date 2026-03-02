<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package CCR
 */

get_header();
?>

<main id="primary" class="site-main error-404-page">
    <section class="error-404 not-found">
        <div class="container text-center">
            
            <header class="page-header">
                <h1 class="page-title error-number">404</h1>
                <div class="title-divider mb-4">
                    <span class="title-line"></span>
                    <span class="title-dot"></span>
                    <span class="title-line"></span>
                </div>
                <h2 class="error-subtitle"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'ccr' ); ?></h2>
            </header><!-- .page-header -->

            <div class="page-content">
                <p class="error-text"><?php esc_html_e( 'It looks like nothing was found at this location. Perhaps the page has moved or the link you clicked is broken.', 'ccr' ); ?></p>
                <p class="error-text mb-5"><?php esc_html_e( 'You can return to the homepage or try searching for what you need.', 'ccr' ); ?></p>

                <div class="error-actions mb-5">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-cta btn-404-home">
                        &larr; <?php esc_html_e( 'Back to Homepage', 'ccr' ); ?>
                    </a>
                    
                    <button class="btn-cta btn-404-search" id="error-search-trigger" onclick="document.getElementById('search-overlay').classList.add('active'); document.body.style.overflow='hidden'; setTimeout(function(){var i = document.getElementById('search-input'); if(i) i.focus();}, 100);">
                        <?php esc_html_e( 'Search Website', 'ccr' ); ?>
                    </button>
                </div>

            </div><!-- .page-content -->

        </div><!-- .container -->
    </section><!-- .error-404 -->
</main><!-- #main -->

<?php
get_footer();
