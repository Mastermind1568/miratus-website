<?php
/**
 * Template Part: Hero Section
 *
 * @package Miratus
 */
?>
<section class="hero" id="home">
  <div class="hero-overlay"></div>
  <div class="hero-particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
  </div>
  <div class="container hero-content">
    <div class="hero-badge"><?php esc_html_e( 'Trusted Care Since Day One', 'miratus' ); ?></div>
    <h1><?php esc_html_e( 'Exceptional Care for', 'miratus' ); ?><br /><span class="hero-highlight"><?php esc_html_e( 'Your Loved Ones', 'miratus' ); ?></span></h1>
    <p class="hero-subtitle">
      <?php esc_html_e( 'At Miratus Ltd Nanny and Support Services, we are dedicated to serving your family\'s unique needs with exceptional care. Highly qualified nannies, babysitters, caregivers, and support staff for in-home services — whether hourly, short-term, long-term, or on-call.', 'miratus' ); ?>
    </p>
    <div class="hero-buttons">
      <?php
      $hire_form = miratus_get_option( 'hire_form', '' );
      $job_form  = miratus_get_option( 'job_form', '' );
      $hire_url  = $hire_form ? '#contact' : esc_url( home_url( '/contact-us/' ) );
      $job_url   = $job_form ? '#careers' : esc_url( home_url( '/careers/' ) );
      ?>
      <a href="<?php echo esc_url( $hire_url ); ?>" class="btn btn-primary btn-lg">
        <i class="fas fa-users"></i> <?php esc_html_e( 'Looking to Hire', 'miratus' ); ?>
      </a>
      <a href="<?php echo esc_url( $job_url ); ?>" class="btn btn-outline btn-lg">
        <i class="fas fa-briefcase"></i> <?php esc_html_e( 'Looking for a Job', 'miratus' ); ?>
      </a>
    </div>
    <div class="hero-stats">
      <div class="stat">
        <span class="stat-number">500+</span>
        <span class="stat-label"><?php esc_html_e( 'Families Served', 'miratus' ); ?></span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat">
        <span class="stat-number">24/7</span>
        <span class="stat-label"><?php esc_html_e( 'Availability', 'miratus' ); ?></span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat">
        <span class="stat-number">12</span>
        <span class="stat-label"><?php esc_html_e( 'Books Published', 'miratus' ); ?></span>
      </div>
    </div>
  </div>
  <div class="hero-scroll">
    <a href="#about"><i class="fas fa-chevron-down"></i></a>
  </div>
</section>
