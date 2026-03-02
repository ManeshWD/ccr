<?php
/**
 * Template Name: Video Gallery Single
 */

get_header(); ?>

<main id="primary" class="site-main news-single-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <a href="<?php echo esc_url( home_url( '/video-gallery/' ) ); ?>">Video Gallery</a>
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Research Seminar on Insolvency Law</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Video Detail Section -->
    <section class="video-single-section section-padding">
        <div class="container">
            <div class="video-detail-wrapper reveal reveal--up">
                
                <!-- Main video player (Placeholder) -->
                <div class="main-video-player">
                    <div class="featured-image-wrapper" style="aspect-ratio: 16/9; position: relative; background-color: #000;">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Research Seminar on Insolvency Law" class="news-image" style="opacity: 0.6;">
                        <div class="video-play-overlay" style="transform: scale(1.5);">
                            <svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" style="width: 80px; height: 80px;">
                                <circle cx="30" cy="30" r="30" fill="#E33E33"/>
                                <path d="M42 30L24 40.3923V19.6077L42 30Z" fill="white"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Video Info -->
                <div class="video-info-content" style="margin-top: 40px; text-align: center;">
                    <p class="news-date">April 12, 2024</p>
                    <h1 class="news-title" style="font-size: 2.5rem; margin: 15px 0;">Research Seminar on Insolvency Law</h1>
                    <div class="about-card__divider" style="margin: 0 auto 30px;"></div>
                    <div class="video-full-description" style="max-width: 800px; margin: 0 auto; color: #555; line-height: 1.8; font-size: 1.15rem;">
                        <p>This research seminar brings together esteemed legal professionals and academic experts to discuss the rapidly evolving landscape of insolvency jurisprudence in India. The session covers key amendments, landmark judgments, and the practical challenges faced by insolvency professionals.</p>
                        <p style="margin-top: 20px;">Join us as we explore the intricate relationship between corporate governance and debt recovery, providing valuable insights for students and practitioners alike.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
