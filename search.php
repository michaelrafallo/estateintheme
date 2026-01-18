<?php
/**
 * The template for displaying search results pages
 *
 * @package Estatein
 * @since 1.0.0
 */

get_header();
?>

<div class="container">
	<header class="page-header">
		<h1 class="page-title">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Search Results for: %s', 'estatein' ),
				'<span>' . get_search_query() . '</span>'
			);
			?>
		</h1>
	</header>

	<div class="search-results">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'search' );
			endwhile;

			the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => esc_html__( 'Previous', 'estatein' ),
				'next_text' => esc_html__( 'Next', 'estatein' ),
			) );
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'estatein' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
