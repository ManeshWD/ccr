<?php
/**
 * Template Name: Events Archive
 */

get_header(); ?>

<main id="primary" class="site-main events-archive-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Events & Seminars</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Archive Title Section -->
    <section class="archive-header section-padding no-bottom-padding">
        <div class="container">
            <div class="about-title-wrapper text-center">
                <h1 class="about-title">Events & Seminars</h1>
                <p class="about-subtitle">Join us for insightful conferences, workshops, and legal seminars featuring global experts.</p>
            </div>
        </div>
    </section>

    <!-- Events Archive Grid -->
    <section class="events-archive-section section-padding">
        <div class="container">
            <div class="events-grid-archive">
                
                <!-- Event 1 -->
                <div class="event-card reveal reveal--up">
                    <div class="event-date-badge">
                        <span class="event-month">Nov</span>
                        <span class="event-day">06</span>
                        <span class="event-year">2025</span>
                    </div>
                    <div class="event-content">
                        <h3 class="event-title">National Conference on Standard Essential Patents</h3>
                        <p class="event-excerpt">
                            India’s Legal and Regulatory Evolution for FRAND and SEP Enforcement. This conference explores the complex intersection of intellectual property rights and antitrust law.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/events-single/' ) ); ?>" class="btn-event-know-more">Know More</a>
                    </div>
                </div>

                <!-- Event 2 -->
                <div class="event-card reveal reveal--up" data-reveal-delay="100">
                    <div class="event-date-badge">
                        <span class="event-month">Nov</span>
                        <span class="event-day">26</span>
                        <span class="event-year">2025</span>
                    </div>
                    <div class="event-content">
                        <h3 class="event-title">NATIONAL SEMINAR ON 26/11/2025</h3>
                        <p class="event-excerpt">
                            The Constitution of India was envisioned as a living document, one that would adapt to the changing needs and aspirations of its people while maintaining its core values.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/events-single/' ) ); ?>" class="btn-event-know-more">Know More</a>
                    </div>
                </div>

                <!-- Event 3 -->
                <div class="event-card reveal reveal--up" data-reveal-delay="200">
                    <div class="event-date-badge">
                        <span class="event-month">Oct</span>
                        <span class="event-day">15</span>
                        <span class="event-year">2025</span>
                    </div>
                    <div class="event-content">
                        <h3 class="event-title">Workshop on International Insolvency Laws</h3>
                        <p class="event-excerpt">
                            A deep dive into cross-border insolvency frameworks and the impact of global economic shifts on corporate debt restructuring.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/events-single/' ) ); ?>" class="btn-event-know-more">Know More</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
