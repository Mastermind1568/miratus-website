<?php
/**
 * Main Index Template
 *
 * Falls back to front-page for the homepage,
 * and provides a basic blog listing for posts.
 *
 * @package Miratus
 */

get_header();

if ( is_front_page() ) {
	get_template_part( 'front-page' );
} else {
?>
<div class="container" style="padding: 120px 24px 80px;">
  <?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <div class="entry-content">
          <?php the_excerpt(); ?>
        </div>
      </article>
    <?php endwhile; ?>
    <?php the_posts_pagination(); ?>
  <?php else : ?>
    <p><?php esc_html_e( 'No posts found.', 'miratus' ); ?></p>
  <?php endif; ?>
</div>
<?php
}

get_footer();
