<?php
/**
 * Template Name: MOU Single
 */

get_header(); ?>

<main id="primary" class="site-main mou-single-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <a href="<?php echo esc_url( home_url( '/mou-archive/' ) ); ?>">Memorandums of Understanding</a>
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">MoU with UNICEF</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- MOU Header Section -->
    <section class="archive-header section-padding no-bottom-padding">
        <div class="container text-center">
            <h1 class="about-title">MoU with UNICEF</h1>
            <p class="member-designation-top">Signed: February 10, 2024</p>
        </div>
    </section>

    <!-- MOU Detail Section -->
    <section class="mou-detail-section section-padding">
        <div class="container">
            
            <!-- Featured MOU Image -->
            <div class="mou-featured-image-wrapper reveal reveal--up">
                <img src="<?php echo esc_url( content_url( '/uploads/2026/02/UNICEF.webp' ) ); ?>" alt="MoU Signing with UNICEF" class="mou-featured-image">
            </div>

            <!-- MOU Content Grid -->
            <div class="mou-single-content-wrapper reveal reveal--up">
                <div class="mou-single-grid">
                    
                    <!-- Overview Column -->
                    <div class="mou-overview-col">
                        <h2 class="mou-section-title">Overview</h2>
                        <div class="mou-text-content">
                            <p>Our institution signed a Memorandum of Understanding (MoU) with UNICEF to foster collaboration in areas of child rights, legal advocacy, and research. This strategic partnership aims to leverage legal expertise to support and advance initiatives for children's welfare and protection.</p>
                        </div>
                    </div>

                    <!-- Objectives Column -->
                    <div class="mou-objectives-col">
                        <div class="objectives-card">
                            <h2 class="mou-section-title">Objectives</h2>
                            <ul class="mou-bullet-list">
                                <li>To contribute legal expertise in the formulation and analysis of policies impacting child rights.</li>
                                <li>To conduct joint research on issues related to child protection, education, and welfare.</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
