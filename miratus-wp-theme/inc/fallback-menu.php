<?php
/**
 * Fallback Menu (when no menu is assigned in WP admin)
 *
 * @package Miratus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function miratus_fallback_menu() {
	?>
	<ul class="nav-menu" id="navMenu">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'miratus' ); ?></a></li>
		<li class="has-dropdown">
			<a href="#about"><?php esc_html_e( 'About Us', 'miratus' ); ?> <i class="fas fa-chevron-down"></i></a>
			<ul class="dropdown">
				<li><a href="<?php echo esc_url( home_url( '/about-the-founder/' ) ); ?>"><?php esc_html_e( 'About the Founder', 'miratus' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/about-miratus-ltd/' ) ); ?>"><?php esc_html_e( 'About Miratus Ltd', 'miratus' ); ?></a></li>
			</ul>
		</li>
		<li class="has-dropdown">
			<a href="#services"><?php esc_html_e( 'Services', 'miratus' ); ?> <i class="fas fa-chevron-down"></i></a>
			<ul class="dropdown">
				<li><a href="<?php echo esc_url( home_url( '/childcare-nanny-services/' ) ); ?>"><?php esc_html_e( 'Childcare/Nanny', 'miratus' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/housekeeping-and-cleaning/' ) ); ?>"><?php esc_html_e( 'Household Staff', 'miratus' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/senior-care-services/' ) ); ?>"><?php esc_html_e( 'Senior Care', 'miratus' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/support-worker-with-disabilities-special-needs/' ) ); ?>"><?php esc_html_e( 'Support Services', 'miratus' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/payroll-services/' ) ); ?>"><?php esc_html_e( 'Payroll Services', 'miratus' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/skilled-worker-immigration-sponsorship/' ) ); ?>"><?php esc_html_e( 'Immigration/Sponsorship', 'miratus' ); ?></a></li>
			</ul>
		</li>
		<li><a href="<?php echo esc_url( home_url( '/fees/' ) ); ?>"><?php esc_html_e( 'Fees', 'miratus' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>"><?php esc_html_e( 'Testimonials', 'miratus' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>"><?php esc_html_e( 'FAQ', 'miratus' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>"><?php esc_html_e( 'Careers', 'miratus' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="nav-cta"><?php esc_html_e( 'Contact Us', 'miratus' ); ?></a></li>
	</ul>
	<?php
}
