<?php
/**
 * The main template file
 *
 * @package Estatein
 * @since 1.0.0
 */

get_header();
?>

<?php
// Hero Section
get_template_part( 'template-parts/hero', 'section' );
?>

    <!-- Feature Cards Section - Key service highlights -->
<section class="feature-row" id="features">
	<?php
	// Get ACF featured fields - Always show 4 items, use ACF data when available
	$featured_items = array();
	
	for ( $i = 1; $i <= 4; $i++ ) {
		$title = estatein_get_home_field( "featured_{$i}_title", '' );
		$image = estatein_get_home_image( "featured_{$i}_image", 'full', '' );
		$url = estatein_get_home_field( "featured_{$i}_url", '' );
		
		// Use ACF data if available, otherwise use fallback defaults
		$featured_items[] = array(
			'title' => $title ? $title : '',
			'image' => $image ? $image : estatein_asset_url( "images/icon-{$i}.png" ),
			'url'   => $url ? $url : '#',
			'has_acf_data' => ! empty( $title ) || ! empty( $image ),
		);
	}

	// Default titles if ACF titles are empty
	$default_titles = array(
		__( 'Find Your Dream Home', 'estatein' ),
		__( 'Unlock Property Value', 'estatein' ),
		__( 'Effortless Property Management', 'estatein' ),
		__( 'Smart Investments, Informed Decisions', 'estatein' ),
	);

	foreach ( $featured_items as $index => $feature ) :
		$image_url = $feature['image'];
		$title = $feature['title'] ? $feature['title'] : ( isset( $default_titles[ $index ] ) ? $default_titles[ $index ] : '' );
		$url = $feature['url'];
		?>
      <article class="feature-card">
			<?php if ( $url && $url !== '#' ) : ?>
				<a href="<?php echo esc_url( $url ); ?>" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; align-items: center; gap: 20px;">
			<?php endif; ?>
			<svg class="feature-card__arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M7 17L17 7M17 7H7M17 7V17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <img
				src="<?php echo esc_url( $image_url ); ?>"
				alt="<?php echo esc_attr( $title ); ?>"
          loading="lazy" />
			<?php if ( $title ) : ?>
				<p><?php echo esc_html( $title ); ?></p>
			<?php endif; ?>
			<?php if ( $url && $url !== '#' ) : ?>
				</a>
			<?php endif; ?>
      </article>
		<?php
	endforeach;
	?>
    </section>

<?php
// Featured Properties Section
get_template_part( 'template-parts/featured', 'properties' );
?>

<?php
// Get CTA fields from ACF - Use empty defaults so ACF data always takes priority
$cta_title = estatein_get_home_field( 'cta_title', '' );
$cta_description = estatein_get_home_field( 'cta_description', '' );
$cta_url = estatein_get_home_field( 'cta_url', '' );
$cta_background = estatein_get_home_image( 'cta_background', 'full', '' );

// Fallback defaults only if ACF fields are completely empty
if ( empty( $cta_title ) ) {
	$cta_title = __( 'Start Your Real Estate Journey Today', 'estatein' );
}
if ( empty( $cta_description ) ) {
	$cta_description = __( 'Your dream property is just a click away. Whether you\'re looking for a new home, a strategic investment, or expert real estate advice, Estatein is here to assist you every step of the way. Take the first step towards your real estate goals and explore our available properties or get in touch with our team for personalized assistance.', 'estatein' );
}
if ( empty( $cta_url ) ) {
	$cta_url = get_post_type_archive_link( 'property' );
}
if ( empty( $cta_background ) ) {
	$cta_background = estatein_asset_url( 'images/start-journey-bg.png' );
}
?>
    <!-- Call-to-Action Section - Final conversion point -->
<section class="cta-section"<?php if ( $cta_background ) : ?> style="background-image: url('<?php echo esc_url( $cta_background ); ?>');"<?php endif; ?>>
      <div class="container">
        <!-- Decorative background element -->
        <img
			src="<?php echo esc_url( estatein_asset_url( 'images/abstract-design.png' ) ); ?>"
          alt=""
          class="featured-properties__abstract"
          aria-hidden="true"
          loading="lazy" />
        <div class="cta-section__inner">
          <!-- CTA Content -->
          <div class="cta-section__content">
				<?php if ( $cta_title ) : ?>
            <h2 class="cta-section__heading">
						<?php echo esc_html( $cta_title ); ?>
            </h2>
				<?php endif; ?>
				<?php if ( $cta_description ) : ?>
            <p class="cta-section__description">
						<?php echo esc_html( $cta_description ); ?>
            </p>
				<?php endif; ?>
          </div>
          <!-- CTA Action Button -->
			<?php if ( $cta_url ) : ?>
          <div class="cta-section__action">
					<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--accent">
						<?php esc_html_e( 'Explore Properties', 'estatein' ); ?>
					</a>
          </div>
			<?php endif; ?>
        </div>
      </div>
    </section>

<?php
get_footer();
