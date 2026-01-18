<?php
/**
 * Template part for displaying posts
 *
 * @package Estatein
 * @since 1.0.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php
		if ( is_singular() ) :
			the_title( '<h1 class="entry-title">', '</h1>' );
		else :
			the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' );
		endif;
		?>

		<div class="entry-meta">
			<span class="posted-on">
				<?php echo esc_html( get_the_date() ); ?>
			</span>
			<span class="byline">
				<?php esc_html_e( 'by', 'estatein' ); ?> <?php the_author(); ?>
			</span>
		</div>
	</header>

	<?php if ( has_post_thumbnail() && ! is_singular() ) : ?>
		<div class="post-thumbnail">
			<a href="<?php the_permalink(); ?>">
				<?php the_post_thumbnail( 'large' ); ?>
			</a>
		</div>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		if ( is_singular() ) {
			the_content();
		} else {
			the_excerpt();
		}

		if ( is_singular() ) {
			wp_link_pages( array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'estatein' ),
				'after'  => '</div>',
			) );
		}
		?>
	</div>

	<?php if ( ! is_singular() ) : ?>
		<footer class="entry-footer">
			<a href="<?php the_permalink(); ?>" class="btn btn--accent">
				<?php esc_html_e( 'Read More', 'estatein' ); ?>
			</a>
		</footer>
	<?php endif; ?>
</article>
