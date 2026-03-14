<?php
/**
 * Template Part: Contact Section
 *
 * @package Miratus
 */

$phone   = miratus_get_option( 'phone', '(780) 807-3664' );
$email   = miratus_get_option( 'email', 'info@miratusltd.ca' );
$address = miratus_get_option( 'address', '17943 59 St NW, Edmonton, AB T5Y 3W8, Canada' );
?>
<section class="section contact-section" id="contact">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><?php esc_html_e( 'Get In Touch', 'miratus' ); ?></span>
      <h2><?php esc_html_e( 'Contact Us Today', 'miratus' ); ?></h2>
      <div class="section-line"></div>
      <p class="section-desc"><?php esc_html_e( 'Complete the form below and our team will contact you to schedule a meeting.', 'miratus' ); ?></p>
    </div>
    <div class="contact-grid">
      <div class="contact-info-cards">
        <div class="contact-info-card">
          <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
          <h4><?php esc_html_e( 'Call Us', 'miratus' ); ?></h4>
          <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
          <p><?php esc_html_e( 'Available 24/7', 'miratus' ); ?></p>
        </div>
        <div class="contact-info-card">
          <div class="contact-icon"><i class="fas fa-envelope"></i></div>
          <h4><?php esc_html_e( 'Email Us', 'miratus' ); ?></h4>
          <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
          <p><?php esc_html_e( 'We respond within 24 hours', 'miratus' ); ?></p>
        </div>
        <div class="contact-info-card">
          <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
          <h4><?php esc_html_e( 'Visit Us', 'miratus' ); ?></h4>
          <p><?php echo esc_html( $address ); ?></p>
        </div>
      </div>
      <div class="contact-form-area">
        <?php
        $contact_form = miratus_get_option( 'contact_form', '[wpforms id="839"]' );
        if ( $contact_form && shortcode_exists( 'wpforms' ) ) {
          // WPForms is active — render the shortcode
          echo do_shortcode( wp_kses_post( $contact_form ) );
        } elseif ( $contact_form && ! shortcode_exists( 'wpforms' ) ) {
          // WPForms not installed — show fallback form
        ?>
        <form class="contact-form" action="#" method="post">
          <div class="form-row">
            <div class="form-group">
              <label for="firstName"><?php esc_html_e( 'First Name', 'miratus' ); ?></label>
              <input type="text" id="firstName" name="firstName" required />
            </div>
            <div class="form-group">
              <label for="lastName"><?php esc_html_e( 'Last Name', 'miratus' ); ?></label>
              <input type="text" id="lastName" name="lastName" required />
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="email"><?php esc_html_e( 'Email', 'miratus' ); ?></label>
              <input type="email" id="email" name="email" required />
            </div>
            <div class="form-group">
              <label for="phone"><?php esc_html_e( 'Phone', 'miratus' ); ?></label>
              <input type="tel" id="phone" name="phone" />
            </div>
          </div>
          <div class="form-group">
            <label for="message"><?php esc_html_e( 'Your Message', 'miratus' ); ?></label>
            <textarea id="message" name="message" rows="5" required></textarea>
          </div>
          <div class="form-group">
            <label><?php esc_html_e( 'Preferred Contact Method', 'miratus' ); ?></label>
            <div class="radio-group">
              <label class="radio-label"><input type="radio" name="contact_method" value="email" checked /> <?php esc_html_e( 'Email', 'miratus' ); ?></label>
              <label class="radio-label"><input type="radio" name="contact_method" value="phone" /> <?php esc_html_e( 'Phone Call', 'miratus' ); ?></label>
              <label class="radio-label"><input type="radio" name="contact_method" value="text" /> <?php esc_html_e( 'Text Message', 'miratus' ); ?></label>
            </div>
          </div>
          <button type="submit" class="btn btn-primary btn-lg btn-full">
            <i class="fas fa-paper-plane"></i> <?php esc_html_e( 'Send Message', 'miratus' ); ?>
          </button>
          <p class="form-note" style="margin-top:12px;font-size:0.82rem;color:#9B9B9B;text-align:center;">
            <?php esc_html_e( 'Install & activate WPForms plugin to use your existing forms here.', 'miratus' ); ?>
          </p>
        </form>
        <?php
        } else {
        ?>
        <form class="contact-form" action="#" method="post">
          <div class="form-row">
            <div class="form-group">
              <label for="firstName"><?php esc_html_e( 'First Name', 'miratus' ); ?></label>
              <input type="text" id="firstName" name="firstName" required />
            </div>
            <div class="form-group">
              <label for="lastName"><?php esc_html_e( 'Last Name', 'miratus' ); ?></label>
              <input type="text" id="lastName" name="lastName" required />
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="email"><?php esc_html_e( 'Email', 'miratus' ); ?></label>
              <input type="email" id="email" name="email" required />
            </div>
            <div class="form-group">
              <label for="phone"><?php esc_html_e( 'Phone', 'miratus' ); ?></label>
              <input type="tel" id="phone" name="phone" />
            </div>
          </div>
          <div class="form-group">
            <label for="message"><?php esc_html_e( 'Your Message', 'miratus' ); ?></label>
            <textarea id="message" name="message" rows="5" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-lg btn-full">
            <i class="fas fa-paper-plane"></i> <?php esc_html_e( 'Send Message', 'miratus' ); ?>
          </button>
        </form>
        <?php } ?>
      </div>
    </div>
  </div>
</section>
