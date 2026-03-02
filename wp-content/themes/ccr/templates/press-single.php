<?php
/**
 * Template Name: Press Single
 */

get_header(); ?>

<main id="primary" class="site-main press-single-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <a href="<?php echo esc_url( home_url( '/press-releases/' ) ); ?>">Press Releases</a>
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Launch of New Research Initiative</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Article Section -->
    <div class="news-single-content section-padding">
        <div class="container">
            <div class="news-single-grid">
                
                <!-- Main Article Column -->
                <div class="article-main-col">
                    <header class="article-header reveal reveal--up">
                        <h1 class="article-title">Launch of New Research Initiative on Corporate Law & Insolvency</h1>
                        <p class="article-date">April 12, 2024</p>
                    </header>

                    <div class="article-featured-image reveal reveal--up" data-reveal-delay="100">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Research Initiative" class="featured-img">
                    </div>

                    <div class="article-body reveal reveal--up" data-reveal-delay="200">
                        <p>CARCIL is proud to announce the launch of a significant new research initiative focused on the evolving landscape of corporate law and insolvency. This initiative aims to provide deep insights and practical recommendations for legal practitioners, policymakers, and academics.</p>
                        
                        <h2 class="article-subheading">Aims of the Initiative</h2>
                        
                        <ul class="article-list">
                            <li>Conducting rigorous academic research on emerging trends in corporate governance and restructuring.</li>
                            <li>Publishing policy briefs and white papers to inform legislative developments in India and beyond.</li>
                            <li>Organizing roundtables and conferences to foster dialogue between industry experts andlegal scholars.</li>
                        </ul>

                        <p>This initiative represents our commitment to being at the forefront of legal research in India. We believe that by combining academic excellence with practical relevance, we can make a meaningful contribution to the development of a robust and efficient corporate legal framework.</p>
                        
                        <p>Our team of researchers will be working closely with international partners to ensure that our findings are grounded in global best practices while addressing the unique challenges of the Indian market.</p>
                    </div>
                </div>

                <!-- Sidebar Column -->
                <aside class="article-sidebar">
                    <div class="latest-news-card card-reveal reveal reveal--right">
                        <h3 class="sidebar-title">Other Press Releases</h3>
                        <ul class="sidebar-news-list">
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">March 29, 2024</span>
                                <a href="#" class="sidebar-news-link">CARCIL Joins National Insolvency Law Conference</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">March 10, 2024</span>
                                <a href="#" class="sidebar-news-link">World Bank Collaboration on Insolvency Policy Report</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">February 20, 2024</span>
                                <a href="#" class="sidebar-news-link">MOU Signed with International Legal Research Centre</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">January 15, 2024</span>
                                <a href="#" class="sidebar-news-link">Annual Review of Corporate Law Trends Published</a>
                            </li>
                        </ul>
                    </div>
                </aside>

            </div>
        </div>
    </div>

</main>

<?php get_footer(); ?>
