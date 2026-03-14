<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- Top Bar -->
  <div class="top-bar">
    <div class="container top-bar-inner">
      <div class="top-bar-left">
        <span><i class="fas fa-map-marker-alt"></i> Edmonton, AB, Canada</span>
        <span><i class="fas fa-envelope"></i> <?php echo esc_html( miratus_get_option( 'email', 'info@miratusltd.ca' ) ); ?></span>
        <span><i class="fas fa-clock"></i> 24/7 Availability</span>
      </div>
      <div class="top-bar-right">
        <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', miratus_get_option( 'phone', '(780) 807-3664' ) ) ); ?>">
          <i class="fas fa-phone"></i> <?php echo esc_html( miratus_get_option( 'phone', '(780) 807-3664' ) ); ?>
        </a>
      </div>
    </div>
  </div>

  <!-- Navigation -->
  <nav class="navbar" id="navbar">
    <div class="container nav-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
        <?php if ( has_custom_logo() ) : ?>
          <?php
          $logo_id  = get_theme_mod( 'custom_logo' );
          $logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
          ?>
          <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="logo-img" style="height:46px;width:auto;" />
        <?php else : ?>
          <span class="logo-icon">M</span>
        <?php endif; ?>
        <div class="logo-text">
          <span class="logo-name"><?php bloginfo( 'name' ); ?></span>
          <span class="logo-tagline"><?php bloginfo( 'description' ); ?></span>
        </div>
      </a>
      <button class="nav-toggle" id="navToggle" aria-label="<?php esc_attr_e( 'Toggle navigation', 'miratus' ); ?>">
        <span></span><span></span><span></span>
      </button>
      <?php
      wp_nav_menu( array(
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'nav-menu',
        'menu_id'        => 'navMenu',
        'walker'         => new Miratus_Nav_Walker(),
        'fallback_cb'    => 'miratus_fallback_menu',
      ) );
      ?>
    </div>
  </nav>
