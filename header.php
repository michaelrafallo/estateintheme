<?php
/**
 * The header for our theme
 *
 * @package Estatein
 * @since 1.0.0
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Main Site Container -->
<div class="site-shell">
	<?php
	// Announcement Bar - Dismissible promotional message
	$announcement_text = estatein_get_home_field( 'announcement', '' );
	$announcement_link = estatein_get_home_field( 'announcement_url', '' );
	$announcement_link_text = __( 'Learn More', 'estatein' );
	
	// Only show announcement if ACF field has value
	if ( $announcement_text ) :
	?>
	<div class="announcement" role="status">
		<span>
			<?php echo esc_html( $announcement_text ); ?>
			<?php if ( $announcement_link ) : ?>
				<a class="announcement__link" href="<?php echo esc_url( $announcement_link ); ?>">
					<?php echo esc_html( $announcement_link_text ); ?>
				</a>
			<?php endif; ?>
		</span>
		<button
			type="button"
			class="announcement__close"
			aria-label="<?php esc_attr_e( 'Close announcement', 'estatein' ); ?>">
			×
		</button>
	</div>
	<?php endif; ?>
	
	<!-- Site Header / Navigation -->
	<header class="site-header" role="banner">
		<div class="site-header__inner container">
			<!-- Logo -->
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" rel="home">
					<img
						src="<?php echo esc_url( estatein_asset_url( 'images/logo.png' ) ); ?>"
						alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
						class="logo__image"
						width="150"
						height="35"
						fetchpriority="high" />
				</a>
				<?php
			}
			?>
			
			<!-- Primary Navigation -->
			<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'estatein' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( array(
						'theme_location'  => 'primary',
						'menu_id'         => 'primary-menu',
						'menu_class'      => 'primary-menu',
						'container'       => false,
						'fallback_cb'     => false,
						'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
						'depth'           => 2,
					) );
				} else {
					estatein_fallback_menu();
				}
				?>
			</nav>
			
			<!-- Contact Button -->
			<a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>" class="btn btn--primary">
				<?php esc_html_e( 'Contact Us', 'estatein' ); ?>
			</a>
			
			<!-- Mobile Menu Toggle (Hamburger) -->
			<button
				type="button"
				class="menu-toggle"
				aria-label="<?php esc_attr_e( 'Toggle menu', 'estatein' ); ?>"
				aria-expanded="false">
				<span class="menu-toggle__line"></span>
				<span class="menu-toggle__line"></span>
				<span class="menu-toggle__line"></span>
			</button>
		</div>
	</header>

	<!-- Main Content Area -->
	<main class="site-content" id="main" role="main">
