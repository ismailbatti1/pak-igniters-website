<?php
/**
 * Template Name: Courses & Programs Page
 *
 * @package PakIgniters
 */

get_header();
?>

<style>
    /* =====================================================================
       Courses Page — Page-scoped overrides only
       ===================================================================== */

    /* Ticker animation for this page */
    @keyframes marqueeTicker {
      0%   { transform: translateX(0); }
      100% { transform: translateX(-33.3333%); }
    }

    .courses-ticker-track {
      display: flex;
      white-space: nowrap;
      animation: marqueeTicker 30s linear infinite;
    }

    /* Page Hero */
    .courses-hero {
      background: var(--bg-surface);
      padding: 4rem 1rem;
      text-align: center;
      border-bottom: 1px solid var(--border-color);
    }

    .courses-hero .hero-eyebrow {
      display: inline-block;
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      color: var(--color-brand-gold);
      text-transform: uppercase;
      margin-bottom: 1rem;
    }

    .courses-hero h1 {
      font-size: clamp(1.9rem, 4vw, 3rem);
      font-weight: 900;
      color: #0B2240;
      margin: 0 auto 1rem auto;
      max-width: 820px;
      line-height: 1.2;
    }

    .courses-hero .hero-subtitle {
      font-size: 1.05rem;
      color: #475569;
      max-width: 700px;
      margin: 0 auto;
      line-height: 1.7;
    }

    /* Why Learn With Us cards */
    .why-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));
      gap: 1.5rem;
    }

    .why-card {
      background: var(--bg-surface);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 2rem 1.75rem;
      text-align: center;
    }

    .why-card .why-icon {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }

    .why-card h3 {
      color: #0B2240;
      font-size: 1.1rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }

    .why-card p {
      color: #475569;
      font-size: 0.88rem;
      line-height: 1.6;
      margin: 0;
    }
  </style>
<main id="mainContent">

    <!-- ========================================================================
         PAGE HERO
         ======================================================================== -->
    <section class="courses-hero">
      <div class="container">
        <span class="hero-eyebrow">ACADEMY &bull; SKILL DEVELOPMENT</span>
        <h1>Professional Courses &amp; Training Programs</h1>
        <p class="hero-subtitle">Curriculum designed for real practical competence, guided by experienced practitioners.</p>
      </div>
    </section>

    <!-- ========================================================================
         COURSES SECTION
         ======================================================================== -->
    <section class="odoo-section-wrapper" id="courses" style="padding: 5rem 1rem; background: var(--bg-main);">
      <div class="container" style="max-width: 1200px; margin: 0 auto;">

        <!-- Section Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 1.5rem; flex-wrap: wrap; margin-bottom: 3rem;">
          <div>
            <span class="section-eyebrow">PAK IGNITERS ACADEMY</span>
            <h2 class="section-title odoo-editable" style="font-size: 2.2rem; font-weight: 800; color: #0B2240; margin-bottom: 0.4rem;">
              Professional Courses &amp; Training Programs
            </h2>
            <p class="section-subtitle odoo-editable" style="color: #475569;">
              Curriculum designed for real practical competence, guided by experienced practitioners.
            </p>
          </div>
          <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire for Admissions &rarr;</a>
        </div>

        <div class="courses-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: 1.5rem;">

          <!-- Course 1 -->
          <div id="marketing" class="course-card" style="background: var(--bg-surface); border: 1px solid var(--border-color); padding: 1.75rem; border-radius: 12px; display: flex; flex-direction: column;">
            <span style="align-self: flex-start; font-size: 0.72rem; font-weight: 700; color: var(--color-brand-cyan); background: rgba(40,120,185,0.18); padding: 0.25rem 0.6rem; border-radius: 4px; margin-bottom: 1rem;">Upcoming Cohort</span>
            <div style="font-size: 2.2rem; margin-bottom: 0.75rem;">📈</div>
            <h3 class="course-title odoo-editable" style="color: #0B2240; font-size: 1.15rem; font-weight: 700; margin-bottom: 0.5rem;">Digital Marketing &amp; Meta Ads</h3>
            <p style="color: #475569; font-size: 0.85rem; line-height: 1.6; margin-bottom: 1.25rem;">Comprehensive training in performance ads, campaign structuring, pixel tracking, and client reporting.</p>
            <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
              <span style="font-size: 0.82rem; color: var(--color-brand-gold); font-weight: 600;">Details on Request</span>
              <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
            </div>
          </div>

          <!-- Course 2 -->
          <div class="course-card" style="background: var(--bg-surface); border: 1px solid var(--border-color); padding: 1.75rem; border-radius: 12px; display: flex; flex-direction: column;">
            <span style="align-self: flex-start; font-size: 0.72rem; font-weight: 700; color: #24B47E; background: rgba(36,180,126,0.18); padding: 0.25rem 0.6rem; border-radius: 4px; margin-bottom: 1rem;">Upcoming Cohort</span>
            <div style="font-size: 2.2rem; margin-bottom: 0.75rem;">🤖</div>
            <h3 class="course-title odoo-editable" style="color: #0B2240; font-size: 1.15rem; font-weight: 700; margin-bottom: 0.5rem;">AI Tools for Productivity &amp; Content</h3>
            <p style="color: #475569; font-size: 0.85rem; line-height: 1.6; margin-bottom: 1.25rem;">Practical prompt engineering, automated workflows, and generative tools for professional workplace efficiency.</p>
            <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
              <span style="font-size: 0.82rem; color: var(--color-brand-gold); font-weight: 600;">Details on Request</span>
              <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
            </div>
          </div>

          <!-- Course 3 -->
          <div id="ecommerce" class="course-card" style="background: var(--bg-surface); border: 1px solid var(--border-color); padding: 1.75rem; border-radius: 12px; display: flex; flex-direction: column;">
            <span style="align-self: flex-start; font-size: 0.72rem; font-weight: 700; color: var(--color-brand-gold); background: rgba(242,181,68,0.18); padding: 0.25rem 0.6rem; border-radius: 4px; margin-bottom: 1rem;">Upcoming Cohort</span>
            <div style="font-size: 2.2rem; margin-bottom: 0.75rem;">🛒</div>
            <h3 class="course-title odoo-editable" style="color: #0B2240; font-size: 1.15rem; font-weight: 700; margin-bottom: 0.5rem;">E-Commerce &amp; Store Operations</h3>
            <p style="color: #475569; font-size: 0.85rem; line-height: 1.6; margin-bottom: 1.25rem;">Hands-on store launching, sourcing fundamentals, marketplace operations, and order lifecycle management.</p>
            <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
              <span style="font-size: 0.82rem; color: var(--color-brand-gold); font-weight: 600;">Details on Request</span>
              <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
            </div>
          </div>

          <!-- Course 4 -->
          <div id="webdev" class="course-card" style="background: var(--bg-surface); border: 1px solid var(--border-color); padding: 1.75rem; border-radius: 12px; display: flex; flex-direction: column;">
            <span style="align-self: flex-start; font-size: 0.72rem; font-weight: 700; color: #8B78E6; background: rgba(139,120,230,0.18); padding: 0.25rem 0.6rem; border-radius: 4px; margin-bottom: 1rem;">Upcoming Cohort</span>
            <div style="font-size: 2.2rem; margin-bottom: 0.75rem;">💻</div>
            <h3 class="course-title odoo-editable" style="color: #0B2240; font-size: 1.15rem; font-weight: 700; margin-bottom: 0.5rem;">Web Development &amp; WordPress</h3>
            <p style="color: #475569; font-size: 0.85rem; line-height: 1.6; margin-bottom: 1.25rem;">Designing responsive modern websites, theme configuration, security practices, and live client deployment.</p>
            <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
              <span style="font-size: 0.82rem; color: var(--color-brand-gold); font-weight: 600;">Details on Request</span>
              <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ========================================================================
         WHY LEARN WITH US
         ======================================================================== -->
    <section class="odoo-section-wrapper" style="padding: 5rem 1rem; background: var(--bg-main); border-top: 1px solid var(--border-color);">
      <div class="container" style="max-width: 1100px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 3rem;">
          <span class="section-eyebrow">OUR ADVANTAGE</span>
          <h2 style="font-size: 2.1rem; font-weight: 800; color: #0B2240; margin-bottom: 0.5rem;">Why Learn With Us?</h2>
          <p style="color: #475569; font-size: 1rem; max-width: 600px; margin: 0 auto; line-height: 1.7;">
            Everything we teach is grounded in real execution — not theory alone.
          </p>
        </div>

        <div class="why-grid">

          <!-- Card 1 -->
          <div class="why-card">
            <div class="why-icon">🎯</div>
            <h3>Practical Curriculum</h3>
            <p>Real projects, live mentorship, and industry-relevant tools that prepare you for the professional world from day one.</p>
          </div>

          <!-- Card 2 -->
          <div class="why-card">
            <div class="why-icon">👨‍🏫</div>
            <h3>Expert Instructors</h3>
            <p>Practitioners with real client experience who bring proven methods, case studies, and in-field know-how into every session.</p>
          </div>

          <!-- Card 3 -->
          <div class="why-card">
            <div class="why-icon">📜</div>
            <h3>Verified Completion</h3>
            <p>Certificate upon successful course completion — a credential that reflects genuine competence and dedication.</p>
          </div>

        </div>
      </div>
    </section>

    <!-- ========================================================================
         CTA SECTION
         ======================================================================== -->
    <section class="odoo-section-wrapper" style="padding: 5rem 1rem; background: var(--bg-surface); text-align: center; border-top: 1px solid var(--border-color);">
      <div class="container" style="max-width: 700px; margin: 0 auto;">
        <span class="section-eyebrow">ENROLMENT OPEN</span>
        <h2 style="font-size: 2.4rem; font-weight: 900; color: #0B2240; margin-bottom: 1rem; line-height: 1.2;">
          Ready to Enroll?
        </h2>
        <p style="color: #475569; font-size: 1.05rem; line-height: 1.7; margin-bottom: 2rem;">
          Take the next step in your professional journey. Our admissions team is ready to guide you through the right course for your goals.
        </p>
        <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-primary" style="font-size: 1rem; padding: 0.85rem 2.2rem;">
          Apply for Admission &rarr;
        </a>
      </div>
    </section>

  </main>

<?php
get_footer();