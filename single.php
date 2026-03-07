<?php
/**
 * Single post template
 *
 * @package NeonPulse_Child
 */

get_header();
?>

<div class="container">
	<?php while ( have_posts() ) : the_post(); ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

			<header class="entry-header">
				<?php $cats = get_the_category(); if ( $cats ) : ?>
					<p class="entry-category">
						<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>">
							<?php echo esc_html( $cats[0]->name ); ?>
						</a>
					</p>
				<?php endif; ?>

				<h1 class="entry-title"><?php the_title(); ?></h1>

				<div class="entry-meta">
					<span class="byline">
						<?php
						printf(
							/* translators: %s: author name */
							esc_html__( 'By %s', 'neonpulse-child' ),
							'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
						);
						?>
					</span>
					<span aria-hidden="true">&bull;</span>
					<time class="published" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
						<?php echo esc_html( get_the_date() ); ?>
					</time>
					<span aria-hidden="true">&bull;</span>
					<span><?php echo esc_html( get_the_modified_date() ); ?></span>
				</div>
			</header><!-- .entry-header -->

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="entry-featured-image">
					<?php
					the_post_thumbnail( 'full', array(
						'alt' => get_the_title(),
					) );
					?>
				</div>
			<?php endif; ?>

			<div class="entry-content">
				<?php
				the_content(
					sprintf(
						wp_kses(
							/* translators: %s: post title */
							__( 'Continue reading<span class="sr-only"> "%s"</span>', 'neonpulse-child' ),
							array( 'span' => array( 'class' => array() ) )
						),
						wp_kses_post( get_the_title() )
					)
				);
				?>
				<?php
				wp_link_pages( array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'neonpulse-child' ),
					'after'  => '</div>',
				) );
				?>
			</div><!-- .entry-content -->

			<footer class="entry-footer">
				<?php
				$tags = get_the_tags();
				if ( $tags ) :
					echo '<div class="entry-tags" style="margin-top: var(--space-md);">';
					foreach ( $tags as $tag ) {
						echo '<a href="' . esc_url( get_tag_link( $tag->term_id ) ) . '" class="tag-badge" rel="tag">' . esc_html( $tag->name ) . '</a> ';
					}
					echo '</div>';
				endif;
				?>
			</footer>

		</article><!-- #post-<?php the_ID(); ?> -->

		<hr class="divider" />

		<?php
		the_post_navigation( array(
			'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous', 'neonpulse-child' ) . '</span><span class="nav-title">%title</span>',
			'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next', 'neonpulse-child' ) . '</span><span class="nav-title">%title</span>',
		) );
		?>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<?php comments_template(); ?>
		<?php endif; ?>

	<?php endwhile; ?>
</div><!-- .container -->

<?php get_footer(); ?>
