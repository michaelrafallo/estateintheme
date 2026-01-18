<?php
/**
 * The template for displaying all single posts
 *
 * @package Estatein
 * @since 1.0.0
 */

get_header();
?>

<div class="container">
	<div class="content-area">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					
					<div class="entry-meta">
						<span class="posted-on">
							<?php echo esc_html( get_the_date() ); ?>
						</span>
						<?php if ( get_post_type() === 'property' ) : ?>
							<?php
							$price = get_post_meta( get_the_ID(), '_property_price', true );
							if ( $price ) :
								?>
								<span class="property-price">
									<?php echo esc_html( '$' . number_format( floatval( $price ) ) ); ?>
								</span>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="post-thumbnail">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content">
					<?php
					the_content();

					wp_link_pages( array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'estatein' ),
						'after'  => '</div>',
					) );
					?>
				</div>

				<footer class="entry-footer">
					<?php
					$categories = get_the_category();
					if ( $categories ) :
						?>
						<div class="cat-links">
							<?php esc_html_e( 'Categories:', 'estatein' ); ?>
							<?php the_category( ', ' ); ?>
						</div>
					<?php endif; ?>

					<?php
					$tags = get_the_tags();
					if ( $tags ) :
						?>
						<div class="tags-links">
							<?php the_tags( '', ', ', '' ); ?>
						</div>
					<?php endif; ?>
				</footer>
			</article>

			<?php
			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
		endwhile;
		?>
	</div>
</div>

<?php
get_footer();
