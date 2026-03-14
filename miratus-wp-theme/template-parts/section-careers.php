<?php
/**
 * Template Part: Careers Section
 *
 * @package Miratus
 */
?>
<section class="section careers-section" id="careers">
  <div class="container">
    <div class="careers-content">
      <div class="careers-text">
        <span class="section-tag"><?php esc_html_e( 'Join Our Team', 'miratus' ); ?></span>
        <h2><?php esc_html_e( 'Careers at Miratus Ltd', 'miratus' ); ?></h2>
        <p>
          <?php esc_html_e( 'At MNSS, we\'re more than just a service provider – we\'re a dedicated team committed to making a difference in the lives of families and individuals across Canada and beyond.', 'miratus' ); ?>
        </p>
        <p>
          <?php esc_html_e( 'If you\'re passionate about delivering exceptional care and support, we invite you to explore our career opportunities. We offer roles in:', 'miratus' ); ?>
        </p>
        <div class="career-types">
          <span class="career-tag"><?php esc_html_e( 'Full Time', 'miratus' ); ?></span>
          <span class="career-tag"><?php esc_html_e( 'Part Time', 'miratus' ); ?></span>
          <span class="career-tag"><?php esc_html_e( 'Freelance', 'miratus' ); ?></span>
          <span class="career-tag"><?php esc_html_e( 'Temporary', 'miratus' ); ?></span>
          <span class="career-tag"><?php esc_html_e( 'Internship', 'miratus' ); ?></span>
        </div>
        <?php
        $job_form = miratus_get_option( 'job_form', '' );
        if ( $job_form ) {
          echo '<div class="careers-form-area">' . do_shortcode( wp_kses_post( $job_form ) ) . '</div>';
        } else {
        ?>
        <a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>" class="btn btn-primary"><i class="fas fa-paper-plane"></i> <?php esc_html_e( 'Apply Now', 'miratus' ); ?></a>
        <?php } ?>
      </div>
      <div class="careers-perks">
        <div class="perk">
          <i class="fas fa-clock"></i>
          <h4><?php esc_html_e( 'Flexible Scheduling', 'miratus' ); ?></h4>
          <p><?php esc_html_e( 'Set your own hours and build a schedule that works for you.', 'miratus' ); ?></p>
        </div>
        <div class="perk">
          <i class="fas fa-heart"></i>
          <h4><?php esc_html_e( 'Meaningful Connections', 'miratus' ); ?></h4>
          <p><?php esc_html_e( 'Form strong bonds with families and make a real difference.', 'miratus' ); ?></p>
        </div>
        <div class="perk">
          <i class="fas fa-award"></i>
          <h4><?php esc_html_e( 'Rewarding Experience', 'miratus' ); ?></h4>
          <p><?php esc_html_e( 'Work in a supportive environment that values your skills and dedication.', 'miratus' ); ?></p>
        </div>
      </div>
    </div>
  </div>
</section>
