<?php
/**
 * Template Name: About Page
 * Template Post Type: page
 *
 * @package NeonPulse_Child
 */

get_header();
?>

<div class="container">

	<!-- ── About Hero ──────────────────────────────────────────────── -->
	<section class="about-hero" aria-labelledby="about-heading">

		<div class="about-text reveal">
			<p class="about-label"><?php esc_html_e( '// Who we are', 'neonpulse-child' ); ?></p>

			<h1 id="about-heading" class="about-title">
				<?php the_title(); ?>
			</h1>

			<div class="about-content">
				<?php the_content(); ?>
			</div>

			<div class="stats-row" role="list">
				<div class="stat-item" role="listitem">
					<span class="stat-number" aria-label="<?php esc_attr_e( '50 plus articles published', 'neonpulse-child' ); ?>">50+</span>
					<span class="stat-label"><?php esc_html_e( 'Articles', 'neonpulse-child' ); ?></span>
				</div>
				<div class="stat-item" role="listitem">
					<span class="stat-number" aria-label="<?php esc_attr_e( '10K plus monthly readers', 'neonpulse-child' ); ?>">10K+</span>
					<span class="stat-label"><?php esc_html_e( 'Readers / mo', 'neonpulse-child' ); ?></span>
				</div>
				<div class="stat-item" role="listitem">
					<span class="stat-number">2024</span>
					<span class="stat-label"><?php esc_html_e( 'Founded', 'neonpulse-child' ); ?></span>
				</div>
			</div>
		</div>

		<!-- ── Embedded YouTube Video ──────────────────────────────── -->
		<div class="about-video reveal" style="animation-delay: 0.2s;">
			<h2 style="font-size:1.1rem; letter-spacing:0.15em; text-transform:uppercase; font-family: var(--font-mono); color: var(--clr-secondary); margin-bottom: var(--space-sm);">
				<?php esc_html_e( 'Watch: Our Story', 'neonpulse-child' ); ?>
			</h2>

			<!-- Accessible responsive YouTube embed -->
			<div class="video-wrapper">
				<iframe
					src="https://www.youtube.com/embed/ukzFI9rgwfU?rel=0&modestbranding=1"
					title="<?php esc_attr_e( 'NeonPulse — Our Story: AI and Technology explained (YouTube video)', 'neonpulse-child' ); ?>"
					allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
					allowfullscreen
					loading="lazy"
				></iframe>
			</div>
			<!-- ukzFI9rgwfU = "The Age of AI" documentary (YouTube Originals) — replace with your own video ID -->

			<p style="font-size:0.8rem; color: var(--clr-muted); margin-top: 0.75rem; font-family: var(--font-mono);">
				<?php esc_html_e( '▶ Replace the video ID in page-about.php or via the YouTube block in the editor.', 'neonpulse-child' ); ?>
			</p>
		</div>

	</section><!-- .about-hero -->

	<hr class="divider" />

	<!-- ── Mission ─────────────────────────────────────────────────── -->
	<section class="about-mission reveal" aria-labelledby="mission-heading" style="max-width:720px; margin: 0 auto var(--space-lg);">
		<h2 id="mission-heading" style="font-size:clamp(1.5rem,3vw,2.5rem);">
			<?php esc_html_e( 'Our Mission', 'neonpulse-child' ); ?>
		</h2>
		<p><?php esc_html_e( 'We cut through the hype to deliver clear, honest coverage of artificial intelligence and emerging technology. No buzzwords. No fluff. Just rigorous analysis and bold ideas that help you navigate the future.', 'neonpulse-child' ); ?></p>
		<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="btn btn-primary">
			<?php esc_html_e( 'Read the Blog', 'neonpulse-child' ); ?>
		</a>
	</section>

</div><!-- .container -->

<?php get_footer(); ?>
