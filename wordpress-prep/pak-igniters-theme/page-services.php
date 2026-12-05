<?php
/**
 * Template Name: Services Page
 *
 * @package PakIgniters
 */

get_header();
?>

<main id="mainContent">

  <!-- Hero Section -->
  <section class="hero-section odoo-section-wrapper" style="padding: 5rem 1rem 3.5rem 1rem; text-align: center; background: linear-gradient(135deg, #F0F7FC 0%, #FFFFFF 60%, #FFF9EC 100%); border-bottom: 1px solid #E2E8F0;">
    <div class="container hero-content">
      <div class="hero-badge">
        <span class="badge-pulse"></span>
        <span>Complete Service Capabilities &bull; 6 Core Categories</span>
      </div>
      <h1 class="hero-headline odoo-editable" style="font-size: 2.8rem; font-weight: 800; color: #0B2240; margin-bottom: 1rem;">
        Our Official Services &amp; Solutions
      </h1>
      <p class="hero-description odoo-editable" style="font-size: 1.15rem; color: #334155; max-width: 750px; margin: 0 auto 2rem auto; line-height: 1.7;">
        Structured service categories engineered from the official PAK IGNITERS sitemap. These six operational areas serve individuals, creators, brands, and growing enterprises.
      </p>
    </div>
  </section>

  <!-- 6 Service Categories Grid (From Sitemap PDF) -->
  <section class="odoo-section-wrapper" style="padding: 5rem 1rem; background: var(--bg-main);">
    <div class="container" style="max-width: 1200px; margin: 0 auto;">
      <div style="text-align: center; margin-bottom: 3.5rem;">
        <span class="section-eyebrow">APPROVED SITEMAP CATEGORIES</span>
        <h2 class="odoo-editable" style="font-size: 2.2rem; font-weight: 800; color: #0B2240; margin-bottom: 0.5rem;">Six Core Service Categories</h2>
        <p class="odoo-editable" style="color: #475569; max-width: 750px; margin: 0 auto;">
          These 6 categories are delivered in close alignment with our 6 specialized operational departments.
        </p>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 2rem;">
        
        <!-- Category A: Training & Coaching -->
        <div style="background: var(--bg-surface); padding: 2.25rem; border-radius: 12px; border: 1px solid var(--border-color); border-top: 4px solid var(--color-brand-gold);">
          <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">🎓</div>
          <span style="font-size: 0.75rem; color: var(--color-brand-gold); font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 0.25rem;">Category A</span>
          <h3 class="odoo-editable" style="color: #0B2240; font-size: 1.35rem; font-weight: 700; margin-bottom: 0.5rem;">Training &amp; Coaching</h3>
          <p class="odoo-editable" style="color: #475569; font-size: 0.92rem; line-height: 1.6; margin-bottom: 1rem;">
            Professional training, personalized coaching, and skill development to help individuals grow and succeed.
          </p>
          <ul style="color: #334155; font-size: 0.85rem; line-height: 1.8; margin-bottom: 1.5rem; padding-left: 1.2rem;">
            <li>Professional Training</li>
            <li>Personalised Coaching</li>
            <li>Digital Skills Development</li>
            <li>E-commerce Training</li>
            <li>AI Skills Training</li>
          </ul>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
        </div>

        <!-- Category B: Digital Content Creation -->
        <div style="background: var(--bg-surface); padding: 2.25rem; border-radius: 12px; border: 1px solid var(--border-color); border-top: 4px solid #8B78E6;">
          <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">🎨</div>
          <span style="font-size: 0.75rem; color: #8B78E6; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 0.25rem;">Category B</span>
          <h3 class="odoo-editable" style="color: #0B2240; font-size: 1.35rem; font-weight: 700; margin-bottom: 0.5rem;">Digital Products &amp; Content</h3>
          <p class="odoo-editable" style="color: #475569; font-size: 0.92rem; line-height: 1.6; margin-bottom: 1rem;">
            Creating engaging digital content, visual identity assets, copy, and video production for businesses and online creators.
          </p>
          <ul style="color: #334155; font-size: 0.85rem; line-height: 1.8; margin-bottom: 1.5rem; padding-left: 1.2rem;">
            <li>Content Creation Strategy</li>
            <li>Digital Products Development</li>
            <li>Video Editing &amp; Production</li>
            <li>Brand Asset Design</li>
            <li>Copywriting &amp; Storytelling</li>
          </ul>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
        </div>

        <!-- Category C: Online Courses -->
        <div style="background: var(--bg-surface); padding: 2.25rem; border-radius: 12px; border: 1px solid var(--border-color); border-top: 4px solid var(--color-brand-cyan);">
          <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">💻</div>
          <span style="font-size: 0.75rem; color: var(--color-brand-cyan); font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 0.25rem;">Category C</span>
          <h3 class="odoo-editable" style="color: #0B2240; font-size: 1.35rem; font-weight: 700; margin-bottom: 0.5rem;">Online Courses</h3>
          <p class="odoo-editable" style="color: #475569; font-size: 0.92rem; line-height: 1.6; margin-bottom: 1rem;">
            Offering high-impact online courses and educational resources to help people master in-demand digital competencies.
          </p>
          <ul style="color: #334155; font-size: 0.85rem; line-height: 1.8; margin-bottom: 1.5rem; padding-left: 1.2rem;">
            <li>Course Creation &amp; Structuring</li>
            <li>Marketing for Course Launches</li>
            <li>Digital Marketing Masterclasses</li>
            <li>AI Implementation Workflows</li>
            <li>Student Support &amp; Community</li>
          </ul>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>#courses" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
        </div>

        <!-- Category D: AI-Powered Product Advertising -->
        <div style="background: var(--bg-surface); padding: 2.25rem; border-radius: 12px; border: 1px solid var(--border-color); border-top: 4px solid #20BCEB;">
          <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">⚡</div>
          <span style="font-size: 0.75rem; color: var(--color-brand-cyan); font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 0.25rem;">Category D</span>
          <h3 class="odoo-editable" style="color: #0B2240; font-size: 1.35rem; font-weight: 700; margin-bottom: 0.5rem;">AI Product Advertising</h3>
          <p class="odoo-editable" style="color: #475569; font-size: 0.92rem; line-height: 1.6; margin-bottom: 1rem;">
            Creating AI-assisted product visuals, promotional creatives, and automated high-converting ads for businesses and e-commerce sellers.
          </p>
          <ul style="color: #334155; font-size: 0.85rem; line-height: 1.8; margin-bottom: 1.5rem; padding-left: 1.2rem;">
            <li>AI Product Video Ads</li>
            <li>AI Product Photography Enhancement</li>
            <li>Automated Ad Creatives</li>
            <li>Performance Testing</li>
            <li>Commercial Visual Direction</li>
          </ul>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
        </div>

        <!-- Category E: Digital Marketing & Promotion -->
        <div style="background: var(--bg-surface); padding: 2.25rem; border-radius: 12px; border: 1px solid var(--border-color); border-top: 4px solid var(--color-brand-cyan);">
          <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">📈</div>
          <span style="font-size: 0.75rem; color: var(--color-brand-cyan); font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 0.25rem;">Category E</span>
          <h3 class="odoo-editable" style="color: #0B2240; font-size: 1.35rem; font-weight: 700; margin-bottom: 0.5rem;">Digital Marketing &amp; Promotion</h3>
          <p class="odoo-editable" style="color: #475569; font-size: 0.92rem; line-height: 1.6; margin-bottom: 1rem;">
            Helping businesses gain visibility, acquire qualified customers, and scale their brands through targeted multi-channel promotions.
          </p>
          <ul style="color: #334155; font-size: 0.85rem; line-height: 1.8; margin-bottom: 1.5rem; padding-left: 1.2rem;">
            <li>Meta &amp; Paid Social Advertising</li>
            <li>Google Ads &amp; Search Retargeting</li>
            <li>Influencer Collaboration Setup</li>
            <li>SEO &amp; Content Optimization</li>
            <li>Conversion Funnel Engineering</li>
          </ul>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
        </div>

        <!-- Category F: E-commerce Account Services -->
        <div style="background: var(--bg-surface); padding: 2.25rem; border-radius: 12px; border: 1px solid var(--border-color); border-top: 4px solid #24B47E;">
          <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">🛍️</div>
          <span style="font-size: 0.75rem; color: #24B47E; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 0.25rem;">Category F</span>
          <h3 class="odoo-editable" style="color: #0B2240; font-size: 1.35rem; font-weight: 700; margin-bottom: 0.5rem;">E-Commerce Account Services</h3>
          <p class="odoo-editable" style="color: #475569; font-size: 0.92rem; line-height: 1.6; margin-bottom: 1rem;">
            Full-cycle store setup, product listing optimization, marketplace support (Amazon, Shopify, WooCommerce), and account growth management.
          </p>
          <ul style="color: #334155; font-size: 0.85rem; line-height: 1.8; margin-bottom: 1.5rem; padding-left: 1.2rem;">
            <li>Amazon &amp; Marketplace Management</li>
            <li>Shopify Store Setup &amp; Customization</li>
            <li>Product Listing Optimization &amp; SEO</li>
            <li>Inventory &amp; Operations Support</li>
            <li>Account Health Monitoring</li>
          </ul>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
        </div>

      </div>
    </div>
  </section>

  <!-- CTA Banner -->
  <section class="odoo-section-wrapper" style="padding: 4.5rem 1rem; background: var(--bg-surface); text-align: center;">
    <div class="container" style="max-width: 900px; margin: 0 auto;">
      <h2 style="font-size: 2.2rem; font-weight: 800; color: #0B2240; margin-bottom: 0.85rem;">
        Need a Tailored Service Package?
      </h2>
      <p style="color: #334155; font-size: 1.05rem; margin-bottom: 2rem;">
        Consult with our department leads to construct a focused roadmap for your business or learning goals.
      </p>
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="btn btn-primary" style="font-size: 1rem; padding: 0.75rem 2rem;">Request Consultation &rarr;</a>
    </div>
  </section>

  </main>

<?php
get_footer();