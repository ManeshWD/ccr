<?php
/**
 * Template Name: Events Single
 */

get_header(); ?>

<main id="primary" class="site-main events-single-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <a href="<?php echo esc_url( home_url( '/events-archive/' ) ); ?>">Events & Seminars</a>
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">National Conference on Standard Essential Patents</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Event Detail Section -->
    <div class="event-single-content section-padding">
        <div class="container">
            <div class="news-single-grid">
                
                <!-- Main Event Column -->
                <div class="article-main-col">
                    <header class="article-header reveal reveal--up">
                        <h1 class="article-title">National Conference on Standard Essential Patents</h1>
                        <div class="event-meta-info">
                            <span class="event-meta-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                November 6, 2025
                            </span>
                            <span class="event-meta-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                10:00 AM - 04:00 PM
                            </span>
                            <span class="event-meta-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                Conference Hall A, main Campus
                            </span>
                        </div>
                    </header>

                    <div class="article-featured-image reveal reveal--up" data-reveal-delay="100">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" alt="Event Featured Image" class="featured-img">
                    </div>

                    <div class="article-body reveal reveal--up" data-reveal-delay="200">
                        <p>India’s Legal and Regulatory Evolution for FRAND and SEP Enforcement. This conference explores the complex intersection of intellectual property rights and antitrust law. With the rapid growth of the telecommunications and technology sectors in India, the role of Standard Essential Patents (SEPs) has become increasingly critical.</p>
                        
                        <h2 class="article-subheading">Conference Highlights</h2>
                        <ul class="article-list">
                            <li>Overview of global SEP licensing practices and FRAND commitments.</li>
                            <li>Analysis of recent judicial pronouncements in India regarding SEP litigation.</li>
                            <li>Panel discussions featuring legal experts, industry leaders, and policy makers.</li>
                            <li>Networking opportunities with professionals in the IPR and technology domains.</li>
                        </ul>

                        <p>The conference aims to provide a platform for meaningful dialogue on the challenges and opportunities in the SEP ecosystem. Participants will gain insights into the legal frameworks, licensing strategies, and dispute resolution mechanisms that govern high-tech innovations.</p>
                    </div>
                </div>

                <!-- Sidebar Column -->
                <aside class="article-sidebar">
                    <div class="latest-news-card reveal reveal--right">
                        <h3 class="sidebar-title">Register Now</h3>
                        <div class="sidebar-content" style="padding: 25px;">
                            <p style="margin-bottom: 20px; color: #555;">Join us for this significant academic event. Seats are limited, so please register early.</p>
                            <a href="#" class="btn-event-know-more" style="width: 100%; text-align: center; padding: 12px; background-color: var(--primary-green);">Registration Form</a>
                        </div>
                    </div>
                    
                    <div class="latest-news-card reveal reveal--right" data-reveal-delay="100" style="margin-top: 30px;">
                        <h3 class="sidebar-title">Upcoming events</h3>
                        <ul class="sidebar-news-list">
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">Nov 26, 2025</span>
                                <a href="#" class="sidebar-news-link">NATIONAL SEMINAR ON 26/11/2025</a>
                            </li>
                            <li class="sidebar-news-item">
                                <span class="sidebar-news-date">Oct 15, 2025</span>
                                <a href="#" class="sidebar-news-link">Workshop on International Insolvency Laws</a>
                            </li>
                        </ul>
                    </div>
                </aside>

            </div>
        </div>
    </div>

</main><!-- #main -->

<?php
get_footer();
