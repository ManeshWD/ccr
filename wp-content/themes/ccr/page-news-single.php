<?php
/**
 * Template Name: News Single
 */

get_header(); ?>

<main id="primary" class="site-main news-single-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">All News</a>
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Announcing New Corporate Insolvency Reforms</span>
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
                        <h1 class="article-title">Announcing New Corporate Insolvency Reforms</h1>
                        <p class="article-date">May 7, 2024</p>
                    </header>

                    <div class="article-featured-image reveal reveal--up" data-reveal-delay="100">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="Corporate Insolvency Reforms" class="featured-img">
                    </div>

                    <div class="article-body reveal reveal--up" data-reveal-delay="200">
                        <p>The government has introduced significant reforms to the corporate insolvency process. These changes are designed to streamline the process, promote business recovery, and resolve insolvency cases more efficiently.</p>
                        
                        <h2 class="article-subheading">Key Changes in the Legislation</h2>
                        
                        <ul class="article-list">
                            <li>Establishing a pre-packaged insolvency resolution framework, enabling distressed companies to negotiate and finalize a restructuring plan with creditors before initiating formal insolvency proceedings.</li>
                            <li>Strengthening the role and regulations governing insolvency professionals to ensure they are qualified and act in the best interests of all stakeholders.</li>
                            <li>Introducing measures aimed at protecting the interests of creditors while simultaneously providing viable businesses an opportunity for revival.</li>
                        </ul>

                        <p>These reforms represent a significant step forward in Indian corporate law, aiming to bring the insolvency regime in line with international best practices. The focus is not just on liquidating assets, but on genuinely attempting to rescue businesses that are struggling but viable.</p>
                        
                        <p>Experts believe that the inclusion of pre-packaged insolvency options will significantly reduce the time and cost associated with the formal resolution process, which has traditionally been quite lengthy in India. This should improve the recovery rate for creditors and provide a more predictable environment for investors.</p>
                    </div>
                </div>

                <!-- Sidebar Column -->
                <aside class="article-sidebar">
                    <div class="latest-news-card card-reveal reveal reveal--right">
                        <h3 class="sidebar-title">Latest News</h3>
                        <ul class="sidebar-news-list">
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">May 3, 2024</span>
                                <a href="#" class="sidebar-news-link">CARCIL Publishes Study on Project Financing</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">April 25, 2024</span>
                                <a href="#" class="sidebar-news-link">International Corporate Law Conference Recap</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">April 10, 2024</span>
                                <a href="#" class="sidebar-news-link">World Bank Collaboration on Insolvency Report</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">March 30, 2024</span>
                                <a href="#" class="sidebar-news-link">Expert Roundtable on Insolvency Law Reforms</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">March 15, 2024</span>
                                <a href="#" class="sidebar-news-link">New Research Initiative on Corporate Law & Insolvency</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">March 6, 2024</span>
                                <a href="#" class="sidebar-news-link">Legal Implications of New Insolvency Guidelines</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">March 8, 2024</span>
                                <a href="#" class="sidebar-news-link">February 8, 2024</a>
                            </li>
                        </ul>
                    </div>
                </aside>

            </div>
        </div>
    </div>

</main>

<?php get_footer(); ?>
