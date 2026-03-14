<?php
/**
 * Template Part: Fees Section
 *
 * @package Miratus
 */
?>
<section class="section fees-section" id="fees">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><?php esc_html_e( 'Pricing', 'miratus' ); ?></span>
      <h2><?php esc_html_e( 'Transparent & Fair Fees', 'miratus' ); ?></h2>
      <div class="section-line"></div>
      <p class="section-desc"><?php esc_html_e( 'We believe in transparent pricing. Your first consultation is always free.', 'miratus' ); ?></p>
    </div>
    <div class="fees-grid">
      <div class="fee-card">
        <div class="fee-header">
          <h3><?php esc_html_e( 'Short Term', 'miratus' ); ?></h3>
          <span class="fee-duration"><?php esc_html_e( '3 months or less', 'miratus' ); ?></span>
        </div>
        <div class="fee-price">$250</div>
        <div class="fee-details">
          <p><?php esc_html_e( 'Placement fee for short-term nanny and caregiver arrangements.', 'miratus' ); ?></p>
        </div>
      </div>
      <div class="fee-card popular">
        <div class="fee-popular-badge"><?php esc_html_e( 'Most Popular', 'miratus' ); ?></div>
        <div class="fee-header">
          <h3><?php esc_html_e( 'Long Term', 'miratus' ); ?></h3>
          <span class="fee-duration"><?php esc_html_e( 'More than 3 months', 'miratus' ); ?></span>
        </div>
        <div class="fee-price">$750</div>
        <div class="fee-details">
          <p><?php esc_html_e( 'Placement fee for long-term care arrangements with ongoing support.', 'miratus' ); ?></p>
        </div>
      </div>
      <div class="fee-card">
        <div class="fee-header">
          <h3><?php esc_html_e( 'From Abroad', 'miratus' ); ?></h3>
          <span class="fee-duration"><?php esc_html_e( 'International placement', 'miratus' ); ?></span>
        </div>
        <div class="fee-price">$2,500</div>
        <div class="fee-details">
          <p><?php esc_html_e( 'Full placement service for caregivers arriving from abroad by MNSS.', 'miratus' ); ?></p>
        </div>
      </div>
      <div class="fee-card">
        <div class="fee-header">
          <h3><?php esc_html_e( 'Membership', 'miratus' ); ?></h3>
          <span class="fee-duration"><?php esc_html_e( 'MNSS member application', 'miratus' ); ?></span>
        </div>
        <div class="fee-price">$700</div>
        <div class="fee-details">
          <p><?php esc_html_e( 'Apply to become an MNSS member with full access to our services.', 'miratus' ); ?></p>
        </div>
      </div>
    </div>
    <div class="fees-note">
      <div class="fees-note-inner">
        <i class="fas fa-info-circle"></i>
        <div>
          <p><strong><?php esc_html_e( 'Initial Non-Refundable Fee:', 'miratus' ); ?></strong> <?php esc_html_e( '$500 (credited toward your final invoice)', 'miratus' ); ?></p>
          <p><strong><?php esc_html_e( 'Ongoing Service Fee:', 'miratus' ); ?></strong> <?php esc_html_e( '20% of first year annual gross compensation (installment payments available)', 'miratus' ); ?></p>
          <p><strong><?php esc_html_e( 'Payroll Management:', 'miratus' ); ?></strong> <?php esc_html_e( '$50/month', 'miratus' ); ?></p>
        </div>
      </div>
    </div>
  </div>
</section>
