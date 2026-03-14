<?php
/**
 * Template Part: Services Section
 *
 * @package Miratus
 */
?>
<section class="section services-section" id="services">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><?php esc_html_e( 'What We Offer', 'miratus' ); ?></span>
      <h2><?php esc_html_e( 'Comprehensive Care & Support Services', 'miratus' ); ?></h2>
      <div class="section-line"></div>
      <p class="section-desc"><?php esc_html_e( 'From childcare and senior care to household support and immigration services, we provide everything your family needs under one roof.', 'miratus' ); ?></p>
    </div>
    <div class="services-grid">

      <div class="service-card" id="childcare">
        <div class="service-card-icon"><i class="fas fa-baby"></i></div>
        <h3><?php esc_html_e( 'Childcare & Nanny Services', 'miratus' ); ?></h3>
        <p><?php esc_html_e( 'Full-time, part-time, live-in, or on-call childcare with experienced professionals prioritizing child well-being.', 'miratus' ); ?></p>
        <ul class="service-list">
          <li><?php esc_html_e( 'Part-Time & Full-Time Nannies', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Temporary & On-Call Nannies', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Newborn Care Specialists', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Special Needs Nannies', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Wedding & Event Childcare', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Corporate Back-Up Care', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Hotel & Church Care', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Private Educators', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Babysitting Membership', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Overseas Nannies & Caregivers', 'miratus' ); ?></li>
        </ul>
        <a href="<?php echo esc_url( home_url( '/childcare-nanny-services/' ) ); ?>" class="service-link"><?php esc_html_e( 'Learn More', 'miratus' ); ?> <i class="fas fa-arrow-right"></i></a>
      </div>

      <div class="service-card featured" id="senior-care">
        <div class="service-card-badge"><?php esc_html_e( 'Most Requested', 'miratus' ); ?></div>
        <div class="service-card-icon"><i class="fas fa-hand-holding-heart"></i></div>
        <h3><?php esc_html_e( 'Senior Care Services', 'miratus' ); ?></h3>
        <p><?php esc_html_e( 'Compassionate caregivers assisting seniors with comfort, companionship, and daily support to age with dignity.', 'miratus' ); ?></p>
        <ul class="service-list">
          <li><?php esc_html_e( 'Home Care & Daily Living', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Personal Support & Grooming', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Companionship Care', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Dementia & Alzheimer\'s Care', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Respite Care', 'miratus' ); ?></li>
          <li><?php esc_html_e( '24/7 Support Available', 'miratus' ); ?></li>
        </ul>
        <a href="<?php echo esc_url( home_url( '/senior-care-services/' ) ); ?>" class="service-link"><?php esc_html_e( 'Learn More', 'miratus' ); ?> <i class="fas fa-arrow-right"></i></a>
      </div>

      <div class="service-card" id="household">
        <div class="service-card-icon"><i class="fas fa-home"></i></div>
        <h3><?php esc_html_e( 'Household Staff', 'miratus' ); ?></h3>
        <p><?php esc_html_e( 'Professional household support to keep your home running smoothly and comfortably.', 'miratus' ); ?></p>
        <ul class="service-list">
          <li><?php esc_html_e( 'Housekeeping & Cleaning', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Cooks & Personal Chefs', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Personal Drivers', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Pet Care & Dog Walking', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Private Tutors', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Professional Painters', 'miratus' ); ?></li>
        </ul>
        <a href="<?php echo esc_url( home_url( '/housekeeping-and-cleaning/' ) ); ?>" class="service-link"><?php esc_html_e( 'Learn More', 'miratus' ); ?> <i class="fas fa-arrow-right"></i></a>
      </div>

      <div class="service-card" id="support-services">
        <div class="service-card-icon"><i class="fas fa-hands-helping"></i></div>
        <h3><?php esc_html_e( 'Support Services', 'miratus' ); ?></h3>
        <p><?php esc_html_e( 'Dedicated support workers for adults with disabilities and special needs, enhancing quality of life.', 'miratus' ); ?></p>
        <ul class="service-list">
          <li><?php esc_html_e( 'Mobility & Physical Support', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Personal Care & Hygiene', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Nutrition & Meal Planning', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Medical Support & Reminders', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Social Engagement', 'miratus' ); ?></li>
          <li><?php esc_html_e( '24-Hour & Respite Care', 'miratus' ); ?></li>
        </ul>
        <a href="<?php echo esc_url( home_url( '/support-worker-with-disabilities-special-needs/' ) ); ?>" class="service-link"><?php esc_html_e( 'Learn More', 'miratus' ); ?> <i class="fas fa-arrow-right"></i></a>
      </div>

      <div class="service-card" id="payroll">
        <div class="service-card-icon"><i class="fas fa-file-invoice-dollar"></i></div>
        <h3><?php esc_html_e( 'Payroll & Bookkeeping', 'miratus' ); ?></h3>
        <p><?php esc_html_e( 'Comprehensive payroll and bookkeeping solutions specialized for household employers.', 'miratus' ); ?></p>
        <ul class="service-list">
          <li><?php esc_html_e( 'Payroll Processing & Direct Deposits', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'CRA Registration & Remittance', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'CPP & EI Calculation', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'T4 Production & Filing', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Record of Employment (ROE)', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Bookkeeping & Tax Compliance', 'miratus' ); ?></li>
        </ul>
        <a href="<?php echo esc_url( home_url( '/payroll-services/' ) ); ?>" class="service-link"><?php esc_html_e( 'Learn More', 'miratus' ); ?> <i class="fas fa-arrow-right"></i></a>
      </div>

      <div class="service-card" id="immigration">
        <div class="service-card-icon"><i class="fas fa-globe-americas"></i></div>
        <h3><?php esc_html_e( 'Immigration & Sponsorship', 'miratus' ); ?></h3>
        <p><?php esc_html_e( 'Complete immigration support for skilled workers, nannies, and caregivers coming to Canada.', 'miratus' ); ?></p>
        <ul class="service-list">
          <li><?php esc_html_e( 'Eligibility Assessment', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Express Entry Profile Setup', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'LMIA Support', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'PNP Coordination', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Document Preparation', 'miratus' ); ?></li>
          <li><?php esc_html_e( 'Post-Arrival Settlement', 'miratus' ); ?></li>
        </ul>
        <a href="<?php echo esc_url( home_url( '/skilled-worker-immigration-sponsorship/' ) ); ?>" class="service-link"><?php esc_html_e( 'Learn More', 'miratus' ); ?> <i class="fas fa-arrow-right"></i></a>
      </div>

    </div>
  </div>
</section>
