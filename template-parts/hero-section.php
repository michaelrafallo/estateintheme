<?php
/**
 * Template part for displaying hero section
 *
 * @package Estatein
 * @since 1.0.0
 */

// Get ACF fields from home - Use empty defaults so ACF data always takes priority
$hero_title = estatein_get_home_field( 'hero_title', '' );
$hero_description = estatein_get_home_field( 'hero_description', '' );
$learn_more_url = estatein_get_home_field( 'learn_more_url', '' );
$browse_properties_url = estatein_get_home_field( 'browse_properties_url', '' );
$happy_customers = estatein_get_home_field( 'happy_customers', '' );
$properties_for_clients = estatein_get_home_field( 'properties_for_clients', '' );
$years_of_experience = estatein_get_home_field( 'years_of_experience', '' );
$hero_badge = estatein_get_home_image( 'hero_badge', 'full', '' );
$hero_featured_image = estatein_get_home_image( 'hero_featured_image', 'full', '' );

// Fallback defaults only if ACF fields are completely empty
if ( empty( $hero_title ) ) {
	$hero_title = __( 'Discover Your Dream Property with Estatein', 'estatein' );
}
if ( empty( $hero_description ) ) {
	$hero_description = __( 'Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.', 'estatein' );
}
if ( empty( $browse_properties_url ) ) {
	$browse_properties_url = get_post_type_archive_link( 'property' );
}
if ( empty( $hero_badge ) ) {
	$hero_badge = estatein_asset_url( 'images/hero-badge.png' );
}
if ( empty( $hero_featured_image ) ) {
	$hero_featured_image = estatein_asset_url( 'images/building.JPG' );
}
?>
<!-- Hero Section - Main landing area with headline and stats -->
<section class="hero">
	<div class="hero__inner container">
		<!-- Hero Content / Copy -->
		<div class="hero__copy">
			<h1><?php echo esc_html( $hero_title ); ?></h1>
			<p class="hero__lede">
				<?php echo esc_html( $hero_description ); ?>
			</p>
			
			<!-- Call-to-Action Buttons -->
			<div class="hero__actions">
				<?php if ( $learn_more_url ) : ?>
					<a href="<?php echo esc_url( $learn_more_url ); ?>" class="btn btn--outline">
						<?php esc_html_e( 'Learn More', 'estatein' ); ?>
					</a>
				<?php endif; ?>
				<?php if ( $browse_properties_url ) : ?>
					<a href="<?php echo esc_url( $browse_properties_url ); ?>" class="btn btn--accent">
						<?php esc_html_e( 'Browse Properties', 'estatein' ); ?>
					</a>
				<?php endif; ?>
			</div>
			
			<!-- Animated Statistics Counter -->
			<?php if ( $happy_customers || $properties_for_clients || $years_of_experience ) : ?>
				<div class="hero__stats">
					<?php if ( $happy_customers && is_numeric( $happy_customers ) ) : ?>
						<div>
							<strong data-target="<?php echo esc_attr( intval( $happy_customers ) ); ?>" data-suffix="+">0+</strong>
							<span><?php esc_html_e( 'Happy Customers', 'estatein' ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( $properties_for_clients && is_numeric( $properties_for_clients ) ) : ?>
						<div>
							<strong data-target="<?php echo esc_attr( intval( $properties_for_clients ) ); ?>" data-suffix="+" data-format="k">0+</strong>
							<span><?php esc_html_e( 'Properties For Clients', 'estatein' ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( $years_of_experience && is_numeric( $years_of_experience ) ) : ?>
						<div>
							<strong data-target="<?php echo esc_attr( intval( $years_of_experience ) ); ?>" data-suffix="+">0+</strong>
							<span><?php esc_html_e( 'Years of Experience', 'estatein' ); ?></span>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
		
		<!-- Hero Visual / Image Section -->
		<div class="hero__visual">
			<div class="hero__outline">
				<!-- Animated Badge (rotates continuously) -->
				<?php if ( $hero_badge ) : ?>
					<div class="hero__badge" aria-hidden="true">
						<img
							src="<?php echo esc_url( $hero_badge ); ?>"
							alt="<?php esc_attr_e( 'Estatein verified badge', 'estatein' ); ?>"
							loading="lazy"
							width="120"
							height="120" />
					</div>
				<?php endif; ?>
				<!-- Hero Background Image -->
				<?php if ( $hero_featured_image ) : ?>
					<div
						class="hero__image"
						aria-hidden="true"
						style="background-image: url('<?php echo esc_url( $hero_featured_image ); ?>')"
						role="img"
						aria-label="<?php esc_attr_e( 'Modern luxury building property', 'estatein' ); ?>"></div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
