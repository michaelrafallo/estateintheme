<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Estatein
 * @since 1.0.0
 */

get_header();
?>

<div class="container">
	<section class="error-404 not-found">
		<header class="page-header">
			<h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'estatein' ); ?></h1>
		</header>

		<div class="page-content">
			<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'estatein' ); ?></p>

			<?php get_search_form(); ?>

			<div class="error-404-actions">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
					<?php esc_html_e( 'Go to Homepage', 'estatein' ); ?>
				</a>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>" class="btn btn--accent">
					<?php esc_html_e( 'Browse Properties', 'estatein' ); ?>
				</a>
			</div>
		</div>
	</section>
</div>

<?php
get_footer();
