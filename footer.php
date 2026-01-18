<?php
/**
 * The footer template file
 *
 * @package Estatein
 * @since 1.0.0
 */
?>
      </main>
    </div>

    <!-- Site Footer -->
<footer class="site-footer" role="contentinfo">
      <div class="container">
        <div class="footer__upper">
          <!-- Footer Brand Section -->
          <div class="footer__brand">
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
            
            <!-- Newsletter Subscription Form -->
            <div class="footer__newsletter">
					<form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="POST" class="newsletter-form">
						<?php wp_nonce_field( 'estatein_newsletter', 'estatein_newsletter_nonce' ); ?>
                <div class="newsletter__input-wrapper">
							<svg class="newsletter__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <polyline points="22,6 12,13 2,6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <input
                    type="email"
                    class="newsletter__input"
								name="newsletter_email"
								placeholder="<?php esc_attr_e( 'Enter Your Email', 'estatein' ); ?>"
								required
								aria-label="<?php esc_attr_e( 'Email address', 'estatein' ); ?>" />
							<button class="newsletter__submit" type="submit" aria-label="<?php esc_attr_e( 'Subscribe', 'estatein' ); ?>">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M22 2L11 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      <path d="M22 2l-7 20-4-9-9-4 20-7z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </button>
                </div>
              </form>
            </div>
          </div>
          
          <!-- Footer Navigation Links -->
          <div class="footer__nav">
				<?php
				// Footer menu with parent/child support or default links
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => '',
						'items_wrap'     => '%3$s',
						'depth'          => 2,
						'walker'         => new Estatein_Walker_Footer_Nav(),
					) );
				} else {
					// Default footer links
					?>
            <!-- Home Links Column -->
            <div class="footer__nav-column">
						<h3 class="footer__nav-heading"><?php esc_html_e( 'Home', 'estatein' ); ?></h3>
              <ul class="footer__nav-list">
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Hero Section', 'estatein' ); ?></a></li>
							<li><a href="#features"><?php esc_html_e( 'Features', 'estatein' ); ?></a></li>
							<li><a href="#properties"><?php esc_html_e( 'Properties', 'estatein' ); ?></a></li>
							<li><a href="#testimonials"><?php esc_html_e( 'Testimonials', 'estatein' ); ?></a></li>
							<li><a href="#faqs"><?php esc_html_e( 'FAQ\'s', 'estatein' ); ?></a></li>
              </ul>
            </div>
            
            <!-- About Us Links Column -->
            <div class="footer__nav-column">
						<h3 class="footer__nav-heading"><?php esc_html_e( 'About Us', 'estatein' ); ?></h3>
              <ul class="footer__nav-list">
							<li><a href="#our-story"><?php esc_html_e( 'Our Story', 'estatein' ); ?></a></li>
							<li><a href="#our-works"><?php esc_html_e( 'Our Works', 'estatein' ); ?></a></li>
							<li><a href="#how-it-works"><?php esc_html_e( 'How It Works', 'estatein' ); ?></a></li>
							<li><a href="#our-team"><?php esc_html_e( 'Our Team', 'estatein' ); ?></a></li>
							<li><a href="#our-clients"><?php esc_html_e( 'Our Clients', 'estatein' ); ?></a></li>
              </ul>
            </div>
            
            <!-- Properties Links Column -->
            <div class="footer__nav-column">
						<h3 class="footer__nav-heading"><?php esc_html_e( 'Properties', 'estatein' ); ?></h3>
              <ul class="footer__nav-list">
							<li><a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>"><?php esc_html_e( 'Portfolio', 'estatein' ); ?></a></li>
							<li><a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>"><?php esc_html_e( 'Categories', 'estatein' ); ?></a></li>
              </ul>
            </div>
            
            <!-- Services Links Column -->
            <div class="footer__nav-column">
						<h3 class="footer__nav-heading"><?php esc_html_e( 'Services', 'estatein' ); ?></h3>
              <ul class="footer__nav-list">
							<li><a href="#valuation"><?php esc_html_e( 'Valuation Mastery', 'estatein' ); ?></a></li>
							<li><a href="#marketing"><?php esc_html_e( 'Strategic Marketing', 'estatein' ); ?></a></li>
							<li><a href="#negotiation"><?php esc_html_e( 'Negotiation Wizardry', 'estatein' ); ?></a></li>
							<li><a href="#closing"><?php esc_html_e( 'Closing Success', 'estatein' ); ?></a></li>
							<li><a href="#management"><?php esc_html_e( 'Property Management', 'estatein' ); ?></a></li>
              </ul>
            </div>
            
            <!-- Contact Us Links Column -->
            <div class="footer__nav-column">
						<h3 class="footer__nav-heading"><a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>"><?php esc_html_e( 'Contact Us', 'estatein' ); ?></a></h3>
              <ul class="footer__nav-list">
							<li><a href="#contact"><?php esc_html_e( 'Contact Form', 'estatein' ); ?></a></li>
							<li><a href="#offices"><?php esc_html_e( 'Our Offices', 'estatein' ); ?></a></li>
              </ul>
            </div>
					<?php
				}
				?>
          </div>
        </div>
      </div>
      
      <!-- Footer Lower Section - Copyright & Social Links -->
      <div class="footer__lower">
        <div class="container">
          <!-- Copyright Information -->
          <div class="footer__copyright">
				<span>
					&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All Rights Reserved.', 'estatein' ); ?>
				</span>
				<?php
				$terms_url = get_theme_mod( 'estatein_terms_url', home_url( '/terms' ) );
				if ( $terms_url ) :
				?>
				<a href="<?php echo esc_url( $terms_url ); ?>">
					<?php esc_html_e( 'Terms & Conditions', 'estatein' ); ?>
				</a>
				<?php endif; ?>
          </div>
          
          <!-- Social Media Links -->
          <div class="footer__social">
				<?php
				$social_links = estatein_get_social_links();
				$social_icons = array(
					'facebook' => array(
						'label' => __( 'Facebook', 'estatein' ),
						'icon'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1h3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />',
					),
					'linkedin' => array(
						'label' => __( 'LinkedIn', 'estatein' ),
						'icon'  => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /><rect x="2" y="9" width="4" height="12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /><circle cx="4" cy="4" r="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />',
					),
					'twitter' => array(
						'label' => __( 'Twitter', 'estatein' ),
						'icon'  => '<path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />',
					),
					'youtube' => array(
						'label' => __( 'YouTube', 'estatein' ),
						'icon'  => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /><polygon points="9.75 15.02 15.5 11.75 9.75 8.48" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />',
					),
				);

				foreach ( $social_links as $platform => $url ) {
					if ( ! empty( $url ) && isset( $social_icons[ $platform ] ) ) {
						?>
						<a 
							href="<?php echo esc_url( $url ); ?>" 
							class="social-link" 
							aria-label="<?php echo esc_attr( $social_icons[ $platform ]['label'] ); ?>"
							target="_blank"
							rel="noopener noreferrer">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
								<?php echo $social_icons[ $platform ]['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
              </svg>
            </a>
						<?php
					}
				}
				?>
          </div>
        </div>
      </div>
    </footer>

    <!-- Scroll to Top Button - Appears when user scrolls down -->
    <button
      class="scroll-to-top"
	aria-label="<?php esc_attr_e( 'Scroll to top', 'estatein' ); ?>"
	title="<?php esc_attr_e( 'Scroll to top', 'estatein' ); ?>">
	<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M12 19V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
      </svg>
    </button>

<?php wp_footer(); ?>

  </body>
</html>
