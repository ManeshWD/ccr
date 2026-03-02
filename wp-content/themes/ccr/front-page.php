<?php
/**
 * The template for displaying the front page
 *
 * @package CCR
 */

get_header();
?>

<main id="primary" class="site-main">

	<!-- Hero Section -->
	<section class="hero-section">
		<div class="hero-slider" id="hero-slider">
			
			<!-- Slide 1 -->
			<div class="hero-slide active">
				<img src="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" class="hero-bg-image" alt="Centre for Child Rights" fetchpriority="high" loading="eager" width="1920" height="900">
				<div class="hero-overlay"></div>
				<div class="hero-caption-bar">
					<div class="container hero-caption-text">
					Welcome to the Centre for Child Rights - Promoting, Protecting, and Empowering the Rights of Every Child
					</div>
				</div>
			</div>

			<!-- Slide 2 -->
			<div class="hero-slide">
				<img src="<?php echo esc_url( content_url( '/uploads/2026/02/about-us-1.jpg' ) ); ?>" class="hero-bg-image" alt="Excellence in Legal Education" loading="lazy" width="1920" height="900">
				<div class="hero-overlay"></div>
				<div class="hero-caption-bar">
					<div class="container hero-caption-text">
					Excellence in Legal Education at National University of Study and Research in Law
					</div>
				</div>
			</div>

			<!-- Slide 3 -->
			<div class="hero-slide">
				<!-- Using logo as a placeholder for the third slide image -->
				<div style="width: 100%; height: 100%; background: #17452c; position: absolute; top:0; left:0;"></div>
				<img src="<?php echo esc_url( content_url( '/uploads/2026/02/logo-2.png' ) ); ?>" class="hero-bg-image" style="object-fit: contain; padding: 100px; opacity: 0.3;" alt="Campus Life" loading="lazy" width="1920" height="900">
				<div class="hero-overlay"></div>
				<div class="hero-caption-bar">
					<div class="container hero-caption-text">
					Vibrant Campus Life: Experiencing Events, Moot Courts, and Seminars
					</div>
				</div>
			</div>
			
			<!-- Slider Navigation Arrows -->
			<button class="hero-nav hero-nav-prev" aria-label="Previous Slide">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
			</button>
			<button class="hero-nav hero-nav-next" aria-label="Next Slide">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
			</button>

		</div>

		<!-- Highlight Cards (overlapping bottom) -->
		<div class="hero-cards">
			<div class="container">
				<div class="hero-cards-grid reveal reveal--up reveal-delay-2">
					
					<!-- Founder -->
					<a href="#" class="hero-card">
						<div class="hero-card__icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
						</div>
						<span class="hero-card__text">Founder</span>
					</a>

					<!-- Mission & Vision -->
					<a href="#" class="hero-card">
						<div class="hero-card__icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
						</div>
						<span class="hero-card__text">Mission<br>&amp; Vision</span>
					</a>

					<!-- MoU with UNICEF -->
					<a href="#" class="hero-card">
						<div class="hero-card__icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
						</div>
						<span class="hero-card__text">MoU with<br>UNICEF</span>
					</a>

					<!-- Publications -->
					<a href="#" class="hero-card">
						<div class="hero-card__icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
						</div>
						<span class="hero-card__text">Publications</span>
					</a>

					<!-- Trainings -->
					<a href="#" class="hero-card">
						<div class="hero-card__icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
						</div>
						<span class="hero-card__text">Trainings</span>
					</a>

					<!-- Resource Directory -->
					<a href="#" class="hero-card">
						<div class="hero-card__icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
						</div>
						<span class="hero-card__text">Resource<br>Directory</span>
					</a>

				</div>
			</div>
		</div>
	</section>

	<!-- Patron Section -->
	<section class="patron-section">
		<div class="container">
			
			<div class="section-header text-center reveal reveal--up">
				<h2 class="section-title">
					<span class="title-line"></span>
					Patron
					<span class="title-line"></span>
				</h2>
				<p class="section-description">
At the National University of Study and Research in Law, Ranchi (NUSRL), the Patron represents the University’s vision of excellence in legal education and ethical leadership. With a commitment to academic rigor and justice-oriented learning, the Patron supports the development of responsible legal professionals prepared to contribute meaningfully to society and the rule of law.

				</p>
			</div>

			<div class="patron-grid reveal reveal--up reveal-delay-1">
				
				<!-- Patron 1 -->
				<div class="patron-card">
					<div class="patron-card__image-wrapper">
						<img src="<?php echo esc_url( content_url( 'uploads/2026/02/rector.png' ) ); ?>" alt="Rector - Shri Santosh Kumar Gangwar" class="patron-card__image">
					</div>
					<div class="patron-card__content">
						<h3 class="patron-card__name">Rector - Shri Santosh Kumar Gangwar</h3>
						<span class="patron-card__divider"></span>
						<p class="patron-card__title">Rector, NUSRL</p>
					</div>
				</div>

				<!-- Patron 2 -->
				<div class="patron-card">
					<div class="patron-card__image-wrapper">
						<img src="<?php echo esc_url( content_url( 'uploads/2026/02/chancellor.png' ) ); ?>" alt="Chancellor - Sharadchandra Sonak" class="patron-card__image">
					</div>
					<div class="patron-card__content">
						<h3 class="patron-card__name">Chancellor - Sharadchandra Sonak</h3>
						<span class="patron-card__divider"></span>
						<p class="patron-card__title">Chancellor, NUSRL</p>
					</div>
				</div>
				<!-- Patron 3 -->
				<div class="patron-card">
					<div class="patron-card__image-wrapper">
						<img src="<?php echo esc_url( content_url( 'uploads/2026/02/Vice-Chancellor.png' ) ); ?>" alt="Vice - Chancellor - Prof. (Dr.) Ashok R. Patil" class="patron-card__image">
					</div>
					<div class="patron-card__content">
						<h3 class="patron-card__name">Vice Chancellor - Prof. (Dr.) Ashok R. Patil</h3>
						<span class="patron-card__divider"></span>
						<p class="patron-card__title">Vice Chancellor, NUSRL</p>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- Team Section -->
	<section class="team-section">
		<div class="container">
			<div class="team-grid reveal reveal--up">
				
				<!-- Left Column: Content -->
				<div class="team-content">
					<h2 class="section-title team-title">
						<span class="title-line"></span>
						Our Team
						<span class="title-line"></span>
					</h2>
					<p class="section-description team-description">
Our team comprises experienced faculty and professionals dedicated to academic excellence, research, and student mentorship. Together, they foster an environment that encourages innovation, ethical leadership, and meaningful contributions to the legal profession.					</p>
					<a href="<?php echo esc_url( home_url( '/faculty-team/' ) ); ?>" class="btn-team">View All &rarr;</a>
				</div>

				<!-- Right Column: Card -->
				<div class="team-card-wrapper">
					<div class="team-card">
						<div class="team-card__image-wrapper">
							<img src="<?php echo esc_url( content_url( '/uploads/2026/02/syamala-madam.png' ) ); ?>" alt="Prof. (Dr.) Ajay Kumar" class="team-card__image">
						</div>
						<div class="team-card__content">
							<div class="team-card__info">
								<h3 class="team-card__name">Dr Syamala Kandadai</h3>
								<span class="team-card__divider"></span>
								<p class="team-card__title">Professor</p>
							</div>
							<div class="team-card__social">
								<a href="#" aria-label="LinkedIn" class="social-link-linkedin">
									<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
								</a>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- About Section (CARCIL) -->
	<section class="about-section">
		<div class="container">
			
			<div class="section-header text-center reveal reveal--up">
				<h2 class="section-title">
					<span class="title-line"></span>
					About CCR
					<span class="title-line"></span>
				</h2>
				<p class="section-description">
				The Centre for Child Rights (CCR) is an academic and research initiative dedicated to promoting and protecting children’s rights through legal research, policy engagement, and awareness programs. The Centre focuses on child welfare, justice, and protection frameworks while encouraging dialogue and advocacy for a more inclusive and equitable society.

				</p>
			</div>

			<div class="about-grid reveal reveal--up reveal-delay-1">
				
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

			<div class="about-footer text-center">
				<a href="#" class="btn-about">Learn More &rarr;</a>
			</div>

		</div>
	</section>

	<!-- Notification Section -->
	<section class="notification-section">
		<div class="container">
			<div class="notification-wrapper reveal reveal--up">
				<div class="notification-card">
					<div class="notification-header">
						<div class="notification-header__icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/></svg>
						</div>
						<h3 class="notification-header__title">Notifications</h3>
					</div>
					
					<div class="notification-list-container">
						<div class="notification-list-scroll">
							<ul class="notification-list">
								<li class="notification-item">
									<a href="#" class="notification-link">
										<div class="notification-item__content">
											<span class="notification-item__text">Exam Schedule for May 2024 <strong>Published</strong></span>
										</div>
										<span class="notification-item__date">12 April, 2024</span>
									</a>
								</li>
								<li class="notification-item">
									<a href="#" class="notification-link">
										<div class="notification-item__content">
											<span class="notification-item__text">Call for Papers: Upcoming <strong>Journal Issue</strong></span>
										</div>
										<span class="notification-item__date">8 April, 2024</span>
									</a>
								</li>
								<li class="notification-item">
									<a href="#" class="notification-link">
										<div class="notification-item__content">
											<span class="notification-item__text">National Seminar on <strong>Child Rights Advocacy</strong></span>
										</div>
										<span class="notification-item__date">2 April, 2024</span>
									</a>
								</li>
								<li class="notification-item">
									<a href="#" class="notification-link">
										<div class="notification-item__content">
											<span class="notification-item__text"><strong>LL.M. Admissions</strong> Open: Apply Now</span>
										</div>
										<span class="notification-item__date">28 March, 2024</span>
									</a>
								</li>
							</ul>
							<!-- Duplicate for infinite scroll loop -->
							<ul class="notification-list" aria-hidden="true">
								<li class="notification-item">
									<a href="#" class="notification-link">
										<div class="notification-item__content">
											<span class="notification-item__text">Exam Schedule for May 2024 <strong>Published</strong></span>
										</div>
										<span class="notification-item__date">12 April, 2024</span>
									</a>
								</li>
								<li class="notification-item">
									<a href="#" class="notification-link">
										<div class="notification-item__content">
											<span class="notification-item__text">Call for Papers: Upcoming <strong>Journal Issue</strong></span>
										</div>
										<span class="notification-item__date">8 April, 2024</span>
									</a>
								</li>
								<li class="notification-item">
									<a href="#" class="notification-link">
										<div class="notification-item__content">
											<span class="notification-item__text">National Seminar on <strong>Child Rights Advocacy</strong></span>
										</div>
										<span class="notification-item__date">2 April, 2024</span>
									</a>
								</li>
								<li class="notification-item">
									<a href="#" class="notification-link">
										<div class="notification-item__content">
											<span class="notification-item__text"><strong>LL.M. Admissions</strong> Open: Apply Now</span>
										</div>
										<span class="notification-item__date">28 March, 2024</span>
									</a>
								</li>
							</ul>
						</div>
					</div>

					<div class="notification-footer">
						<a href="<?php echo esc_url( home_url( '/all-news/' ) ); ?>" class="btn-notification-view-all">View All &rarr;</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Events Section -->
	<section class="events-section">
		<div class="container">
			
			<div class="section-header text-center reveal reveal--up">
				<h2 class="section-title events-title">
					Events
				</h2>
			</div>

			<div class="events-grid reveal reveal--up reveal-delay-1">
				
				<!-- Event 1 -->
				<div class="event-card">
					<div class="event-date-badge">
						<span class="event-month">Nov</span>
						<span class="event-day">06</span>
						<span class="event-year">2025</span>
					</div>
					<div class="event-content">
						<h3 class="event-title">National Conference on Standard Essential Patents</h3>
						<p class="event-excerpt">
							India’s Legal and Regulatory Evolution for FRAND and SEP Enforcement...
						</p>
						<a href="<?php echo esc_url( home_url( '/events-single/' ) ); ?>" class="btn-event-know-more">Know More</a>
					</div>
				</div>

				<!-- Event 2 -->
				<div class="event-card">
					<div class="event-date-badge">
						<span class="event-month">Nov</span>
						<span class="event-day">26</span>
						<span class="event-year">2025</span>
					</div>
					<div class="event-content">
						<h3 class="event-title">NATIONAL SEMINAR  ON 26/11/2025 </h3>
						<p class="event-excerpt">
							The Constitution of India was envisioned as a living document, one that would...
						</p>
						<a href="<?php echo esc_url( home_url( '/events-single/' ) ); ?>" class="btn-event-know-more">Know More</a>
					</div>
				</div>

			</div>

			<div class="events-footer text-center">
				<a href="<?php echo esc_url( home_url( '/events-archive/' ) ); ?>" class="btn-view-all-events">View All Events &rarr;</a>
			</div>

		</div>
	</section>

	<!-- Social Media Connect Section -->
	<section class="social-connect-section">
		<div class="container">
			
			<div class="social-connect-header reveal reveal--up">
				<h2 class="social-connect-title">
					<span class="title-line"></span>
					Connect with us on social media
					<span class="title-line"></span>
				</h2>
			</div>

			<div class="social-connect-container">
				<div class="social-grid">
					
					<!-- X (Twitter) Card -->
					<div class="social-card reveal reveal--up reveal-delay-1">
						<a href="https://x.com/nusrlranchi" target="_blank" class="social-card__header">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
							X
						</a>
						<div class="social-card__body">
							<div class="social-card__profile">
								<div class="social-card__avatar-container">
									<img src="<?php echo esc_url( content_url( '/uploads/2026/02/logo-2.png' ) ); ?>" alt="NUSRL" class="social-card__avatar" onerror="this.style.display='none'; this.parentElement.classList.add('avatar-fallback');">
								</div>
								<h3 class="social-card__handle">@nusrlranchi</h3>
								<p class="social-card__bio">Official X (Twitter) handle of NUSRL Ranchi. Constitutional law insights and university news.</p>
								<div class="social-card__header-btns">
									<a href="https://x.com/nusrlranchi" target="_blank" class="social-card__btn social-card__btn--follow">
										<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
										Follow
									</a>
								</div>
							</div>
						</div>
					</div>

					<!-- Instagram Card -->
					<div class="social-card reveal reveal--up reveal-delay-2">
						<a href="https://www.instagram.com/nusrlranchiofficial" target="_blank" class="social-card__header">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
							Instagram
						</a>
						<div class="social-card__body">
							<div class="social-card__profile">
								<div class="social-card__avatar-container">
									<img src="<?php echo esc_url( content_url( '/uploads/2026/02/logo-2.png' ) ); ?>" alt="NUSRL" class="social-card__avatar" onerror="this.style.display='none'; this.parentElement.classList.add('avatar-fallback');">
								</div>
								<h3 class="social-card__handle">@nusrlranchiofficial</h3>
								<p class="social-card__bio">Official Instagram handle of NUSRL Ranchi. Latest updates, events and glimpses of campus life.</p>
								<div class="social-card__header-btns">
									<a href="https://www.instagram.com/nusrlranchiofficial" target="_blank" class="social-card__btn social-card__btn--follow">
										<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
										Follow
									</a>
								</div>
							</div>
						</div>
					</div>

					<!-- LinkedIn Card -->
					<div class="social-card reveal reveal--up reveal-delay-3">
						<a href="https://www.linkedin.com/company/national-university-of-study-and-research-in-law-ranchi-official/" target="_blank" class="social-card__header">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
							LinkedIn
						</a>
						<div class="social-card__body">
							<div class="social-card__profile">
								<div class="social-card__avatar-container">
									<img src="<?php echo esc_url( content_url( '/uploads/2026/02/logo-2.png' ) ); ?>" alt="NUSRL" class="social-card__avatar" onerror="this.style.display='none'; this.parentElement.classList.add('avatar-fallback');">
								</div>
								<h3 class="social-card__handle">NUSRL Ranchi</h3>
								<p class="social-card__bio">Official LinkedIn page of National University of Study and Research in Law, Ranchi. Connecting our academic and professional community.</p>
								<div class="social-card__header-btns">
									<a href="https://www.linkedin.com/company/national-university-of-study-and-research-in-law-ranchi-official/" target="_blank" class="social-card__btn social-card__btn--follow">
										<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
										Connect
									</a>
								</div>
							</div>
						</div>

					</div>

					<!-- YouTube Card -->
					<div class="social-card reveal reveal--up reveal-delay-4">
						<a href="https://www.youtube.com/@nusrlranchi" target="_blank" class="social-card__header">
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
							YouTube
						</a>
						<div class="social-card__body">
							<div class="social-card__profile">
								<div class="social-card__avatar-container">
									<img src="<?php echo esc_url( content_url( '/uploads/2026/02/logo-2.png' ) ); ?>" alt="NUSRL" class="social-card__avatar" onerror="this.style.display='none'; this.parentElement.classList.add('avatar-fallback');">
								</div>
								<h3 class="social-card__handle">NUSRL Ranchi</h3>
								<p class="social-card__bio">Official YouTube channel of National University of Study and Research in Law, Ranchi. Watch our lectures, events, and campus life videos.</p>
								<div class="social-card__header-btns">
									<a href="https://www.youtube.com/@nusrlranchi" target="_blank" class="social-card__btn social-card__btn--follow">
										<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
										Subscribe
									</a>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
	</section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
	const slides = document.querySelectorAll('.hero-slide');
	const prevBtn = document.querySelector('.hero-nav-prev');
	const nextBtn = document.querySelector('.hero-nav-next');
	
	if (slides.length === 0) return;

	let currentSlide = 0;
	let slideInterval = setInterval(nextSlide, 5000); // 5 seconds autoplay

	function goToSlide(index) {
		slides[currentSlide].classList.remove('active');
		
		currentSlide = index;
		
		slides[currentSlide].classList.add('active');
	}

	function nextSlide() {
		let next = (currentSlide + 1) % slides.length;
		goToSlide(next);
	}

	function prevSlide() {
		let prev = (currentSlide - 1 + slides.length) % slides.length;
		goToSlide(prev);
	}

	function resetInterval() {
		clearInterval(slideInterval);
		slideInterval = setInterval(nextSlide, 5000);
	}

	if (nextBtn) {
		nextBtn.addEventListener('click', () => {
			nextSlide();
			resetInterval();
		});
	}

	if (prevBtn) {
		prevBtn.addEventListener('click', () => {
			prevSlide();
			resetInterval();
		});
	}
});
</script>

<?php
get_footer();
