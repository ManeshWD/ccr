<?php
/**
 * Template Name: Video Gallery Archive
 */

get_header(); ?>

<main id="primary" class="site-main video-gallery-archive-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Video Gallery</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Archive Title Section -->
    <section class="archive-header section-padding no-bottom-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h1 class="about-title">Video Gallery</h1>
                <p class="about-subtitle">Watch recordings of our seminars, expert panels, and academic discussions.</p>
            </div>
        </div>
    </section>

    <!-- Video Gallery Grid -->
    <section class="news-archive-section section-padding">
        <div class="container">
            <div class="news-grid grid-3">
                <!-- Video Card 1 -->
                <a href="<?php echo esc_url( home_url( '/video-gallery-single/' ) ); ?>" class="news-card video-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Research Seminar on Insolvency Law" class="news-image">
                        <div class="video-play-overlay">
                            <svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="30" cy="30" r="30" fill="#E33E33"/>
                                <path d="M42 30L24 40.3923V19.6077L42 30Z" fill="white"/>
                            </svg>
                        </div>
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 12, 2024</p>
                        <h3 class="news-title">Research Seminar on Insolvency Law</h3>
                        <p class="news-description">A complete recording of our expert seminar on the latest trends in insolvency jurisprudence.</p>
                    </div>
                </a>

                <!-- Video Card 2 -->
                <div class="news-card video-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="Guidelines for Corporate Restructuring" class="news-image">
                        <div class="video-play-overlay">
                            <svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="30" cy="30" r="30" fill="#E33E33"/>
                                <path d="M42 30L24 40.3923V19.6077L42 30Z" fill="white"/>
                            </svg>
                        </div>
                    </div>
                    <div class="news-content">
                        <p class="news-date">March 22, 2024</p>
                        <h3 class="news-title">Guidelines for Corporate Restructuring</h3>
                        <p class="news-description">Exploring the practical applications of recent guidelines for distressed businesses.</p>
                    </div>
                </div>

                <!-- Video Card 3 -->
                <div class="news-card video-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="Corporate Governance Conference" class="news-image">
                        <div class="video-play-overlay">
                            <svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="30" cy="30" r="30" fill="#E33E33"/>
                                <path d="M42 30L24 40.3923V19.6077L42 30Z" fill="white"/>
                            </svg>
                        </div>
                    </div>
                    <div class="news-content">
                        <p class="news-date">March 10, 2024</p>
                        <h3 class="news-title">Corporate Governance Conference</h3>
                        <p class="news-description">Keynote speeches and panel discussions from our annual governance summit.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
