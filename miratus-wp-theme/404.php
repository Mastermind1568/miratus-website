<?php
/**
 * 404 Template
 *
 * @package Miratus
 */

get_header();
?>
<section class="section" style="min-height: 60vh; display: flex; align-items: center; text-align: center; padding-top: 140px;">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><?php esc_html_e( 'Page Not Found', 'miratus' ); ?></span>
      <h2 style="font-size: 4rem; color: var(--primary);">404</h2>
      <div class="section-line"></div>
      <p class="section-desc"><?php esc_html_e( 'Sorry, the page you\'re looking for doesn\'t exist or has been moved.', 'miratus' ); ?></p>
      <br />
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary btn-lg">
        <i class="fas fa-home"></i> <?php esc_html_e( 'Back to Home', 'miratus' ); ?>
      </a>
    </div>
  </div>
</section>
<?php
get_footer();
