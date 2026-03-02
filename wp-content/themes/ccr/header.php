<?php
/**
 * The header for our theme
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 * @package CCR
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preload" as="image" href="<?php echo esc_url( content_url( '/uploads/2026/02/Hero-Background.webp' ) ); ?>" fetchpriority="high">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'ccr' ); ?></a>

	<header id="masthead" class="site-header">

		<!-- Top Scrolling Notification Bar -->
		<div id="top-notification-bar" class="top-notification-bar">
			<div class="top-notification-content">
				<div class="top-notification-scroll">
					<div class="top-notification-set">
						<a href="#" class="top-notification-item"><span class="badge">New</span> Exam Schedule for May 2024 Published</a>
						<a href="#" class="top-notification-item"><span class="badge">Announcement</span> Call for Papers: Upcoming Journal Issue</a>
						<a href="#" class="top-notification-item"><span class="badge">Latest</span> National Seminar on Child Rights Advocacy</a>
						<a href="#" class="top-notification-item"><span class="badge">Admission</span> LL.M. Admissions Open: Apply Now</a>
					</div>
					<!-- Duplicate for infinite scroll -->
					<div class="top-notification-set" aria-hidden="true">
						<a href="#" class="top-notification-item"><span class="badge">New</span> Exam Schedule for May 2024 Published</a>
						<a href="#" class="top-notification-item"><span class="badge">Announcement</span> Call for Papers: Upcoming Journal Issue</a>
						<a href="#" class="top-notification-item"><span class="badge">Latest</span> National Seminar on Child Rights Advocacy</a>
						<a href="#" class="top-notification-item"><span class="badge">Admission</span> LL.M. Admissions Open: Apply Now</a>
					</div>
				</div>
			</div>
			<button class="top-notification-close" id="close-top-bar" aria-label="Close notifications">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
			</button>
		</div>
		<script>
		document.addEventListener('DOMContentLoaded', function() {
			var closeBtn = document.getElementById('close-top-bar');
			var topBar = document.getElementById('top-notification-bar');
			if(closeBtn && topBar) {
				closeBtn.addEventListener('click', function() {
					topBar.style.display = 'none';
				});
			}
		});
		</script>

		<!-- Branding Header -->
		<div class="header-branding container">
			<div class="brand-left">
				<img src="<?php echo esc_url( content_url( '/uploads/2026/02/logo-2.png' ) ); ?>" alt="National University of Study and Research in Law" class="brand-logo university-logo">
				<img src="<?php echo esc_url( content_url( '/uploads/2026/02/logo-2.png' ) ); ?>" alt="Centre for Child Rights" class="brand-logo ccr-logo">
			</div>

			<div class="brand-center">
				<h1 class="site-title">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">National University of Study and Research in Law</a>
				</h1>
				<span class="site-subtitle">Centre for Child Rights</span>
			</div>

			<div class="brand-right">
				<!-- Social Icons (desktop only, hidden on mobile) -->
				<div class="header-social">
					<a href="https://x.com/nusrlranchi" class="social-icon" target="_blank" aria-label="X (Twitter)">
						<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
					</a>
					<a href="https://www.instagram.com/nusrlranchiofficial" class="social-icon" target="_blank" aria-label="Instagram">
						<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
					</a>
					<a href="https://www.linkedin.com/company/national-university-of-study-and-research-in-law-ranchi-official/" class="social-icon" target="_blank" aria-label="LinkedIn">
						<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
					</a>
					<a href="javascript:void(0)" class="social-icon" id="search-trigger" aria-label="Search">
						<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
					</a>
				</div>

				<!-- CTA Button -->
				<a href="#" class="btn-cta">Join Us &rarr;</a>
			</div>
		</div>

		<!-- Mobile Compact Navigation Bar (visible ≤768px) -->
		<div class="mobile-nav-bar">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-nav-bar__home">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ffffff" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
				Home
			</a>
			<button class="mobile-nav-bar__toggle" aria-label="<?php esc_attr_e( 'Toggle Menu', 'ccr' ); ?>" aria-expanded="false">
				<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="#ffffff"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>
			</button>
		</div>

		<!-- Mobile Slide-out Menu Panel (visible when toggled) -->
		<div class="mobile-menu-panel" id="mobile-menu-panel">
			<div class="mobile-menu-panel__header">
				<span class="mobile-menu-panel__title">Menu</span>
				<button class="mobile-menu-panel__close" aria-label="Close Menu">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
				</button>
			</div>

			<div class="mobile-menu-panel__body">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'menu_class'     => 'mobile-menu',
					'container'      => false,
					'fallback_cb'    => false,
				) );
				?>
			</div>

			<div class="mobile-menu-panel__footer">
				<div class="mobile-menu-panel__social">
					<a href="https://x.com/nusrlranchi" target="_blank" aria-label="X (Twitter)">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
					</a>
					<a href="https://www.instagram.com/nusrlranchiofficial" target="_blank" aria-label="Instagram">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
					</a>
					<a href="https://www.linkedin.com/company/national-university-of-study-and-research-in-law-ranchi-official/" target="_blank" aria-label="LinkedIn">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
					</a>
					<a href="javascript:void(0)" aria-label="Search" onclick="document.getElementById('search-overlay').classList.add('active'); document.body.style.overflow='hidden'; var p = document.getElementById('mobile-menu-panel'); if(p) p.classList.remove('active'); setTimeout(function(){var i = document.getElementById('search-input'); if(i) i.focus();}, 100);">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
					</a>
				</div>
				<a href="#" class="btn-cta btn-cta--mobile">Join Us &rarr;</a>
			</div>
		</div>

		<!-- Primary Desktop Navigation -->
		<nav class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'ccr' ); ?>">
			<div class="container">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'menu_class'     => 'main-menu',
					'container'      => false,
					'fallback_cb'    => false,
				) );
				?>
			</div>
		</nav>

	</header><!-- #masthead -->

	<!-- Search Overlay -->
	<div id="search-overlay" class="search-overlay">
		<button class="search-overlay__close" aria-label="Close Search">
			<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
		</button>
		<div class="search-overlay__content">
			<form role="search" method="get" class="search-overlay__form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<h2 class="search-overlay__title">Search CCR</h2>
				<div class="search-overlay__input-wrapper">
					<input type="search" class="search-overlay__input" placeholder="Type to search..." value="<?php echo get_search_query(); ?>" name="s" id="search-input" autocomplete="off">
					<button type="submit" class="search-overlay__submit">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
					</button>
				</div>
                <p class="search-overlay__hint">Press ESC to close</p>
			</form>
		</div>
	</div>
