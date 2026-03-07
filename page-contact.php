<?php
/**
 * Template Name: Contact Page
 * Template Post Type: page
 *
 * @package NeonPulse_Child
 */

get_header();
?>

<div class="container">

	<header class="entry-header reveal" style="text-align:left;">
		<p class="about-label"><?php esc_html_e( '// Get in touch', 'neonpulse-child' ); ?></p>
		<h1 id="contact-heading" class="about-title"><?php the_title(); ?></h1>
		<p style="color: var(--clr-muted); max-width:520px;">
			<?php esc_html_e( 'Have a story tip, press enquiry, or collaboration idea? Drop us a line — we read every message.', 'neonpulse-child' ); ?>
		</p>
	</header>

	<div class="contact-grid">

		<!-- ── Left: Info + Map ──────────────────────────────────────── -->
		<div>
			<div class="contact-info reveal" style="margin-bottom: var(--space-md);">
				<h2 style="font-size:1.5rem;"><?php esc_html_e( 'Contact Details', 'neonpulse-child' ); ?></h2>

				<div class="contact-detail">
					<div class="contact-icon" aria-hidden="true">📍</div>
					<div>
						<strong style="display:block; color: var(--clr-text);"><?php esc_html_e( 'Address', 'neonpulse-child' ); ?></strong>
						<span style="color: var(--clr-muted);">
							<?php esc_html_e( '123 Tech Street, Innovation District', 'neonpulse-child' ); ?><br>
							<?php esc_html_e( 'Toronto, ON M5H 2N2, Canada', 'neonpulse-child' ); ?>
						</span>
					</div>
				</div>

				<div class="contact-detail">
					<div class="contact-icon" aria-hidden="true">✉️</div>
					<div>
						<strong style="display:block; color: var(--clr-text);"><?php esc_html_e( 'Email', 'neonpulse-child' ); ?></strong>
						<a href="mailto:hello@neonpulse.blog" style="color: var(--clr-secondary);">hello@neonpulse.blog</a>
					</div>
				</div>

				<div class="contact-detail">
					<div class="contact-icon" aria-hidden="true">🕐</div>
					<div>
						<strong style="display:block; color: var(--clr-text);"><?php esc_html_e( 'Response Time', 'neonpulse-child' ); ?></strong>
						<span style="color: var(--clr-muted);"><?php esc_html_e( 'Usually within 24–48 hours', 'neonpulse-child' ); ?></span>
					</div>
				</div>
			</div>

			<!-- ── Google Map Embed ─────────────────────────────────── -->
			<div class="map-wrapper reveal" style="animation-delay:0.15s;">
				<!--
				  To use your own location:
				  1. Go to maps.google.com
				  2. Find your location → Share → Embed a map
				  3. Copy the <iframe> src value and paste it below
				  4. Replace the src attribute only — keep all accessibility attrs
				-->
				<iframe
					src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2886.7048278967235!2d-79.38288312388278!3d43.6534817711218!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x882b34d68bf33a9b%3A0x15edd8c4de1c7581!2sToronto%2C%20ON%2C%20Canada!5e0!3m2!1sen!2sca!4v1700000000000!5m2!1sen!2sca"
					title="<?php esc_attr_e( 'Map showing our office location in Toronto, Ontario, Canada', 'neonpulse-child' ); ?>"
					loading="lazy"
					referrerpolicy="no-referrer-when-downgrade"
					aria-label="<?php esc_attr_e( 'Google Map of our location', 'neonpulse-child' ); ?>"
				></iframe>
			</div>

		</div>

		<!-- ── Right: Contact Form ───────────────────────────────────── -->
		<div class="reveal" style="animation-delay:0.2s;">
			<div class="contact-form" role="region" aria-labelledby="form-heading">
				<h2 id="form-heading" style="font-size:1.5rem; margin-bottom: var(--space-md);">
					<?php esc_html_e( 'Send a Message', 'neonpulse-child' ); ?>
				</h2>

				<!--
				  ★ IMPORTANT: This is a semantic HTML form for display.
				  ★ For production, install a plugin like WPForms, Contact Form 7,
				    or Gravity Forms to handle submissions, CSRF, and spam.
				-->
				<form
					method="post"
					action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
					novalidate
					aria-label="<?php esc_attr_e( 'Contact form', 'neonpulse-child' ); ?>"
				>
					<?php wp_nonce_field( 'neonpulse_contact', 'neonpulse_nonce' ); ?>
					<input type="hidden" name="action" value="neonpulse_contact_form">

					<div>
						<label for="contact-name"><?php esc_html_e( 'Your Name', 'neonpulse-child' ); ?> <span aria-label="required" style="color:var(--clr-primary);">*</span></label>
						<input
							type="text"
							id="contact-name"
							name="contact_name"
							autocomplete="name"
							required
							aria-required="true"
							placeholder="<?php esc_attr_e( 'Jane Smith', 'neonpulse-child' ); ?>"
						>
					</div>

					<div>
						<label for="contact-email"><?php esc_html_e( 'Email Address', 'neonpulse-child' ); ?> <span aria-label="required" style="color:var(--clr-primary);">*</span></label>
						<input
							type="email"
							id="contact-email"
							name="contact_email"
							autocomplete="email"
							required
							aria-required="true"
							placeholder="jane@example.com"
						>
					</div>

					<div>
						<label for="contact-subject"><?php esc_html_e( 'Subject', 'neonpulse-child' ); ?></label>
						<input
							type="text"
							id="contact-subject"
							name="contact_subject"
							placeholder="<?php esc_attr_e( 'Story tip / Collaboration / Other', 'neonpulse-child' ); ?>"
						>
					</div>

					<div>
						<label for="contact-message"><?php esc_html_e( 'Message', 'neonpulse-child' ); ?> <span aria-label="required" style="color:var(--clr-primary);">*</span></label>
						<textarea
							id="contact-message"
							name="contact_message"
							required
							aria-required="true"
							placeholder="<?php esc_attr_e( 'Tell us what\'s on your mind…', 'neonpulse-child' ); ?>"
						></textarea>
					</div>

					<button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
						<?php esc_html_e( 'Send Message', 'neonpulse-child' ); ?>
					</button>

				</form>
			</div>
		</div>

	</div><!-- .contact-grid -->

</div><!-- .container -->

<?php get_footer(); ?>
