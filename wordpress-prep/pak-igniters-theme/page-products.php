<?php
/**
 * Template Name: Digital Products Page
 *
 * @package PakIgniters
 */

get_header();
?>

<style>
    /* Page-specific styles */
    .page-hero {
      background: var(--bg-surface);
      padding: 4rem 1rem;
      text-align: center;
      border-bottom: 1px solid var(--border-color);
    }
    .page-hero .hero-eyebrow {
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      color: var(--color-brand-gold);
      text-transform: uppercase;
      margin-bottom: 0.75rem;
      display: block;
    }
    .page-hero h1 {
      font-size: clamp(1.9rem, 4vw, 2.8rem);
      font-weight: 800;
      color: #0B2240;
      margin-bottom: 1rem;
      line-height: 1.2;
    }
    .page-hero .hero-subtitle {
      font-size: 1.05rem;
      color: #475569;
      max-width: 680px;
      margin: 0 auto;
      line-height: 1.7;
    }

    /* Who These Are For cards */
    .audience-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));
      gap: 1.5rem;
    }
    .audience-card {
      background: var(--bg-surface);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 2rem 1.5rem;
      text-align: center;
    }
    .audience-card .audience-icon {
      font-size: 2.4rem;
      margin-bottom: 0.75rem;
    }
    .audience-card h3 {
      color: #0B2240;
      font-size: 1.05rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }
    .audience-card p {
      font-size: 0.88rem;
      color: #475569;
      line-height: 1.6;
      margin: 0;
    }

    /* How To Get Products steps */
    .steps-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
      gap: 1.5rem;
      text-align: center;
    }
    .step-card {
      background: var(--bg-surface);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 2rem 1.5rem;
      position: relative;
    }
    .step-number {
      font-size: 2.5rem;
      font-weight: 900;
      color: var(--color-brand-gold);
      font-family: 'Montserrat', sans-serif;
      line-height: 1;
      margin-bottom: 0.75rem;
      opacity: 0.9;
    }
    .step-card h3 {
      color: #0B2240;
      font-size: 1rem;
      font-weight: 700;
      margin-bottom: 0.4rem;
    }
    .step-card p {
      font-size: 0.85rem;
      color: #475569;
      line-height: 1.6;
      margin: 0;
    }

    /* CTA section */
    .cta-section {
      text-align: center;
      padding: 4rem 1rem;
      background: var(--bg-surface);
      border-top: 1px solid var(--border-color);
    }
    .cta-section h2 {
      font-size: clamp(1.6rem, 3vw, 2.2rem);
      font-weight: 800;
      color: #0B2240;
      margin-bottom: 0.6rem;
    }
    .cta-section p {
      color: #475569;
      font-size: 1rem;
      margin-bottom: 2rem;
    }
  </style>
<main id="mainContent">

    <!-- ========================================================================
         PAGE HERO
         ======================================================================== -->
    <section class="page-hero">
      <span class="hero-eyebrow">RESOURCES &amp; TOOLKITS</span>
      <h1>Digital Products &amp; Practical Resources</h1>
      <p class="hero-subtitle">Ready-to-use digital assets, playbooks, and templates to accelerate your digital growth.</p>
    </section>

    <!-- ========================================================================
         PRODUCTS SECTION — 4 Product Cards (copied from index.html lines 520-565)
         ======================================================================== -->
    <section class="odoo-section-wrapper" id="products" style="padding: 5rem 1rem; background: var(--bg-surface);">
      <div class="container" style="max-width: 1200px; margin: 0 auto;">

        <div class="section-header" style="text-align: center; margin-bottom: 3.5rem;">
          <span class="section-eyebrow">RESOURCES &amp; TOOLKITS</span>
          <h2 class="section-title odoo-editable" style="font-size: 2.3rem; font-weight: 800; color: #0B2240; margin-bottom: 0.6rem;">
            Digital Products &amp; Practical Resources
          </h2>
          <p class="section-subtitle odoo-editable" style="color: #475569; max-width: 750px; margin: 0 auto;">
            Ready-to-use digital assets, playbooks, and templates engineered to accelerate your digital growth and business operations.
          </p>
        </div>

        <div class="products-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr)); gap: 1.5rem;">

          <!-- Product 1 -->
          <div class="product-card" style="background: var(--bg-main); border: 1px solid var(--border-color); padding: 1.75rem; border-radius: 12px; display: flex; flex-direction: column;">
            <div style="font-size: 2rem; margin-bottom: 0.75rem;">📊</div>
            <h3 class="product-title odoo-editable" style="color: #0B2240; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.4rem;">Marketing Strategy Playbook</h3>
            <p style="font-size: 0.85rem; color: #475569; line-height: 1.6; margin-bottom: 1.25rem;">Standard operating framework for multi-channel campaign planning, budgeting, and performance tracking.</p>
            <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
              <span style="font-size: 0.82rem; color: var(--color-brand-cyan); font-weight: 600;">Details on Request</span>
              <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
            </div>
          </div>

          <!-- Product 2 -->
          <div class="product-card" style="background: var(--bg-main); border: 1px solid var(--border-color); padding: 1.75rem; border-radius: 12px; display: flex; flex-direction: column;">
            <div style="font-size: 2rem; margin-bottom: 0.75rem;">📦</div>
            <h3 class="product-title odoo-editable" style="color: #0B2240; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.4rem;">E-Commerce Launch SOPs</h3>
            <p style="font-size: 0.85rem; color: #475569; line-height: 1.6; margin-bottom: 1.25rem;">Comprehensive checklist and process documentation for store setup, listing checks, and supplier verification.</p>
            <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
              <span style="font-size: 0.82rem; color: #24B47E; font-weight: 600;">Details on Request</span>
              <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
            </div>
          </div>

          <!-- Product 3 -->
          <div class="product-card" style="background: var(--bg-main); border: 1px solid var(--border-color); padding: 1.75rem; border-radius: 12px; display: flex; flex-direction: column;">
            <div style="font-size: 2rem; margin-bottom: 0.75rem;">📝</div>
            <h3 class="product-title odoo-editable" style="color: #0B2240; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.4rem;">Curated AI Prompt Library</h3>
            <p style="font-size: 0.85rem; color: #475569; line-height: 1.6; margin-bottom: 1.25rem;">Hand-tested prompt sequences for copywriters, sales professionals, researchers, and creative designers.</p>
            <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
              <span style="font-size: 0.82rem; color: var(--color-brand-gold); font-weight: 600;">Details on Request</span>
              <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
            </div>
          </div>

          <!-- Product 4 -->
          <div class="product-card" style="background: var(--bg-main); border: 1px solid var(--border-color); padding: 1.75rem; border-radius: 12px; display: flex; flex-direction: column;">
            <div style="font-size: 2rem; margin-bottom: 0.75rem;">🎨</div>
            <h3 class="product-title odoo-editable" style="color: #0B2240; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.4rem;">Social Media Creative Toolkit</h3>
            <p style="font-size: 0.85rem; color: #475569; line-height: 1.6; margin-bottom: 1.25rem;">Editable Canva and Figma design systems, carousel frameworks, and layout templates for online brands.</p>
            <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
              <span style="font-size: 0.82rem; color: #8B78E6; font-weight: 600;">Details on Request</span>
              <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ========================================================================
         WHO THESE ARE FOR — 3 Audience Cards
         ======================================================================== -->
    <section class="odoo-section-wrapper" id="audience" style="padding: 5rem 1rem; background: var(--bg-main);">
      <div class="container" style="max-width: 1100px; margin: 0 auto;">

        <div style="text-align: center; margin-bottom: 3rem;">
          <span class="section-eyebrow">IDEAL FOR</span>
          <h2 style="font-size: 2.1rem; font-weight: 800; color: #0B2240; margin-bottom: 0.5rem;">Who These Are For</h2>
          <p style="color: #475569; max-width: 600px; margin: 0 auto; font-size: 1rem; line-height: 1.7;">Our digital products are crafted for different stages and roles in the digital economy.</p>
        </div>

        <div class="audience-grid">

          <div class="audience-card">
            <div class="audience-icon">🚀</div>
            <h3>Startups &amp; Entrepreneurs</h3>
            <p>Kick-start operations with proven frameworks that eliminate guesswork and accelerate early traction.</p>
          </div>

          <div class="audience-card">
            <div class="audience-icon">📈</div>
            <h3>Digital Marketers</h3>
            <p>Plug-and-play tools for faster campaign execution, creative production, and performance reporting.</p>
          </div>

          <div class="audience-card">
            <div class="audience-icon">🎓</div>
            <h3>Students &amp; Freelancers</h3>
            <p>Learn with structured, battle-tested resources that mirror real client and agency workflows.</p>
          </div>

        </div>
      </div>
    </section>

    <!-- ========================================================================
         HOW TO GET PRODUCTS — 3 Steps
         ======================================================================== -->
    <section class="odoo-section-wrapper" id="how-to-get" style="padding: 5rem 1rem; background: var(--bg-surface); border-top: 1px solid var(--border-color);">
      <div class="container" style="max-width: 1000px; margin: 0 auto;">

        <div style="text-align: center; margin-bottom: 3rem;">
          <span class="section-eyebrow">PROCESS</span>
          <h2 style="font-size: 2.1rem; font-weight: 800; color: #0B2240; margin-bottom: 0.5rem;">How to Get Products</h2>
          <p style="color: #475569; max-width: 580px; margin: 0 auto; font-size: 1rem; line-height: 1.7;">Simple three-step process — browse, inquire, and receive your digital resource.</p>
        </div>

        <div class="steps-row">

          <div class="step-card">
            <div class="step-number">01</div>
            <h3>Browse &amp; Choose</h3>
            <p>Explore the product catalog and identify the resource that fits your current business or learning need.</p>
          </div>

          <div class="step-card">
            <div class="step-number">02</div>
            <h3>Send Inquiry</h3>
            <p>Reach out via our contact form with the product name and your requirements. Our team responds promptly.</p>
          </div>

          <div class="step-card">
            <div class="step-number">03</div>
            <h3>Receive &amp; Use</h3>
            <p>Get your digital product delivered securely and start applying it to your projects right away.</p>
          </div>

        </div>
      </div>
    </section>

    <!-- ========================================================================
         CTA — Interested in a Product?
         ======================================================================== -->
    <section class="cta-section">
      <div class="container" style="max-width: 700px; margin: 0 auto;">
        <span class="section-eyebrow">GET STARTED</span>
        <h2>Interested in a Product?</h2>
        <p>Tell us what you need and our team will guide you to the right resource for your goals.</p>
        <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-primary" style="font-size: 1rem; padding: 0.85rem 2.5rem;">Send Inquiry &rarr;</a>
      </div>
    </section>

  </main>

<?php
get_footer();