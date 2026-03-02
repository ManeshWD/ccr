<?php
/**
 * Template Name: Blog Single
 */

get_header(); ?>

<main id="primary" class="site-main blog-single-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <a href="<?php echo esc_url( home_url( '/blogs/' ) ); ?>">Blogs</a>
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Understanding the Insolvency Code</span>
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
                        <h1 class="article-title">Understanding the Insolvency and Bankruptcy Code: A Comprehensive Guide</h1>
                        <p class="article-date">May 3, 2024</p>
                    </header>

                    <div class="article-featured-image reveal reveal--up" data-reveal-delay="100">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="Insolvency and Bankruptcy Code" class="featured-img">
                    </div>

                    <div class="article-body reveal reveal--up" data-reveal-delay="200">
                        <p>The Insolvency and Bankruptcy Code (IBC), 2016, transformed the insolvency landscape in India. It replaced a fragmented and inefficient system with a single, consolidated framework designed to resolve insolvency in a time-bound manner.</p>
                        
                        <h2 class="article-subheading">Why the IBC Matters</h2>
                        
                        <p>Before the IBC, insolvency proceedings could take years, leading to significant value erosion. The IBC prioritizes business rescue and creditor recovery, providing a clear roadmap for both financial and operational creditors.</p>

                        <h2 class="article-subheading">The Resolution Process</h2>
                        
                        <ul class="article-list">
                            <li><strong>Initiation:</strong> A creditor or the corporate debtor itself can file an application before the National Company Law Tribunal (NCLT).</li>
                            <li><strong>Moratorium:</strong> Once admitted, a moratorium is declared, preventing any lawsuits or asset transfers.</li>
                            <li><strong>Committee of Creditors (CoC):</strong> A CoC is formed, primarily consisting of financial creditors, who decide the future of the company.</li>
                            <li><strong>Resolution Plan:</strong> Potential bidders submit resolution plans, which are evaluated and voted on by the CoC.</li>
                        </ul>

                        <p>The IBC has significantly improved the ease of doing business in India and has led to the successful resolution of several large-scale insolvency cases. However, challenges remain, particularly around the time taken for NCLT admissions and the overall recovery rates.</p>
                        
                        <p>In this blog series, we will delve deeper into specific aspects of the IBC and explore how it continues to evolve through judicial interpretations and legislative amendments.</p>
                    </div>
                </div>

                <!-- Sidebar Column -->
                <aside class="article-sidebar">
                    <div class="latest-news-card card-reveal reveal reveal--right">
                        <h3 class="sidebar-title">Recent Blog Posts</h3>
                        <ul class="sidebar-news-list">
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">April 25, 2024</span>
                                <a href="#" class="sidebar-news-link">Key Differences Between Corporate and Project Finance</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">April 12, 2024</span>
                                <a href="#" class="sidebar-news-link">Recent Amendments in Corporate Insolvency Law</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">March 28, 2024</span>
                                <a href="#" class="sidebar-news-link">The Role of ESG in Modern Corporate Governance</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">March 15, 2024</span>
                                <a href="#" class="sidebar-news-link">Emerging Jurisprudence on Group Insolvency</a>
                            </li>
                        </ul>
                    </div>
                </aside>

            </div>
        </div>
    </div>

</main>

<?php get_footer(); ?>
