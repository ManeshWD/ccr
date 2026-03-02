<?php
/**
 * Template Name: News Archive
 */

get_header(); ?>

<main id="primary" class="site-main news-archive-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">All News</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Archive Title Section -->
    <section class="archive-header section-padding no-bottom-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h1 class="about-title">All News</h1>
                <p class="about-subtitle">Stay informed with our archive of the latest news and announcements.</p>
            </div>
        </div>
    </section>

    <!-- News Archive Grid -->
    <section class="news-archive-section section-padding">
        <div class="container">
            <div class="news-grid grid-3">
                <!-- News Card 1 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="Announcing New Corporate Insolvency Reforms" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">May 7, 2024</p>
                        <h3 class="news-title">Announcing New Corporate Insolvency Reforms</h3>
                        <p class="news-description">Government unveils significant reforms lase at improving corporate insolvency processes.</p>
                        <a href="#" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- News Card 2 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="CARCIL Publishes Study on Project Financing" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 25, 2024</p>
                        <h3 class="news-title">CARCIL Publishes Study on Project Financing</h3>
                        <p class="news-description">Our latest study analyzes trends and challenges in project financing in emerging markets.</p>
                        <a href="#" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- News Card 3 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Vice-Chancellor.png' ) ); ?>" alt="International Corporate Law Conference Recap" class="news-image news-image-vc">
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 10, 2024</p>
                        <h3 class="news-title">International Corporate Law Conference Recap</h3>
                        <p class="news-description">Highlights and key discussions from our recent corporate law conference.</p>
                        <a href="#" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- News Card 4 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="World Bank Collaboration on Insolvency Report" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">March 30, 2024</p>
                        <h3 class="news-title">World Bank Collaboration on Insolvency Report</h3>
                        <p class="news-description">CARCIL teams up with the World Bank for a new policy report on insolvency issues.</p>
                        <a href="#" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- News Card 5 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Expert Roundtable on Insolvency Law Reforms" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">March 15, 2024</p>
                        <h3 class="news-title">Expert Roundtable on Insolvency Law Reforms</h3>
                        <p class="news-description">Insights and recommendations from a roundtable of insolvency law experts.</p>
                        <a href="#" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- News Card 6 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/syamala-madam.png' ) ); ?>" alt="New Research Initiative on Corporate Law & Insolvency" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">March 8, 2024</p>
                        <h3 class="news-title">New Research Initiative on Corporate Law & Insolvency</h3>
                        <p class="news-description">Launch of a new research initiative focused on corporate law tawts and insolvency.</p>
                        <a href="#" class="read-more">Read More <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- News Card 7 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/rector.png' ) ); ?>" alt="Seminar on Recent Developments" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">February 10, 2024</p>
                        <h3 class="news-title">Seminar on Recent Developments</h3>
                        <p class="news-description">Latest insights from our faculty seminar on evolving corporate governance.</p>
                        <a href="<?php echo esc_url( home_url( '/news-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
                    </div>
                </div>

                <!-- News Card 8 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/chancellor.png' ) ); ?>" alt="Annual Law Review Publication" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">February 8, 2024</p>
                        <h3 class="news-title">Annual Law Review Publication</h3>
                        <p class="news-description">The latest edition of our Annual Law Review is now available online.</p>
                        <a href="<?php echo esc_url( home_url( '/news-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
                    </div>
                </div>

                <!-- News Card 9 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="Campus Workshop on Legal Research" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">January 25, 2024</p>
                        <h3 class="news-title">Campus Workshop on Legal Research</h3>
                        <p class="news-description">Students participated in a hands-on workshop on modern legal research tools.</p>
                        <a href="<?php echo esc_url( home_url( '/news-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
