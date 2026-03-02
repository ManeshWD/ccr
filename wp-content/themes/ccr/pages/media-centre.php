<?php
/**
 * Template Name: Media Centre
 */

get_header(); ?>

<main id="primary" class="site-main media-centre-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Media Centre</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- News Section -->
    <section class="news-section section-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h2 class="about-title">News</h2>
                <p class="about-subtitle">Stay updated with the latest news and activities <strong>of our centre.</strong></p>
            </div>

            <div class="news-grid grid-3">
                <!-- News Card 1 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="Seminar on Recent Developments" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 18, 2024</p>
                        <h3 class="news-title">Seminar on Recent Developments <em>in Insolvency Law</em></h3>
                        <p class="news-description">A seminar was held to discuss recent dvenlop seers and challenges in insolvency law, featuring estemed legal experts.</p>
                        <a href="<?php echo esc_url( home_url( '/news-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
                    </div>
                </div>

                <!-- News Card 2 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="ARCAIL Research Paper Published" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 2, 2024</p>
                        <h3 class="news-title">ARCAIL Research Paper Published in Top Journal</h3>
                        <p class="news-description">A research paper from our centre has been published in a top-tier legal journal, focusing on corporate and insolvency law.</p>
                        <a href="<?php echo esc_url( home_url( '/news-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
                    </div>
                </div>

                <!-- News Card 3 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Vice-Chancellor.png' ) ); ?>" alt="MOU Signed with National Law University" class="news-image news-image-vc">
                    </div>
                    <div class="news-content">
                        <p class="news-date">March 6, 2024</p>
                        <h3 class="news-title">MOU Signed with National Law University</h3>
                        <p class="news-description">CARCIL has signed an MOU with a leading National Law University to collaborate on research and academic initiatives.</p>
                        <a href="<?php echo esc_url( home_url( '/news-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
                    </div>
                </div>
            </div>

            <!-- View All News Button -->
            <div class="team-actions text-center reveal reveal--up">
                <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="btn-team-all btn-news-all">
                    View All News
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Press Releases Section -->
    <section class="press-releases-section section-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h2 class="about-title">Press Releases</h2>
                <p class="about-subtitle">Read our official statements and updates through our press releases.</p>
            </div>

            <div class="news-grid grid-3">
                <!-- Press Card 1 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Launch of New Research Initiative" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 12, 2024</p>
                        <h3 class="news-title">Launch of New Research Initiative on Corporate Law & Insolvency</h3>
                        <p class="news-description">A seminar was held to discuss recent dvenlopnpars and thallenges in insolvency law, featuring estemed legal experts.</p>
                        <a href="<?php echo esc_url( home_url( '/press-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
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
                        <a href="<?php echo esc_url( home_url( '/press-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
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
                        <p class="news-description">Details on the collaboration between CARCIL and the World Bank to produce a g only report on insolvency reforms.</p>
                        <a href="<?php echo esc_url( home_url( '/press-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
                    </div>
                </div>
            </div>

            <!-- View All Press Releases Button -->
            <div class="team-actions text-center reveal reveal--up">
                <a href="<?php echo esc_url( home_url( '/press-releases/' ) ); ?>" class="btn-team-all btn-news-all">
                    View All Press Releases
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Photo Gallery Section -->
    <section class="photo-gallery-section section-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h2 class="about-title">Photo Gallery</h2>
                <p class="about-subtitle">Explore photos from our past events and activities.</p>
            </div>

            <div class="news-grid grid-3">
                <!-- Gallery Card 1 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Student Seminar" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 16, 2024</p>
                        <h3 class="news-title">Student Seminar</h3>
                        <p class="news-description">A mouncing the launch of a mars against chentive hcusard on centemersacy tepter in corporate law and insolvency.</p>
                    </div>
                </div>

                <!-- Gallery Card 2 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="Insolvency Law Workshop" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">April 10, 2024</p>
                        <h3 class="news-title">Insolvency Law Workshop</h3>
                        <p class="news-description">Press release on the participation of our centre in the National insolvency Law Conference.</p>
                    </div>
                </div>

                <!-- Gallery Card 3 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="Conference on Corporate Law" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">March 21, 2024</p>
                        <h3 class="news-title">Conference on Corporate Law</h3>
                        <p class="news-description">Press release on the participation of our centre in the National Insolvency Law Conference.</p>
                    </div>
                </div>
            </div>

            <!-- View All Galleries Button -->
            <div class="team-actions text-center reveal reveal--up">
                <a href="<?php echo esc_url( home_url( '/photo-gallery/' ) ); ?>" class="btn-team-all btn-news-all">
                    View All Galleries
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Video Gallery Section -->
    <section class="video-gallery-section section-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h2 class="about-title">Video Gallery</h2>
                <p class="about-subtitle">Watch videos from our seminars, workshops and other events.</p>
            </div>

            <div class="news-grid grid-3">
                <!-- Video Card 1 -->
                <div class="news-card video-card reveal reveal--up">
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
                        <p class="news-description">A mouncing the launch of a mars epate in insilalnetwere on centemnoacy bleace in corporate law and insolvency</p>
                    </div>
                </div>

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
                        <p class="news-description">Press release on the participation of cor erence in the National Insolvency Law Conference to share insights and</p>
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
                        <p class="news-description">Details on the collaboration between CARCIL and the World Bank to produce a gohly report on insolvency reforms.</p>
                    </div>
                </div>
            </div>

            <!-- View All Videos Button -->
            <div class="team-actions text-center reveal reveal--up">
                <a href="<?php echo esc_url( home_url( '/video-gallery/' ) ); ?>" class="btn-team-all btn-news-all">
                    View All Videos
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Blogs Section -->
    <section class="blogs-section section-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h2 class="about-title">Blogs</h2>
                <p class="about-subtitle">Read insights and articles on the latest developments in law and finance from our experts.</p>
            </div>

            <div class="news-grid grid-3">
                <!-- Blog Card 1 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="Understanding the Insolvency and Bankruptcy Code" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">May 3, 2024</p>
                        <h3 class="news-title">Understanding the Insolvency and Bankruptcy Code</h3>
                        <p class="news-description">An in-depth analysis of the Insolvency and Bankruptcy Code, its impact, and implications for businesses.</p>
                        <a href="<?php echo esc_url( home_url( '/blog-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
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
                        <p class="news-description">Exploring the distinctions between corporate finance and project finance and their respective benefits and challenges.</p>
                        <a href="<?php echo esc_url( home_url( '/blog-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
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
                        <p class="news-description">Overview of the latest amendments in corporate insolvency law and their implications for businesses.</p>
                        <a href="<?php echo esc_url( home_url( '/blog-single/' ) ); ?>" class="read-more">Read More <span class="arrow">&rarr;</span></a>
                    </div>
                </div>
            </div>

            <!-- View All Blogs Button -->
            <div class="team-actions text-center reveal reveal--up">
                <a href="<?php echo esc_url( home_url( '/blogs/' ) ); ?>" class="btn-team-all btn-news-all">
                    View All Blogs
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
