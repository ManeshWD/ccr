<?php
/**
 * Template Name: Image Gallery Single
 */

get_header(); ?>

<main id="primary" class="site-main news-single-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <a href="<?php echo esc_url( home_url( '/photo-gallery/' ) ); ?>">Photo Gallery</a>
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Corporate Insolvency Workshop</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Gallery Header Section -->
    <section class="gallery-single-header section-padding no-bottom-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h1 class="about-title">Corporate Insolvency Workshop</h1>
                <p class="news-date" style="margin-top: 20px;">May 5, 2024</p>
            </div>
        </div>
    </section>

    <!-- Gallery Grid Section -->
    <section class="gallery-grid-section section-padding">
        <div class="container">
            <div class="news-grid grid-3">
                
                <!-- Gallery Image 1 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper" style="aspect-ratio: 4/3;">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="Workshop Session 1" class="news-image">
                    </div>
                </div>

                <!-- Gallery Image 2 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper" style="aspect-ratio: 4/3;">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Workshop Session 2" class="news-image">
                    </div>
                </div>

                <!-- Gallery Image 3 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper" style="aspect-ratio: 4/3;">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="Workshop Session 3" class="news-image">
                    </div>
                </div>

                <!-- Gallery Image 4 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper" style="aspect-ratio: 4/3;">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Vice-Chancellor.png' ) ); ?>" alt="Workshop Session 4" class="news-image">
                    </div>
                </div>

                <!-- Gallery Image 5 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper" style="aspect-ratio: 4/3;">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/syamala-madam.png' ) ); ?>" alt="Workshop Session 5" class="news-image">
                    </div>
                </div>

                <!-- Gallery Image 6 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper" style="aspect-ratio: 4/3;">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/rector.png' ) ); ?>" alt="Workshop Session 6" class="news-image">
                    </div>
                </div>

                <!-- Gallery Image 7 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper" style="aspect-ratio: 4/3;">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/chancellor.png' ) ); ?>" alt="Workshop Session 7" class="news-image">
                    </div>
                </div>

                <!-- Gallery Image 8 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper" style="aspect-ratio: 4/3;">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Workshop Session 8" class="news-image">
                    </div>
                </div>

                <!-- Gallery Image 9 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper" style="aspect-ratio: 4/3;">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="Workshop Session 9" class="news-image">
                    </div>
                </div>

            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
