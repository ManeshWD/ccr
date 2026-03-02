<?php
/**
 * Template Name: MOU Archive
 */

get_header(); ?>

<main id="primary" class="site-main mou-archive-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Memorandums of Understanding</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Archive Title Section -->
    <section class="archive-header section-padding no-bottom-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h1 class="about-title">Memorandums of Understanding</h1>
                <p class="about-subtitle">Exploring our strategic partnerships and collaborative efforts with global institutions.</p>
            </div>
        </div>
    </section>

    <!-- MOU Archive Grid -->
    <section class="mou-archive-section section-padding">
        <div class="container">
            <div class="news-grid grid-3">
                <!-- MOU Card 1 -->
                <div class="news-card reveal reveal--up">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="Partnership with UNICEF" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">Established: 2024</p>
                        <h3 class="news-title">Strategic Partnership with UNICEF</h3>
                        <p class="news-description">A joint commitment to advancing children's rights, legal research, and policy initiatives to promote child welfare.</p>
                        <a href="<?php echo esc_url( home_url( '/mou-single/' ) ); ?>" class="read-more">View Details <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- MOU Card 2 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="100">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Collaboration with NLU Delhi" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">Established: 2023</p>
                        <h3 class="news-title">Academic Collaboration with NLU Delhi</h3>
                        <p class="news-description">Fostering research excellence and academic exchange in the fields of corporate law and insolvency governance.</p>
                        <a href="<?php echo esc_url( home_url( '/mou-single/' ) ); ?>" class="read-more">View Details <span class="arrow">→</span></a>
                    </div>
                </div>

                <!-- MOU Card 3 -->
                <div class="news-card reveal reveal--up" data-reveal-delay="200">
                    <div class="news-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="Insolvency Professionals Association" class="news-image">
                    </div>
                    <div class="news-content">
                        <p class="news-date">Established: 2023</p>
                        <h3 class="news-title">Resource Sharing with IPA</h3>
                        <p class="news-description">Building a robust framework for sharing legal resources and training for insolvency professionals across India.</p>
                        <a href="<?php echo esc_url( home_url( '/mou-single/' ) ); ?>" class="read-more">View Details <span class="arrow">→</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
