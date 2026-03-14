<?php
/**
 * Single Post Template
 *
 * @package Miratus
 */

get_header();
?>
<div class="container" style="padding: 120px 24px 80px;">
  <?php while ( have_posts() ) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      <h1><?php the_title(); ?></h1>
      <div class="entry-meta" style="color: var(--text-muted); margin-bottom: 24px; font-size: 0.9rem;">
        <?php echo get_the_date(); ?> &bull; <?php the_author(); ?>
      </div>
      <div class="entry-content">
        <?php the_content(); ?>
      </div>
    </article>
    <?php
    if ( comments_open() || get_comments_number() ) {
      comments_template();
    }
    ?>
  <?php endwhile; ?>
</div>
<?php
get_footer();
