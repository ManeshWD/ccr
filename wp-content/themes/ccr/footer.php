<?php
/**
 * The template for displaying the footer
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 * @package CCR
 */
?>

	<footer id="colophon" class="site-footer">

		<!-- Footer Main -->
		<div class="footer-main">
			<div class="container footer-grid">
<!-- Footer Branding -->
				<div class="footer-col footer-brand">
					<div class="footer-brand__logos">
						<img src="<?php echo esc_url( content_url( '/uploads/2026/02/logo-2.png' ) ); ?>" alt="National University" class="footer-brand__logo">
						<img src="<?php echo esc_url( content_url( '/uploads/2026/02/logo-2.png' ) ); ?>" alt="CCR" class="footer-brand__logo">
					</div>
					<div class="footer-brand__text">
						<p class="footer-brand__university">National University of Study and Research in Law</p>
						<hr class="footer-brand__divider">
						<p class="footer-brand__ccr">Centre for Child Rights</p>
						
					</div>
					<address class="footer-contact">
						<p class="footer-contact__address">
							Chanakya National Law University Campus,<br>
							Ratu - Lohardaga Road,<br>
							Ranchi,<br>
							Jharkhand - 834001
						</p>
						<p class="footer-contact__phone">
							<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
							<a href="tel:+916512531209">+91 65 1253 1209</a>
						</p>
						<p class="footer-contact__email">
							<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
							<a href="mailto:info@ccrnusrlranchi.edu.in">info@ccrnusrlranchi.edu.in</a>
						</p>
					</address>
				</div>
				<!-- Quick Links -->
				<div class="footer-col">
					<h3 class="footer-heading">Quick Links</h3>
					<ul class="footer-links footer-links--diamond">
						<li><a href="#">Home</a></li>
						<li><a href="#">About CCR</a></li>
						<li><a href="#">Activities under CCR</a></li>
						<li><a href="#">Resource Centre</a></li>
						<li><a href="#">Knowledge Hub</a></li>
						<li><a href="#">Media Centre</a></li>
						<li><a href="#">Reach Us</a></li>
						<li><a href="#">Opportunities</a></li>
					</ul>
				</div>

				<!-- Important Links -->
				<div class="footer-col">
					<h3 class="footer-heading">Important Links</h3>
					<ul class="footer-links footer-links--arrow">
						<li><a href="#">MoU with UNICEF</a></li>
						<li><a href="#">Publications</a></li>
						<li><a href="#">Trainings &amp; Workshops</a></li>
						<li><a href="#">Resource Directory</a></li>
						<li><a href="#">Upcoming Events</a></li>
						<li><a href="#">Newsletter</a></li>
						<li><a href="#">Contact Us</a></li>
					</ul>
				</div>

			</div>
		</div>

		<!-- Footer Bottom Bar -->
		<div class="footer-bottom">
			<div class="container footer-bottom__inner">
				<p class="footer-bottom__copy">&copy; <?php echo date('Y'); ?> Centre for Child Rights. All rights reserved.</p>
				<div class="footer-bottom__links">
					<a href="#">Terms and Conditions</a>
					<span class="sep">|</span>
					<a href="#">Privacy Policy</a>
					<span class="sep">|</span>
					<a href="#">Disclaimer</a>
				</div>
				<div class="footer-bottom__social">
					<a href="https://x.com/nusrlranchi" target="_blank" aria-label="X (Twitter)">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
					</a>
					<a href="https://www.instagram.com/nusrlranchiofficial" target="_blank" aria-label="Instagram">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
					</a>
					<a href="https://www.linkedin.com/company/national-university-of-study-and-research-in-law-ranchi-official/" target="_blank" aria-label="LinkedIn">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
					</a>
					<a href="mailto:info@ccrnusrlranchi.edu.in" aria-label="Email">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
					</a>
				</div>
			</div>
		</div>

	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
