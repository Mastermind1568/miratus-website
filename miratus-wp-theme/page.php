<?php
/**
 * Page Template
 *
 * @package Miratus
 */

get_header();
?>
<div class="container" style="padding: 120px 24px 80px;">
  <?php while ( have_posts() ) : the_post(); ?>
    <article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>
      <h1><?php the_title(); ?></h1>
      <div class="entry-content">
        <?php the_content(); ?>
      </div>
    </article>
  <?php endwhile; ?>
</div>
<?php
get_footer();
