<?php
/**
 * Template Name: Departments Page
 *
 * @package PakIgniters
 */

get_header();
?>

<main id="mainContent">

  <!-- ========================================================================
       Page Hero — Simple, Non-Full-Screen
       ======================================================================== -->
  <section style="padding: 4rem 1rem; background: var(--bg-surface); border-bottom: 1px solid var(--border-color); text-align: center;">
    <div class="container" style="max-width: 900px; margin: 0 auto;">
      <span class="section-eyebrow">STRUCTURE &amp; EXCELLENCE</span>
      <h1 style="font-size: 2.6rem; font-weight: 800; color: #0B2240; margin: 0.75rem 0 1rem 0; line-height: 1.2;">
        Our Six Specialized Departments
      </h1>
      <p style="font-size: 1.05rem; line-height: 1.8; color: #475569; max-width: 750px; margin: 0 auto;">
        Every department operates with dedicated specialists while remaining united under the PAK IGNITERS master brand standards.
      </p>
    </div>
  </section>

  <!-- ========================================================================
       Divisions Grid — All 6 Division Cards (Exact copy from index.html)
       ======================================================================== -->
  <section class="divisions-section" style="padding: 5.5rem 1rem; background: var(--bg-surface);">
    <div class="container">

      <div class="divisions-grid" id="divisionsContainer" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 1.75rem;">

        <!-- Department 01: PAK IGNITERS DIGITAL -->
        <div class="division-card" style="border-top: 4px solid #2878B9; background: var(--bg-main); padding: 2rem; border-radius: 12px; display: flex; flex-direction: column;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; color: #2878B9; text-transform: uppercase;">A PAK IGNITERS DEPARTMENT</span>
            <span style="font-size: 0.8rem; font-weight: 700; color: #64748B;">DIV 01</span>
          </div>
          <h3 style="font-size: 1.35rem; font-weight: 800; color: #0B2240; margin-bottom: 0.25rem;">PAK IGNITERS DIGITAL</h3>
          <div style="font-size: 0.88rem; font-weight: 600; color: #2878B9; margin-bottom: 0.75rem;">Digital Marketing &amp; Growth Services</div>
          <p style="font-style: italic; font-size: 0.85rem; color: #334155; margin-bottom: 1rem;">"Your Business. Our Digital Growth."</p>
          <ul style="list-style: none; padding: 0; margin: 0 0 1.5rem 0; font-size: 0.85rem; color: #475569; line-height: 1.8;">
            <li>&bull; Social media strategy &amp; campaign management</li>
            <li>&bull; Meta &amp; paid ads campaign management</li>
            <li>&bull; Content calendars &amp; creative copywriting</li>
            <li>&bull; SEO &amp; website content optimization</li>
            <li>&bull; Lead funnels &amp; conversion optimization</li>
          </ul>
          <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
            <span style="font-size: 0.78rem; color: #475569;">Lead: Specialist Growth Team</span>
            <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
          </div>
        </div>

        <!-- Department 02: PAK IGNITERS COMMERCE -->
        <div class="division-card" style="border-top: 4px solid #24B47E; background: var(--bg-main); padding: 2rem; border-radius: 12px; display: flex; flex-direction: column;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; color: #24B47E; text-transform: uppercase;">A PAK IGNITERS DEPARTMENT</span>
            <span style="font-size: 0.8rem; font-weight: 700; color: #64748B;">DIV 02</span>
          </div>
          <h3 style="font-size: 1.35rem; font-weight: 800; color: #0B2240; margin-bottom: 0.25rem;">PAK IGNITERS COMMERCE</h3>
          <div style="font-size: 0.88rem; font-weight: 600; color: #24B47E; margin-bottom: 0.75rem;">E-Commerce Store &amp; Marketplace Management</div>
          <p style="font-style: italic; font-size: 0.85rem; color: #334155; margin-bottom: 1rem;">"Turn Online Stores into Growing Businesses."</p>
          <ul style="list-style: none; padding: 0; margin: 0 0 1.5rem 0; font-size: 0.85rem; color: #475569; line-height: 1.8;">
            <li>&bull; Amazon, eBay, Etsy &amp; local marketplace ops</li>
            <li>&bull; Shopify &amp; WooCommerce store management</li>
            <li>&bull; Product research &amp; competitor analysis</li>
            <li>&bull; Product listing creation &amp; catalog SEO</li>
            <li>&bull; Account health monitoring &amp; reporting</li>
          </ul>
          <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
            <span style="font-size: 0.78rem; color: #475569;">Operations: Commerce Specialists</span>
            <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
          </div>
        </div>

        <!-- Department 03: PAK IGNITERS WEB STUDIO -->
        <div class="division-card" style="border-top: 4px solid #8B78E6; background: var(--bg-main); padding: 2rem; border-radius: 12px; display: flex; flex-direction: column;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; color: #8B78E6; text-transform: uppercase;">A PAK IGNITERS DEPARTMENT</span>
            <span style="font-size: 0.8rem; font-weight: 700; color: #64748B;">DIV 03</span>
          </div>
          <h3 style="font-size: 1.35rem; font-weight: 800; color: #0B2240; margin-bottom: 0.25rem;">PAK IGNITERS WEB STUDIO</h3>
          <div style="font-size: 0.88rem; font-weight: 600; color: #8B78E6; margin-bottom: 0.75rem;">Web Development &amp; Creative Production</div>
          <p style="font-style: italic; font-size: 0.85rem; color: #334155; margin-bottom: 1rem;">"Design. Develop. Deliver."</p>
          <ul style="list-style: none; padding: 0; margin: 0 0 1.5rem 0; font-size: 0.85rem; color: #475569; line-height: 1.8;">
            <li>&bull; Brand identity &amp; graphic design systems</li>
            <li>&bull; Corporate websites &amp; custom landing pages</li>
            <li>&bull; WordPress, Shopify &amp; JAMStack development</li>
            <li>&bull; UI/UX wireframing &amp; interface design</li>
            <li>&bull; Short-form video editing &amp; motion graphics</li>
          </ul>
          <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
            <span style="font-size: 0.78rem; color: #475569;">Lead: Creative &amp; Tech Team</span>
            <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
          </div>
        </div>

        <!-- Department 04: PAK IGNITERS ACADEMY -->
        <div class="division-card" style="border-top: 4px solid #F2B544; background: var(--bg-main); padding: 2rem; border-radius: 12px; display: flex; flex-direction: column;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; color: #F2B544; text-transform: uppercase;">A PAK IGNITERS DEPARTMENT</span>
            <span style="font-size: 0.8rem; font-weight: 700; color: #64748B;">DIV 04</span>
          </div>
          <h3 style="font-size: 1.35rem; font-weight: 800; color: #0B2240; margin-bottom: 0.25rem;">PAK IGNITERS ACADEMY</h3>
          <div style="font-size: 0.88rem; font-weight: 600; color: #F2B544; margin-bottom: 0.75rem;">Professional Skills &amp; Career Development</div>
          <p style="font-style: italic; font-size: 0.85rem; color: #334155; margin-bottom: 1rem;">"Learn Skills. Build Your Future."</p>
          <ul style="list-style: none; padding: 0; margin: 0 0 1.5rem 0; font-size: 0.85rem; color: #475569; line-height: 1.8;">
            <li>&bull; Graphic design &amp; creative software tools</li>
            <li>&bull; Digital marketing &amp; performance ads</li>
            <li>&bull; Web development &amp; modern CMS</li>
            <li>&bull; AI tools &amp; workplace productivity workflows</li>
            <li>&bull; Freelancing proposals &amp; client communication</li>
          </ul>
          <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
            <span style="font-size: 0.78rem; color: #475569;">Academy Directorate</span>
            <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
          </div>
        </div>

        <!-- Department 05: PAK IGNITERS LEADERSHIP -->
        <div class="division-card" style="border-top: 4px solid #E47B62; background: var(--bg-main); padding: 2rem; border-radius: 12px; display: flex; flex-direction: column;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; color: #E47B62; text-transform: uppercase;">A PAK IGNITERS DEPARTMENT</span>
            <span style="font-size: 0.8rem; font-weight: 700; color: #64748B;">DIV 05</span>
          </div>
          <h3 style="font-size: 1.35rem; font-weight: 800; color: #0B2240; margin-bottom: 0.25rem;">PAK IGNITERS LEADERSHIP</h3>
          <div style="font-size: 0.88rem; font-weight: 600; color: #E47B62; margin-bottom: 0.75rem;">Teacher Development, Parenting &amp; Human Growth</div>
          <p style="font-style: italic; font-size: 0.85rem; color: #334155; margin-bottom: 1rem;">"Empowering Those Who Shape the Future."</p>
          <ul style="list-style: none; padding: 0; margin: 0 0 1.5rem 0; font-size: 0.85rem; color: #475569; line-height: 1.8;">
            <li>&bull; Teacher professional development &amp; modern pedagogy</li>
            <li>&bull; AI &amp; digital tools for active classrooms</li>
            <li>&bull; Positive parenting workshops &amp; youth guidance</li>
            <li>&bull; Institutional training for schools &amp; colleges</li>
            <li>&bull; Executive leadership &amp; public speaking</li>
          </ul>
          <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
            <span style="font-size: 0.78rem; color: #475569;">Patron: Mirza Usman Ghani</span>
            <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
          </div>
        </div>

        <!-- Department 06: PAK IGNITERS BUSINESS SOLUTIONS -->
        <div class="division-card" style="border-top: 4px solid #3974C6; background: var(--bg-main); padding: 2rem; border-radius: 12px; display: flex; flex-direction: column;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; color: #3974C6; text-transform: uppercase;">A PAK IGNITERS DEPARTMENT</span>
            <span style="font-size: 0.8rem; font-weight: 700; color: #64748B;">DIV 06</span>
          </div>
          <h3 style="font-size: 1.35rem; font-weight: 800; color: #0B2240; margin-bottom: 0.25rem;">PAK IGNITERS BUSINESS SOLUTIONS</h3>
          <div style="font-size: 0.88rem; font-weight: 600; color: #3974C6; margin-bottom: 0.75rem;">Business Strategy, Automation &amp; Technology</div>
          <p style="font-style: italic; font-size: 0.85rem; color: #334155; margin-bottom: 1rem;">"Smarter Systems. Better Business."</p>
          <ul style="list-style: none; padding: 0; margin: 0 0 1.5rem 0; font-size: 0.85rem; color: #475569; line-height: 1.8;">
            <li>&bull; Business digitization roadmaps &amp; SOP planning</li>
            <li>&bull; CRM setup, lead tracking &amp; sales automation</li>
            <li>&bull; WhatsApp Business API &amp; customer chat funnels</li>
            <li>&bull; Workflow automation using no-code &amp; AI tools</li>
            <li>&bull; Corporate advisory &amp; team technology training</li>
          </ul>
          <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
            <span style="font-size: 0.78rem; color: #475569;">Lead: Solutions Architects</span>
            <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" style="font-size: 0.85rem;">Inquire &rarr;</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ========================================================================
       Post-Grid CTA Section
       ======================================================================== -->
  <section style="padding: 4rem 1rem; background: var(--bg-main); border-top: 1px solid var(--border-color); text-align: center;">
    <div class="container" style="max-width: 800px; margin: 0 auto;">
      <span class="section-eyebrow">READY TO WORK WITH US?</span>
      <h2 style="font-size: 2rem; font-weight: 800; color: #0B2240; margin: 0.75rem 0 1rem 0;">
        One Brand. Six Expert Teams. Infinite Possibilities.
      </h2>
      <p style="font-size: 1rem; line-height: 1.8; color: #475569; margin-bottom: 2rem;">
        Whether you need digital marketing, an e-commerce engine, creative design, skill training, leadership development, or business automation — PAK IGNITERS has a dedicated department ready to serve you.
      </p>
      <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-secondary">&larr; Back to Home</a>
        <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-primary">Get in Touch &rarr;</a>
      </div>
    </div>
  </section>

  </main>

<?php
get_footer();