  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo footer-logo">
            <?php if ( has_custom_logo() ) : ?>
              <?php
              $logo_id  = get_theme_mod( 'custom_logo' );
              $logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
              ?>
              <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" style="height:46px;width:auto;" />
            <?php else : ?>
              <span class="logo-icon">M</span>
            <?php endif; ?>
            <div class="logo-text">
              <span class="logo-name"><?php bloginfo( 'name' ); ?></span>
              <span class="logo-tagline"><?php bloginfo( 'description' ); ?></span>
            </div>
          </a>
          <p>Your trusted employment agency providing affordable, reliable household support. We're committed to making your life easier with a personal touch.</p>
          <div class="footer-social">
            <?php
            $socials = array(
              'facebook'  => 'fab fa-facebook-f',
              'instagram' => 'fab fa-instagram',
              'linkedin'  => 'fab fa-linkedin-in',
            );
            foreach ( $socials as $platform => $icon ) :
              $url = miratus_get_option( $platform, '#' );
              if ( $url ) :
            ?>
              <a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( ucfirst( $platform ) ); ?>" target="_blank" rel="noopener noreferrer">
                <i class="<?php echo esc_attr( $icon ); ?>"></i>
              </a>
            <?php
              endif;
            endforeach;
            ?>
          </div>
        </div>
        <div class="footer-links">
          <h4><?php esc_html_e( 'Our Services', 'miratus' ); ?></h4>
          <?php
          if ( has_nav_menu( 'footer-1' ) ) {
            wp_nav_menu( array(
              'theme_location' => 'footer-1',
              'container'      => false,
              'depth'          => 1,
            ) );
          } else {
          ?>
          <ul>
            <li><a href="<?php echo esc_url( home_url( '/childcare-nanny-services/' ) ); ?>">Childcare/Nanny Services</a></li>
            <li><a href="<?php echo esc_url( home_url( '/housekeeping-and-cleaning/' ) ); ?>">Household Staff</a></li>
            <li><a href="<?php echo esc_url( home_url( '/senior-care-services/' ) ); ?>">Senior Care Services</a></li>
            <li><a href="<?php echo esc_url( home_url( '/support-worker-with-disabilities-special-needs/' ) ); ?>">Support Services</a></li>
            <li><a href="<?php echo esc_url( home_url( '/payroll-services/' ) ); ?>">Payroll Services</a></li>
            <li><a href="<?php echo esc_url( home_url( '/skilled-worker-immigration-sponsorship/' ) ); ?>">Immigration/Sponsorship</a></li>
          </ul>
          <?php } ?>
        </div>
        <div class="footer-links">
          <h4><?php esc_html_e( 'Quick Links', 'miratus' ); ?></h4>
          <?php
          if ( has_nav_menu( 'footer-2' ) ) {
            wp_nav_menu( array(
              'theme_location' => 'footer-2',
              'container'      => false,
              'depth'          => 1,
            ) );
          } else {
          ?>
          <ul>
            <li><a href="<?php echo esc_url( home_url( '/about-the-founder/' ) ); ?>">About the Founder</a></li>
            <li><a href="<?php echo esc_url( home_url( '/fees/' ) ); ?>">Fees</a></li>
            <li><a href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>">Testimonials</a></li>
            <li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a></li>
            <li><a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>">Careers</a></li>
            <li><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a></li>
          </ul>
          <?php } ?>
        </div>
        <div class="footer-contact">
          <h4><?php esc_html_e( 'Contact Info', 'miratus' ); ?></h4>
          <ul>
            <li>
              <i class="fas fa-envelope"></i>
              <a href="mailto:<?php echo esc_attr( miratus_get_option( 'email', 'info@miratusltd.ca' ) ); ?>">
                <?php echo esc_html( miratus_get_option( 'email', 'info@miratusltd.ca' ) ); ?>
              </a>
            </li>
            <li>
              <i class="fas fa-phone"></i>
              <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', miratus_get_option( 'phone', '(780) 807-3664' ) ) ); ?>">
                <?php echo esc_html( miratus_get_option( 'phone', '(780) 807-3664' ) ); ?>
              </a>
            </li>
            <li>
              <i class="fas fa-map-marker-alt"></i>
              <?php echo esc_html( miratus_get_option( 'address', '17943 59 St NW, Edmonton, AB T5Y 3W8, Canada' ) ); ?>
            </li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p><?php printf( esc_html__( 'Copyright %s &copy; Miratus Ltd Nanny and Caregiving Support Services. All rights reserved.', 'miratus' ), date( 'Y' ) ); ?></p>
        <p class="footer-disclaimer"><?php esc_html_e( 'MNSS will not directly or indirectly collect a fee, reward or any form of compensation from an individual seeking employment.', 'miratus' ); ?></p>
      </div>
    </div>
  </footer>

  <!-- Back to Top -->
  <button class="back-to-top" id="backToTop" aria-label="<?php esc_attr_e( 'Back to top', 'miratus' ); ?>">
    <i class="fas fa-arrow-up"></i>
  </button>

  <?php wp_footer(); ?>
</body>
</html>
