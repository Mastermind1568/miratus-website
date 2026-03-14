<?php
/**
 * Template Part: Testimonials Section
 *
 * @package Miratus
 */

$testimonials = array(
  array(
    'text'     => 'Finding the right nanny felt overwhelming, but MNSS made the process so easy. Our nanny is caring, professional, and a perfect fit for our family.',
    'name'     => 'Jessica M.',
    'location' => 'Calgary',
    'initials' => 'JM',
  ),
  array(
    'text'     => 'MNSS provided us with a highly trained and reliable nanny. She has been a wonderful addition to our household, giving us peace of mind.',
    'name'     => 'David & Sarah T.',
    'location' => 'Edmonton',
    'initials' => 'DS',
  ),
  array(
    'text'     => 'MNSS has been a blessing for our family. My mother receives exceptional care, and the caregivers are kind and professional.',
    'name'     => 'Sarah L.',
    'location' => 'Edmonton',
    'initials' => 'SL',
  ),
  array(
    'text'     => 'Managing payroll for my home caregivers was stressful, but MNSS took care of everything. Now, payments are always on time, and taxes are properly filed.',
    'name'     => 'Jessica R.',
    'location' => 'Edmonton',
    'initials' => 'JR',
  ),
  array(
    'text'     => 'Thanks to MNSS, I was able to come to Canada as a nanny and start a new life. They guided me through the entire immigration process, and now I have a great job with a wonderful family.',
    'name'     => 'Maria G.',
    'location' => 'Former Nanny, Now PR',
    'initials' => 'MG',
  ),
  array(
    'text'     => 'The support workers from MNSS have been a lifeline for our family. They provide exceptional care for my elderly mother, treating her with kindness and dignity.',
    'name'     => 'Sophia L.',
    'location' => 'Edmonton',
    'initials' => 'SL',
  ),
);
?>
<section class="section testimonials-section" id="testimonials">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><?php esc_html_e( 'What People Say', 'miratus' ); ?></span>
      <h2><?php esc_html_e( 'Trusted by Families Across Alberta', 'miratus' ); ?></h2>
      <div class="section-line"></div>
    </div>
    <div class="testimonial-grid">
      <?php foreach ( $testimonials as $t ) : ?>
      <div class="testimonial-card">
        <div class="testimonial-stars">
          <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
        </div>
        <p>"<?php echo esc_html( $t['text'] ); ?>"</p>
        <div class="testimonial-author">
          <div class="author-avatar"><?php echo esc_html( $t['initials'] ); ?></div>
          <div>
            <strong><?php echo esc_html( $t['name'] ); ?></strong>
            <span><?php echo esc_html( $t['location'] ); ?></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
