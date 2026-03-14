<?php
/**
 * Template Part: FAQ Section
 *
 * @package Miratus
 */

$faqs = array(
  array(
    'q' => 'What can we expect from MNSS?',
    'a' => 'We present only personally interviewed, screened and experienced candidates. We are committed to serve and we make sure they meet labour standards, and we support you all through the process until you are satisfied. Your satisfaction is our goal.',
  ),
  array(
    'q' => 'How long does a hiring process take?',
    'a' => 'It can take days depending on those concerned, but we take time to keep to our integrity and ensure the best match for your family.',
  ),
  array(
    'q' => 'What are my responsibilities as an employer?',
    'a' => 'As employers, you are to remit all payroll taxes and salary. It is also an expectation for the employer to provide pay stubs, records and T4s. This can be challenging but we are ready to support you with that with a fee of $50 a month.',
  ),
  array(
    'q' => 'How do you handle conflict and constructive criticism?',
    'a' => 'We work with those involved to build relationships and clear communication, ensuring a positive working environment for everyone.',
  ),
  array(
    'q' => 'How do you ensure communication is not a barrier?',
    'a' => 'MNSS makes sure that our candidates are screened with verbal, writing and comprehension when it comes to communication. The cost will be determined by the kind of services you want. It will be tailor-made to meet those needs and in addition to salary, paid vacation etc. will be added depending on the service.',
  ),
);
?>
<section class="section faq-section" id="faq">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><?php esc_html_e( 'Common Questions', 'miratus' ); ?></span>
      <h2><?php esc_html_e( 'Frequently Asked Questions', 'miratus' ); ?></h2>
      <div class="section-line"></div>
    </div>
    <div class="faq-grid">
      <?php foreach ( $faqs as $faq ) : ?>
      <div class="faq-item">
        <button class="faq-question" onclick="this.parentElement.classList.toggle('active')">
          <span><?php echo esc_html( $faq['q'] ); ?></span>
          <i class="fas fa-plus"></i>
        </button>
        <div class="faq-answer">
          <p><?php echo esc_html( $faq['a'] ); ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
