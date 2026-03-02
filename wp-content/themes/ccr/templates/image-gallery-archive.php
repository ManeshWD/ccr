<?php
/**
 * Template Name: Image Gallery Archive
 */

get_header(); ?>

<main id="primary" class="site-main image-gallery-archive-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Photo Gallery</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Archive Title Section -->
    <section class="archive-header section-padding no-bottom-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h1 class="about-title">Photo Gallery</h1>
                <p class="about-subtitle">Explore photos from our past events, seminars, and campus activities.</p>
            </div>
        </div>
    </section>

    <!-- Photo Gallery Grid -->
    <section class="news-archive-section section-padding">
        <div class="container">
            <div class="news-grid grid-3">
                <!-- Gallery Card 1 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Student Seminar Highlights" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 16, 2024</p>
                        <h3 class="news-title">Student Seminar Highlights</h3>
                        <p class="news-description">Capturing moments from our recent student seminar on constitutional rights and advocacy.</p>
                        <a href="#" class="read-more">View Gallery <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- Gallery Card 2 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="Corporate Insolvency Workshop" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">May 5, 2024</p>
                        <h3 class="news-title">Corporate Insolvency Workshop</h3>
                        <p class="news-description">A visual journey through our hands-on workshop for legal professionals and students.</p>
                        <a href="<?php echo esc_url( home_url( '/photo-gallery-single/' ) ); ?>" class="read-more">View Gallery <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- Gallery Card 3 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="Conference on Corporate Governance" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">March 21, 2024</p>
                        <h3 class="news-title">Conference on Corporate Governance</h3>
                        <p class="news-description">Photos from our international conference featuring speakers from around the globe.</p>
                        <a href="#" class="read-more">View Gallery <span class="arrow">→</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
