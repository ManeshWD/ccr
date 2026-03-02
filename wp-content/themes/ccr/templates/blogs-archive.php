<?php
/**
 * Template Name: Blogs Archive
 */

get_header(); ?>

<main id="primary" class="site-main blogs-archive-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Blogs</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Archive Title Section -->
    <section class="archive-header section-padding no-bottom-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h1 class="about-title">Our Blogs</h1>
                <p class="about-subtitle">Explore insights, analysis, and thought leadership from our legal experts.</p>
            </div>
        </div>
    </section>

    <!-- Blogs Archive Grid -->
    <section class="news-archive-section section-padding">
        <div class="container">
            <div class="news-grid grid-3">
                <!-- Blog Card 1 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="Understanding the Insolvency and Bankruptcy Code" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">May 3, 2024</p>
                        <h3 class="news-title">Understanding the Insolvency and Bankruptcy Code</h3>
                        <p class="news-description">An in-depth analysis of the Insolvency and Bankruptcy Code, its impact, and implications for businesses in India.</p>
                        <a href="<?php echo esc_url( home_url( '/blog-single/' ) ); ?>" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- Blog Card 2 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Key Differences Between Corporate and Project Finance" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 25, 2024</p>
                        <h3 class="news-title">Key Differences Between Corporate and Project Finance</h3>
                        <p class="news-description">Exploring the critical distinctions between corporate finance and project finance and their respective roles in the economy.</p>
                        <a href="<?php echo esc_url( home_url( '/blog-single/' ) ); ?>" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- Blog Card 3 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="Recent Amendments in Corporate Insolvency Law" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 12, 2024</p>
                        <h3 class="news-title">Recent Amendments in Corporate Insolvency Law</h3>
                        <p class="news-description">Summary and analysis of the latest amendments to the corporate insolvency legal framework.</p>
                        <a href="<?php echo esc_url( home_url( '/blog-single/' ) ); ?>" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
