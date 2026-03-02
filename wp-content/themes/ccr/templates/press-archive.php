<?php
/**
 * Template Name: Press Archive
 */

get_header(); ?>

<main id="primary" class="site-main press-archive-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Press Releases</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Archive Title Section -->
    <section class="archive-header section-padding no-bottom-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h1 class="about-title">Press Releases</h1>
                <p class="about-subtitle">Read our official statements and updates through our press releases.</p>
            </div>
        </div>
    </section>

    <!-- Press Archive Grid -->
    <section class="press-archive-section section-padding">
        <div class="container">
            <div class="news-grid grid-3">
                <!-- Press Card 1 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Launch of New Research Initiative" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 12, 2024</p>
                        <h3 class="news-title">Launch of New Research Initiative on Corporate Law & Insolvency</h3>
                        <p class="news-description">A seminar was held to discuss recent developments and challenges in insolvency law, featuring esteemed legal experts.</p>
                        <a href="<?php echo esc_url( home_url( '/press-single/' ) ); ?>" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- Press Card 2 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/syamala-madam.png' ) ); ?>" alt="CARCIL Joins National Insolvency Law Conference" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">March 29, 2024</p>
                        <h3 class="news-title">CARCIL Joins National Insolvency Law Conference</h3>
                        <p class="news-description">Press release on the participation of our centre in the National Insolvency Law Conference to share insights and expertise.</p>
                        <a href="<?php echo esc_url( home_url( '/press-single/' ) ); ?>" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- Press Card 3 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="World Bank Collaboration" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">March 10, 2024</p>
                        <h3 class="news-title">World Bank Collaboration on Insolvency Policy Report</h3>
                        <p class="news-description">Details on the collaboration between CARCIL and the World Bank to produce a highly anticipated report on insolvency reforms.</p>
                        <a href="<?php echo esc_url( home_url( '/press-single/' ) ); ?>" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
