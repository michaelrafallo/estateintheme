<?php
/**
 * The template for displaying archive pages
 *
 * @package Estatein
 * @since 1.0.0
 */

get_header();
?>

<div class="container">
	<header class="page-header">
		<?php
		the_archive_title( '<h1 class="page-title">', '</h1>' );
		the_archive_description( '<div class="archive-description">', '</div>' );
		?>
	</header>

	<div class="archive-content">
		<?php if ( have_posts() ) : ?>
			<div class="property-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					
					if ( get_post_type() === 'property' ) {
						get_template_part( 'template-parts/content', 'property' );
					} else {
						get_template_part( 'template-parts/content', get_post_type() );
					}
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => esc_html__( 'Previous', 'estatein' ),
				'next_text' => esc_html__( 'Next', 'estatein' ),
			) );
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'No posts found.', 'estatein' ); ?></p>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
