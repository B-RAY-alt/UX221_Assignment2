<?php
/**
 * Main blog index / archive template
 *
 * @package NeonPulse_Child
 */

get_header();
?>

<div class="container">

	<?php if ( is_home() && ! is_front_page() ) : ?>
		<header class="entry-header" style="text-align:left; padding-bottom: var(--space-md);">
			<h1 class="entry-title"><?php esc_html_e( 'Latest Posts', 'neonpulse-child' ); ?></h1>
		</header>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>

		<div class="posts-grid" role="list">
			<?php while ( have_posts() ) : the_post(); ?>
				<article
					id="post-<?php the_ID(); ?>"
					<?php post_class( 'post-card reveal' ); ?>
					role="listitem"
				>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="post-card__image">
							<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
								<?php
								the_post_thumbnail( 'neonpulse-card', array(
									'alt' => '',
								) );
								?>
							</a>
						</div>
					<?php endif; ?>

					<div class="post-card__body">

						<?php $cats = get_the_category(); if ( $cats ) : ?>
							<p class="post-card__category" aria-label="<?php esc_attr_e( 'Category', 'neonpulse-child' ); ?>">
								<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>">
									<?php echo esc_html( $cats[0]->name ); ?>
								</a>
							</p>
						<?php endif; ?>

						<h2 class="post-card__title">
							<a href="<?php the_permalink(); ?>">
								<?php the_title(); ?>
							</a>
						</h2>

						<div class="post-card__excerpt">
							<?php the_excerpt(); ?>
						</div>

						<div class="post-card__meta">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
							<span aria-hidden="true">&bull;</span>
							<span><?php echo esc_html( get_the_author() ); ?></span>
						</div>

					</div><!-- .post-card__body -->
				</article>
			<?php endwhile; ?>
		</div><!-- .posts-grid -->

		<?php
		the_posts_pagination( array(
			'mid_size'  => 2,
			'prev_text' => '&larr; ' . esc_html__( 'Older posts', 'neonpulse-child' ),
			'next_text' => esc_html__( 'Newer posts', 'neonpulse-child' ) . ' &rarr;',
		) );
		?>

	<?php else : ?>

		<section class="no-results">
			<h2><?php esc_html_e( 'Nothing found', 'neonpulse-child' ); ?></h2>
			<p><?php esc_html_e( 'No posts match your query. Try searching below.', 'neonpulse-child' ); ?></p>
			<?php get_search_form(); ?>
		</section>

	<?php endif; ?>

</div><!-- .container -->

<?php get_footer(); ?>
