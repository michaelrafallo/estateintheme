<?php
/**
 * Template part for displaying property cards
 *
 * @package Estatein
 * @since 1.0.0
 */
?>

<article class="property-card" id="post-<?php the_ID(); ?>">
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>">
			<?php the_post_thumbnail( 'large', array( 'class' => 'property-card__image', 'loading' => 'lazy' ) ); ?>
		</a>
	<?php else : ?>
		<img
			src="<?php echo esc_url( estatein_asset_url( 'images/building.JPG' ) ); ?>"
			alt="<?php echo esc_attr( get_the_title() ); ?>"
			class="property-card__image"
			loading="lazy" />
	<?php endif; ?>
	
	<div class="property-card__body">
		<h3>
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<p class="property-card__description">
			<?php 
			// Display description from excerpt or content
			$description = get_the_excerpt();
			if ( empty( $description ) ) {
				$description = wp_trim_words( get_the_content(), 20 );
			}
			echo esc_html( wp_trim_words( $description, 20 ) ); 
			?>
		</p>
		
		<?php
		// Get ACF fields for property details
		$bedroom = function_exists( 'get_field' ) ? get_field( 'bedroom' ) : '';
		$bathroom = function_exists( 'get_field' ) ? get_field( 'bathroom' ) : '';
		$type = function_exists( 'get_field' ) ? get_field( 'type' ) : '';
		?>
		
		<?php if ( $bedroom || $bathroom || $type ) : ?>
			<div class="property-card__features">
				<?php if ( $bedroom ) : ?>
					<span class="property-feature"><?php echo esc_html( $bedroom ); ?> <?php esc_html_e( 'Bedroom', 'estatein' ); ?></span>
				<?php endif; ?>
				<?php if ( $bathroom ) : ?>
					<span class="property-feature"><?php echo esc_html( $bathroom ); ?> <?php esc_html_e( 'Bathroom', 'estatein' ); ?></span>
				<?php endif; ?>
				<?php if ( $type ) : ?>
					<span class="property-feature"><?php echo esc_html( $type ); ?></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		
		<div class="property-card__footer">
			<?php
			// Get price from ACF field
			$price = function_exists( 'get_field' ) ? get_field( 'price' ) : '';
			?>
			<?php if ( $price ) : ?>
				<div class="property-card__price">
					<span><?php esc_html_e( 'Price', 'estatein' ); ?></span>
					<span class="property-card__price-value">
						<?php 
						// Format price - check if it's already formatted or numeric
						if ( is_numeric( $price ) ) {
							echo esc_html( '$' . number_format( floatval( $price ) ) );
						} else {
							echo esc_html( $price );
						}
						?>
					</span>
				</div>
			<?php endif; ?>
			<a href="<?php the_permalink(); ?>" class="btn btn--accent">
				<?php esc_html_e( 'View Property Details', 'estatein' ); ?>
			</a>
		</div>
	</div>
</article>
