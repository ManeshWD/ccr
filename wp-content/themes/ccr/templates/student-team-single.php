<?php
/**
 * Template Name: Student Team Single
 */

get_header(); ?>

<main id="primary" class="site-main student-single-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <a href="<?php echo esc_url( home_url( '/student-team/' ) ); ?>">Students</a>
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Nisha Verma</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Student Header Section -->
    <section class="member-header-section section-padding no-bottom-padding">
        <div class="container text-center">
            <h1 class="about-title">Nisha Verma</h1>
            <p class="member-designation-top">3rd Year, BA LLB (Hons.)</p>
        </div>
    </section>

    <!-- Student Details Section -->
    <section class="member-detail-section section-padding">
        <div class="container">
            <div class="student-card-wrapper reveal reveal--up">
                <div class="student-main-grid">
                    
                    <!-- Profile Image -->
                    <div class="student-image-col">
                        <div class="student-image-frame">
                            <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Vice-Chancellor.png' ) ); ?>" alt="Nisha Verma" class="student-image">
                        </div>
                    </div>

                    <!-- Main Info -->
                    <div class="student-info-col">
                        <div class="student-info-header">
                            <h2 class="student-name-internal">Nisha Verma</h2>
                            <p class="student-course">3rd Year, BA LLB (Hons.)</p>
                        </div>

                        <div class="student-sections">
                            <div class="student-info-item">
                                <h3 class="student-info-title">Major</h3>
                                <ul class="student-bullet-list">
                                    <li>BA LLB (Hons.)</li>
                                </ul>
                            </div>

                            <div class="student-info-item">
                                <h3 class="student-info-title">Activities</h3>
                                <ul class="student-bullet-list">
                                    <li>Member of the Moot Court Society</li>
                                    <li>Volunteer at Legal Aid Clinic</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Sidebar -->
                    <div class="student-contact-col">
                        <div class="student-contact-card">
                            <h3 class="student-info-title">Contact</h3>
                            
                            <div class="student-contact-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                <span>nisha.verma@email.com</span>
                            </div>

                            <div class="student-contact-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <span>+91 98765 43210</span>
                            </div>

                            <div class="student-contact-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>Room 215, Faculty Block</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Layout (Matches design) -->
                <div class="student-bottom-grid">
                    <div class="student-bottom-card">
                        <h3 class="student-info-title">Major</h3>
                        <ul class="student-bullet-list">
                            <li>BA LLB (Hons.)</li>
                        </ul>
                    </div>
                    <div class="student-bottom-card">
                        <h3 class="student-info-title">Activities</h3>
                        <ul class="student-bullet-list">
                            <li>Member of the Moot Court Society</li>
                            <li>Volunteer at Legal Aid Clinic</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
