<?php
/**
 * Template Name: About Us
 */

get_header(); ?>

<main id="primary" class="site-main about-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">About Us</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- About Section -->
    <section class="about-content-section section-padding">
        <div class="container">
            
            <div class="about-title-wrapper">
                <h2 class="about-title">About Us</h2>
                <div class="about-title-decoration"></div>
            </div>

            <div class="about-grid">
                <!-- Left Content Column -->
                <div class="about-text-col reveal reveal--left">
                    <p class="about-description">
                        The <strong>Centre for Advanced Research on Corporate and Insolvency Law (CARCIL)</strong> is a premier academic and policy research center dedicated to <strong>advancing knowledge</strong> and <strong>promoting excellence</strong> in Corporate Law, Insolvency Law, and Regulatory Frameworks.
                    </p>
                </div>

                <!-- Right Image Column -->
                <div class="about-image-col reveal reveal--right">
                    <div class="about-image-decoration"></div>
                    <div class="about-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" alt="NUSRL Building" class="about-main-image">
                    </div>
                </div>
            </div>

        </div>
    <!-- About The Founder Section -->
    <section class="founder-section section-padding">
        <div class="container">
            
            <div class="about-title-wrapper">
                <h2 class="about-title">About The Founder</h2>
                <div class="about-title-decoration"></div>
            </div>

            <div class="founder-grid">
                <!-- Image Column -->
                <div class="founder-image-col reveal reveal--left">
                    <div class="founder-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/rector.png' ) ); ?>" alt="Prof. (Dr.) Subodh Asthana" class="founder-image">
                    </div>
                </div>

                <!-- Content Column -->
                <div class="founder-content-col reveal reveal--right">
                    <h3 class="founder-name">Prof. (Dr.) Subodh Asthana</h3>
                    <p class="founder-designation">Founder & Director CCR, and Professor of Law</p>
                    
                    <div class="founder-bio">
                        <p><strong>Prof. (Dr.) Subodh Asthana</strong> is an esteemed legal scholar and expert in Corporate and Insolvency Law. He holds a Doctorate in Law and has previously served as Associate Professor at RML National Law University, Lucknow.</p>
                    </div>

                    <ul class="founder-achievements">
                        <li>
                            <span class="achievement-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <p>Emeritus Member of the <strong>International Center for Insolvency Professionals</strong></p>
                        </li>
                        <li>
                            <span class="achievement-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <p>Executive Member of the Insolvency & Bankruptcy Code (IBC) and <strong>Company Law Committees</strong> of the Confederation of Indian Industry (CII).</p>
                        </li>
                        <li>
                            <span class="achievement-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <p>An authority in <strong>Corporate and Insolvency Law</strong> recognized for influential research and numerous publications.</p>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </section>
    <!-- Mission and Vision Section -->
    <section class="mission-vision-section section-padding">
        <div class="container">
            <div class="mission-vision-grid reveal reveal--up">
                
                <!-- Mission Card -->
                <div class="about-card">
                    <div class="about-card__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.1 4 2 4 2"/><path d="M12 15v5s3.03-.55 4-2c1.1-1.62-2-4-2-4"/></svg>
                    </div>
                    <h3 class="about-card__title">Our Mission</h3>
                    <span class="about-card__divider"></span>
                    <p class="about-card__text">
                        To foster a culture of good governance, voluntary compliance and facilitate effective participation of different stakeholders. Focused research on the relation between social changes and the corporation.
                    </p>
                </div>

                <!-- Vision Card -->
                <div class="about-card">
                    <div class="about-card__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </div>
                    <h3 class="about-card__title">Our Vision</h3>
                    <span class="about-card__divider"></span>
                    <p class="about-card__text">
                        Be the Key Facilitator and Reference Point for highest standards of research in Corporate Law, Governance and Insolvency in India. To be the Centre of Excellence.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- MOU with UNICEF Section -->
    <section class="mou-section section-padding">
        <div class="container">
            
            <div class="about-title-wrapper">
                <h2 class="about-title">Memorandum of Understanding (MOU)</h2>
                <p class="about-subtitle">with <strong>UNICEF</strong></p>
                <div class="about-title-decoration"></div>
            </div>

            <div class="mou-card reveal reveal--up">
                <div class="mou-grid">
                    <!-- Left: Partnership Image -->
                    <div class="mou-image-col">
                        <div class="mou-image-wrapper">
                            <img src="<?php echo esc_url( content_url( 'uploads/2026/02/UNICEF.webp' ) ); ?>" alt="Strategic Partnership with UNICEF" class="mou-main-image">
                        </div>
                    </div>

                    <!-- Right: Partnership Details -->
                    <div class="mou-content-col">
                        <h3 class="mou-content-title">Strategic Partnership</h3>
                        <p class="mou-description">
                            The Centre for Advanced Research on Corporate and Insolvency Law (CARCIL) is proud to have established a significant <strong>strategic partnership</strong> with UNICEF. This MOU highlights our joint commitment to advancing children's <strong>rights, legal research, and policy</strong> initiatives aimed at protecting and promoting the welfare of children.
                        </p>

                        

                        <div class="mou-actions">
                            <a href="<?php echo esc_url( home_url( '/mou-archive/' ) ); ?>" class="btn-mou-all">
                                View All MOUs
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </a>
                        </div>

                        <div class="mou-footer-branding">
                            <img src="<?php echo esc_url( content_url( '/uploads/2026/02/logo-2.png' ) ); ?>" alt="UNICEF Logo" class="unicef-branding-logo">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    
    <!-- Meet Our Team Section -->
    <section class="team-section section-padding">
        <div class="container">
            
            <div class="about-title-wrapper text-center">
                <h2 class="about-title">Meet Our Team</h2>
                <p class="about-subtitle">Meet the distinguished team of experts dedicated to advancing <strong>Corporate and Insolvency Law.</strong></p>
            </div>

            <!-- Featured Member (Rector) -->
            <div class="team-featured-card reveal reveal--up">
                <div class="featured-card-inner">
                    <div class="featured-image-col">
                        <div class="featured-image-wrapper">
                            <img src="<?php echo esc_url( content_url( '/uploads/2026/02/rector.png' ) ); ?>" alt="Prof. (Dr.) Subodh Asthana" class="featured-image">
                            <a href="#" class="linkedin-overlay">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                        </div>
                    </div>
                    <div class="featured-content-col">
                        <h3 class="featured-content-title">About The Rector</h3>
                        <p class="featured-description">
                            The Centre for Advanced Research on Corporate and Insolvency Law (CARCIL) is proud to be led by <strong>Prof. (Dr.) Subodh Asthana</strong>, a visionary leader with extensive experience in legal research and policy. His expertise continues to guide our mission in advancing legal standards and promoting academic excellence.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Faculty Grid -->
            <div class="faculty-grid">
                <!-- Faculty 1 -->
                <div class="faculty-card reveal reveal--up">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/rector.png' ) ); ?>" alt="Prof. (Dr.) Subodh Asthana" class="faculty-image">
                        <a href="#" class="linkedin-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Prof. (Dr.) Subodh Asthana</h4>
                        <p class="faculty-designation">Founder & Director</p>
                    </div>
                </div>

                <!-- Faculty 2 -->
                <div class="faculty-card reveal reveal--up" data-reveal-delay="100">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/syamala-madam.png' ) ); ?>" alt="Dr. Ananya Sharma" class="faculty-image">
                        <a href="#" class="linkedin-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Dr. Ananya Sharma</h4>
                        <p class="faculty-designation">Associate Professor</p>
                    </div>
                </div>

                <!-- Faculty 3 -->
                <div class="faculty-card reveal reveal--up" data-reveal-delay="200">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/Vice-Chancellor.png' ) ); ?>" alt="Dr. Rajesh Nair" class="faculty-image">
                        <a href="#" class="linkedin-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Dr. Rajesh Nair</h4>
                        <p class="faculty-designation">Assistant Professor</p>
                    </div>
                </div>

                <!-- Faculty 4 -->
                <div class="faculty-card reveal reveal--up" data-reveal-delay="300">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/chancellor.png' ) ); ?>" alt="Ms. Sneha Agarwal" class="faculty-image">
                        <a href="#" class="linkedin-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Ms. Sneha Agarwal</h4>
                        <p class="faculty-designation">Research Fellow</p>
                    </div>
                </div>
            </div>

            <!-- View All Button -->
            <div class="team-actions text-center reveal reveal--up">
                <a href="<?php echo esc_url( home_url( '/faculty-team/' ) ); ?>" class="btn-team-all">
                    View All Members
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>

        </div>
    </section>

    <!-- Meet Our Student Team Section -->
    <section class="student-team-section section-padding">
        <div class="container">
            
            <div class="about-title-wrapper text-center">
                <h2 class="about-title">Meet Our Student Team</h2>
        
                <p class="about-subtitle">Meet our dedicated student researchers who contribute to our research and advocacy efforts in advancing <strong>Corporate and Insolvency Law.</strong></p>
            </div>

            <!-- Student Grid -->
            <div class="student-grid faculty-grid">
                <!-- Student 1 -->
                <div class="faculty-card reveal reveal--up">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/student-male.jpg' ) ); ?>" alt="Samir Verma" class="faculty-image">
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Samir Verma</h4>
                        <p class="faculty-designation">Student Coordinator</p>
                    </div>
                </div>

                <!-- Student 2 -->
                <div class="faculty-card reveal reveal--up" data-reveal-delay="100">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/student-female.jpg' ) ); ?>" alt="Aditi Sharma" class="faculty-image">
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Aditi Sharma</h4>
                        <p class="faculty-designation">Research Assistant</p>
                    </div>
                </div>

                <!-- Student 3 -->
                <div class="faculty-card reveal reveal--up" data-reveal-delay="200">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/student-male.jpg' ) ); ?>" alt="Asif Khan" class="faculty-image">
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Asif Khan</h4>
                        <p class="faculty-designation">Research Assistant</p>
                    </div>
                </div>

                <!-- Student 4 -->
                <div class="faculty-card reveal reveal--up" data-reveal-delay="300">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/student-female.jpg' ) ); ?>" alt="Priya Singh" class="faculty-image">
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Priya Singh</h4>
                        <p class="faculty-designation">Student Researcher</p>
                    </div>
                </div>

                <!-- Student 5 -->
                <div class="faculty-card reveal reveal--up">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/student-female.jpg' ) ); ?>" alt="Priya Singh" class="faculty-image">
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Priya Singh</h4>
                        <p class="faculty-designation">Student Researcher</p>
                    </div>
                </div>

                <!-- Student 6 -->
                <div class="faculty-card reveal reveal--up" data-reveal-delay="100">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/student-male.jpg' ) ); ?>" alt="Rohit Mishra" class="faculty-image">
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Rohit Mishra</h4>
                        <p class="faculty-designation">Student Researcher</p>
                    </div>
                </div>

                <!-- Student 7 -->
                <div class="faculty-card reveal reveal--up" data-reveal-delay="200">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/student-male.jpg' ) ); ?>" alt="Rohit Mishra" class="faculty-image">
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Rohit Mishra</h4>
                        <p class="faculty-designation">Student Researcher</p>
                    </div>
                </div>

                <!-- Student 8 -->
                <div class="faculty-card reveal reveal--up" data-reveal-delay="300">
                    <div class="faculty-image-wrapper">
                        <img src="<?php echo esc_url( content_url( '/uploads/2026/02/student-female.jpg' ) ); ?>" alt="Anjali Gupta" class="faculty-image">
                    </div>
                    <div class="faculty-info">
                        <h4 class="faculty-name">Anjali Gupta</h4>
                        <p class="faculty-designation">Student Researcher</p>
                    </div>
                </div>
            </div>

            <!-- View All Button -->
            <div class="team-actions text-center reveal reveal--up">
                <a href="<?php echo esc_url( home_url( '/student-team/' ) ); ?>" class="btn-team-all">
                    View All Members
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>

        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
