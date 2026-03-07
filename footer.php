	</main><!-- #main-content -->

	<footer id="colophon" class="site-footer" role="contentinfo">
		<div class="container">

			<div class="footer-inner">

				<!-- Brand column -->
				<div class="footer-brand">
					<p class="site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<?php bloginfo( 'name' ); ?>
						</a>
					</p>
					<p class="footer-desc">
						<?php esc_html_e( 'Exploring the frontiers of artificial intelligence and emerging technology. Bold ideas, honest analysis.', 'neonpulse-child' ); ?>
					</p>
				</div>

				<!-- Quick links -->
				<div class="footer-col">
					<h3 class="footer-heading"><?php esc_html_e( 'Explore', 'neonpulse-child' ); ?></h3>
					<ul class="footer-links" role="list">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'neonpulse-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Blog', 'neonpulse-child' ); ?></a></li>
						<?php
						$about_page = get_page_by_path( 'about' );
						if ( $about_page ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $about_page->ID ) ); ?>"><?php esc_html_e( 'About', 'neonpulse-child' ); ?></a></li>
						<?php endif;
						$contact_page = get_page_by_path( 'contact' );
						if ( $contact_page ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $contact_page->ID ) ); ?>"><?php esc_html_e( 'Contact', 'neonpulse-child' ); ?></a></li>
						<?php endif; ?>
					</ul>
				</div>

				<!-- Topics -->
				<div class="footer-col">
					<h3 class="footer-heading"><?php esc_html_e( 'Topics', 'neonpulse-child' ); ?></h3>
					<ul class="footer-links" role="list">
						<li><a href="<?php echo esc_url( get_category_link( get_cat_ID( 'Artificial Intelligence' ) ) ); ?>"><?php esc_html_e( 'Artificial Intelligence', 'neonpulse-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( get_category_link( get_cat_ID( 'Machine Learning' ) ) ); ?>"><?php esc_html_e( 'Machine Learning', 'neonpulse-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( get_category_link( get_cat_ID( 'Tech News' ) ) ); ?>"><?php esc_html_e( 'Tech News', 'neonpulse-child' ); ?></a></li>
					</ul>
				</div>

			</div><!-- .footer-inner -->

			<div class="footer-bottom">
				<p>
					&copy; <span class="footer-year"></span>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php bloginfo( 'name' ); ?>
					</a>.
					<?php esc_html_e( 'All rights reserved.', 'neonpulse-child' ); ?>
				</p>
				<p>
					<?php
					printf(
						/* translators: %s: WordPress link */
						esc_html__( 'Powered by %s', 'neonpulse-child' ),
						'<a href="https://wordpress.org" rel="nofollow noopener noreferrer" target="_blank">WordPress</a>'
					);
					?>
				</p>
			</div>

		</div><!-- .container -->
	</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
