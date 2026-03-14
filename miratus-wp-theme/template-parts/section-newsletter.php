<?php
/**
 * Template Part: Newsletter Section
 *
 * @package Miratus
 */
?>
<section class="newsletter-section">
  <div class="container">
    <div class="newsletter-inner">
      <div class="newsletter-text">
        <h3><?php esc_html_e( 'Stay Updated', 'miratus' ); ?></h3>
        <p><?php esc_html_e( 'Get exciting news and updates from us by signing up for our newsletter.', 'miratus' ); ?></p>
      </div>
      <?php
      $newsletter_form = miratus_get_option( 'newsletter_form', '' );
      if ( $newsletter_form ) {
        echo '<div class="newsletter-form-area">' . do_shortcode( wp_kses_post( $newsletter_form ) ) . '</div>';
      } else {
      ?>
      <form class="newsletter-form" action="#" method="post">
        <input type="email" name="email" placeholder="<?php esc_attr_e( 'Enter your email address', 'miratus' ); ?>" required />
        <button type="submit" class="btn btn-primary"><?php esc_html_e( 'Subscribe', 'miratus' ); ?></button>
      </form>
      <?php } ?>
    </div>
  </div>
</section>
