<?php
/**
 * Template part for displaying featured properties
 *
 * @package Estatein
 * @since 1.0.0
 */

// Get ACF fields for featured properties section
// Try both field names as user specified "featured" (may be incomplete)
$featured_properties_description = estatein_get_home_field( 'featured_properties_description', '' );
if ( empty( $featured_properties_description ) ) {
	// Try alternative field name
	$featured_properties_description = estatein_get_home_field( 'featured', '' );
}
// Only use default if both field names return empty
if ( empty( $featured_properties_description ) ) {
	$featured_properties_description = __( 'Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein. Click \'View Details\' for more information.', 'estatein' );
}
$featured_properties_url = estatein_get_home_field( 'featured_properties_url', get_post_type_archive_link( 'property' ) );

$properties_query = new WP_Query( array(
	'post_type'      => 'property',
	'posts_per_page' => 9,
	'post_status'    => 'publish',
) );
?>

<!-- Featured Properties Section - Property listings with slider -->
<section class="featured-properties" id="properties">
	<!-- Decorative background element -->
	<img
		src="<?php echo esc_url( estatein_asset_url( 'images/abstract-design.png' ) ); ?>"
		alt=""
		class="featured-properties__abstract"
		aria-hidden="true"
		loading="lazy" />

	<header class="featured-properties__header">
		<div class="featured-properties__content">
			<h2><?php esc_html_e( 'Featured Properties', 'estatein' ); ?></h2>
			<?php if ( $featured_properties_description ) : ?>
				<p>
					<?php echo esc_html( $featured_properties_description ); ?>
				</p>
			<?php endif; ?>
		</div>
		<?php if ( $featured_properties_url ) : ?>
			<div class="featured-properties__actions">
				<a href="<?php echo esc_url( $featured_properties_url ); ?>" class="btn btn--outline">
					<?php esc_html_e( 'View All Properties', 'estatein' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</header>
	
	<!-- Property Slider Container -->
	<?php if ( $properties_query->have_posts() ) : ?>
		<div class="property-slider">
			<div class="property-slider__track" id="propertySlider">
				<?php
				while ( $properties_query->have_posts() ) :
					$properties_query->the_post();
					get_template_part( 'template-parts/content', 'property' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
		
		<!-- Property Slider Pagination Controls -->
		<div class="property-pagination">
			<span class="pagination-text">
				<span id="currentPage">01</span> <?php esc_html_e( 'of', 'estatein' ); ?> <span id="totalPages">03</span>
			</span>
			<div class="pagination-controls">
				<!-- Previous Button -->
				<button
					class="pagination-btn pagination-btn--prev"
					aria-label="<?php esc_attr_e( 'Previous', 'estatein' ); ?>">
					<svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</button>
				<!-- Next Button -->
				<button
					class="pagination-btn pagination-btn--next"
					aria-label="<?php esc_attr_e( 'Next', 'estatein' ); ?>">
					<svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</button>
			</div>
		</div>
	<?php else : ?>
		<p class="no-properties">
			<?php esc_html_e( 'No properties found.', 'estatein' ); ?>
		</p>
	<?php endif; ?>
</section>
