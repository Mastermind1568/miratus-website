<?php
/**
 * Front Page Template
 *
 * @package Miratus
 */

get_header();

get_template_part( 'template-parts/section', 'hero' );
get_template_part( 'template-parts/section', 'about' );
get_template_part( 'template-parts/section', 'founder' );
get_template_part( 'template-parts/section', 'services' );
get_template_part( 'template-parts/section', 'how-it-works' );
get_template_part( 'template-parts/section', 'nanny-types' );
get_template_part( 'template-parts/section', 'fees' );
get_template_part( 'template-parts/section', 'testimonials' );
get_template_part( 'template-parts/section', 'faq' );
get_template_part( 'template-parts/section', 'careers' );
get_template_part( 'template-parts/section', 'newsletter' );
get_template_part( 'template-parts/section', 'contact' );

get_footer();
