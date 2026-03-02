<?php
/**
 * Template Name: Team Member Single
 */

get_header(); ?>

<main id="primary" class="site-main team-single-page">

    <!-- Breadcrumb Section -->
    <div class="page-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> 
                <span class="breadcrumb-separator">&gt;</span> 
                <a href="<?php echo esc_url( home_url( '/faculty-team/' ) ); ?>">Faculty</a>
                <span class="breadcrumb-separator">&gt;</span> 
                <span class="breadcrumb-current">Professor Anupam Sharma</span>
            </nav>
        </div>
        </div>
    </div>

    <!-- Member Header Section -->
    <section class="member-header-section section-padding no-bottom-padding">
        <div class="container text-center">
            <h1 class="about-title">Professor Anupam Sharma</h1>
            <p class="member-designation-top">Professor of Corporate Law</p>
        </div>
    </section>

    <!-- Member Details Section -->
    <section class="member-detail-section section-padding">
        <div class="container">
            <div class="member-card-container reveal reveal--up">
                <div class="member-grid">
                    
                    <!-- Left column: Profile & Contact -->
                    <div class="member-profile-col">
                        <div class="member-sticky-top">
                            <div class="member-image-wrapper">
                                <img src="<?php echo esc_url( content_url( '/uploads/2026/02/rector.png' ) ); ?>" alt="Professor Anupam Sharma" class="member-image">
                            </div>
                            
                            <div class="member-sidebar-info">
                                <div class="member-contact-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                    <span>anupam.sharma@nlu.ac.in</span>
                                </div>
                                <div class="member-contact-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    <span>+91 98765 43210</span>
                                </div>
                                <div class="member-actions">
                                    <a href="#" class="btn-cv">View CV</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right column: Bio & Tabs -->
                    <div class="member-content-col">
                        
                        <!-- Tabs Navigation -->
                        <div class="member-tabs-nav">
                            <button class="tab-btn active" data-tab="about">About</button>
                            <button class="tab-btn" data-tab="interests">Research Interests</button>
                            <button class="tab-btn" data-tab="courses">Courses Taught</button>
                        </div>

                        <!-- Tabs Content -->
                        <div class="member-tabs-content">
                            <!-- About Tab -->
                            <div class="tab-pane active" id="about">
                                <h2 class="member-section-title">Professor Anupam Sharma</h2>
                                <p class="member-designation">Professor of Corporate Law</p>
                                
                                <div class="member-bio">
                                    <p>Dr. Anupam Sharma is a Professor of Corporate Law at the National University of Study and Research in Law. He holds an LL.M. from the London School of Economics and a Ph.D. in Law from the National Law University, Delhi. With over 20 years of teaching experience, Prof. Sharma specializes in corporate law, securities regulation, and mergers & acquisitions. He has published extensively in top-tier law journals and has presented his research at numerous international conferences.</p>
                                    
                                    <h3>Research Interests</h3>
                                    <ul class="interest-list">
                                        <li>Corporate Law</li>
                                        <li>Securities Law</li>
                                        <li>Mergers & Acquisitions</li>
                                        <li>Financial Regulation</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="member-additional-grid">
                            <!-- Publications Sidebar (Matches design position) -->
                            <div class="member-sidebar-card">
                                <h4 class="sidebar-card-title">Latest Publications</h4>
                                <ul class="publications-list">
                                    <li>The Evolution of Corporate Governance in Emerging Markets <span>(2023)</span></li>
                                    <li>Legal Challenges in Cross-Border Mergers and Acquisitions <span>(2021)</span></li>
                                    <li>Regulatory Developments in Securities Law and Their Implications <span>(2020)</span></li>
                                </ul>
                            </div>

                            <div class="member-sidebar-card">
                                <h4 class="sidebar-card-title">Contact Information</h4>
                                <div class="sidebar-contact">
                                    <p><strong>Email:</strong> anupam.sharma@nlu.ac.in</p>
                                    <p><strong>Phone:</strong> +91 98765 43210</p>
                                    <p><strong>Office:</strong> Room 215, Faculty Block</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const tabId = btn.getAttribute('data-tab');
            
            // Remove active classes
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));
            
            // Add active classes
            btn.classList.add('active');
            const targetPane = document.getElementById(tabId);
            if (targetPane) {
                targetPane.classList.add('active');
            }
        });
    });
});
</script>

<?php
get_footer();
