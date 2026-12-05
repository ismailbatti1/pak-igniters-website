<?php
/**
 * Template Name: Contact Page
 *
 * @package PakIgniters
 */

get_header();
?>

<style>
    /* ---- Quick Contact Cards ---- */
    .quick-contact-section {
      padding: 4rem 1rem;
      background: var(--bg-main);
    }
    .quick-contact-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
      gap: 1.5rem;
      max-width: 900px;
      margin: 0 auto;
    }
    .quick-contact-card {
      background: var(--bg-surface);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 2rem 1.5rem;
      text-align: center;
      transition: transform 0.2s ease, border-color 0.2s ease;
    }
    .quick-contact-card:hover {
      transform: translateY(-4px);
      border-color: var(--color-brand-gold);
    }
    .quick-contact-card .qc-icon {
      font-size: 2.2rem;
      margin-bottom: 0.75rem;
      display: block;
    }
    .quick-contact-card h4 {
      color: #0B2240;
      font-size: 1rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }
    .quick-contact-card a,
    .quick-contact-card p {
      color: #475569;
      font-size: 0.9rem;
      text-decoration: none;
      line-height: 1.5;
      display: block;
    }
    .quick-contact-card a:hover {
      color: var(--color-brand-gold);
    }

    /* ---- Page Hero ---- */
    .page-hero {
      padding: 4rem 1rem;
      background: var(--bg-surface);
      text-align: center;
      border-bottom: 1px solid var(--border-color);
    }
    .page-hero .section-eyebrow {
      display: inline-block;
      margin-bottom: 1rem;
    }
    .page-hero h1 {
      font-size: clamp(1.8rem, 4vw, 2.8rem);
      font-weight: 800;
      color: #0B2240;
      margin-bottom: 1rem;
      line-height: 1.2;
    }
    .page-hero p {
      color: #475569;
      max-width: 680px;
      margin: 0 auto;
      font-size: 1.05rem;
      line-height: 1.7;
    }
  </style>
<main id="mainContent">

    <!-- ========================================================================
         Page Hero
         ======================================================================== -->
    <section class="page-hero">
      <span class="section-eyebrow">GET IN TOUCH</span>
      <h1>Contact Us &amp; Start Your Journey</h1>
      <p>Whether you need a business quote, course admission, or general inquiry — our team responds promptly.</p>
    </section>

    <!-- ========================================================================
         Contact Section (Tabs + Form + Info Card) — copied from index.html
         ======================================================================== -->
    <section class="contact-section odoo-section-wrapper" id="contact" style="padding: 5.5rem 1rem; background: var(--bg-surface);">
      <div class="container" style="max-width: 1100px; margin: 0 auto;">

        <div class="section-header" style="text-align: center; margin-bottom: 3rem;">
          <span class="section-eyebrow" data-i18n="contact.eyebrow">GET IN TOUCH</span>
          <h2 class="section-title odoo-editable" style="font-size: 2.4rem; font-weight: 800; color: #0B2240; margin-bottom: 0.5rem;" data-i18n="contact.title">
            Contact Us &amp; Start Your Journey
          </h2>
          <p class="section-subtitle odoo-editable" style="color: #475569; max-width: 700px; margin: 0 auto;" data-i18n="contact.subtitle">
            Whether you need a business quote, course admission, or general inquiry — our team responds promptly.
          </p>
        </div>

        <!-- 3 Inquiry Tabs -->
        <div class="enquiry-tabs" id="enquiryTypeTabs" style="display: flex; justify-content: center; gap: 0.75rem; margin-bottom: 2.5rem; flex-wrap: wrap;">
          <button class="enquiry-tab active" data-enquiry="business" id="tabBusiness" data-i18n="contact.tabBusiness">
            💼 Business Inquiry
          </button>
          <button class="enquiry-tab" data-enquiry="course" id="tabCourse" data-i18n="contact.tabCourse">
            🎓 Course Admission
          </button>
          <button class="enquiry-tab" data-enquiry="general" id="tabGeneral" data-i18n="contact.tabGeneral">
            🤝 General Inquiry
          </button>
        </div>

        <div class="contact-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 2.5rem;">

          <!-- Direct Contact Info Card -->
          <div class="contact-info-card" style="background: var(--bg-main); padding: 2.5rem; border-radius: 12px; border: 1px solid var(--border-color);">
            <h3 style="color: #0B2240; font-size: 1.35rem; font-weight: 800; margin-bottom: 1.25rem;" data-i18n="contact.directChannels">Direct Channels</h3>

            <div style="margin-bottom: 1.5rem;">
              <div style="font-size: 0.8rem; color: var(--color-brand-gold); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem;" data-i18n="contact.helplineLabel">Official Helpline</div>
              <a href="https://wa.me/923082481481" target="_blank" rel="noopener noreferrer" style="color: #0B2240; font-size: 1.1rem; font-weight: 700; text-decoration: none;">+92 308 2 481 481</a>
            </div>

            <div style="margin-bottom: 1.5rem;">
              <div style="font-size: 0.8rem; color: var(--color-brand-cyan); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem;" data-i18n="contact.whatsappLabel">WhatsApp Instant Connect</div>
              <a href="https://wa.me/923082481481" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem; margin-top: 0.35rem; background: #25D366; color: #FFFFFF; border: none;">
                <span data-i18n="contact.whatsappBtn">💬 Chat on WhatsApp</span>
              </a>
            </div>

            <div style="margin-bottom: 1.5rem;">
              <div style="font-size: 0.8rem; color: #24B47E; font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem;" data-i18n="contact.emailLabel">Official Inquiries Email</div>
              <a href="mailto:info.pakigniters@gmail.com" style="color: #334155; font-size: 0.95rem; text-decoration: none;">info.pakigniters@gmail.com</a>
            </div>

            <div style="border-top: 1px solid var(--border-color); padding-top: 1.25rem; margin-top: 1.5rem;">
              <div style="font-size: 0.8rem; color: #475569; margin-bottom: 0.25rem;" data-i18n="contact.officeLabel">Main Office</div>
              <p style="color: #334155; font-size: 0.88rem; line-height: 1.6; margin: 0;">Pakistan &bull; Serving Clients Globally</p>
            </div>
          </div>

          <!-- Secure Form Submission with Privacy Policy Consent -->
          <div class="contact-form-card" style="background: var(--bg-main); padding: 2.5rem; border-radius: 12px; border: 1px solid var(--border-color);">
            <form id="contactForm" action="https://formsubmit.co/info.pakigniters@gmail.com" method="POST" class="contact-form">
              <!-- FormSubmit Configurations -->
              <input type="hidden" name="_cc" value="info.pakigniters@gmail.com">
              <input type="hidden" name="_captcha" value="false">
              <input type="hidden" name="_template" value="table">
              <input type="hidden" name="_subject" id="formSubjectInput" value="New Business Inquiry - PAK IGNITERS">
              <input type="hidden" name="enquiry_type" id="formEnquiryType" value="business">

              <div class="form-group" style="margin-bottom: 1.2rem;">
                <label for="contactName" style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 0.4rem;" data-i18n="contact.nameLabel">Full Name *</label>
                <input type="text" id="contactName" name="name" required placeholder="Your full name" style="width: 100%; padding: 0.75rem 1rem; border-radius: 6px; background: var(--bg-surface); border: 1px solid var(--border-color); color: #0B2240; font-size: 0.9rem;">
              </div>

              <div class="form-row" style="margin-bottom: 1.2rem;">
                <div class="form-group">
                  <label for="contactEmail" style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 0.4rem;" data-i18n="contact.emailFieldLabel">Email Address *</label>
                  <input type="email" id="contactEmail" name="email" required placeholder="name@example.com" style="width: 100%; padding: 0.75rem 1rem; border-radius: 6px; background: var(--bg-surface); border: 1px solid var(--border-color); color: #0B2240; font-size: 0.9rem;">
                </div>
                <div class="form-group">
                  <label for="contactPhone" style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 0.4rem;" data-i18n="contact.phoneLabel">WhatsApp / Phone *</label>
                  <input type="tel" id="contactPhone" name="phone" required placeholder="+92 3XX XXXXXXX" style="width: 100%; padding: 0.75rem 1rem; border-radius: 6px; background: var(--bg-surface); border: 1px solid var(--border-color); color: #0B2240; font-size: 0.9rem;">
                </div>
              </div>

              <div class="form-group" style="margin-bottom: 1.2rem;">
                <label for="contactSubject" style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 0.4rem;" data-i18n="contact.serviceLabel">Service or Requirement *</label>
                <select id="contactSubject" name="service" required style="width: 100%; padding: 0.75rem 1rem; border-radius: 6px; background: var(--bg-surface); border: 1px solid var(--border-color); color: #0B2240; font-size: 0.9rem;">
                  <option value="Digital Marketing &amp; Performance Ads">Digital Marketing &amp; Performance Ads</option>
                  <option value="E-Commerce Store &amp; Marketplace Management">E-Commerce Store &amp; Marketplace Management</option>
                  <option value="Web Studio &amp; Creative Development">Web Studio &amp; Creative Development</option>
                  <option value="Academy Skill Courses &amp; Admissions">Academy Skill Courses &amp; Admissions</option>
                  <option value="Teacher &amp; Institutional Leadership">Teacher &amp; Institutional Leadership</option>
                  <option value="Business Solutions &amp; Automation">Business Solutions &amp; Automation</option>
                  <option value="Other Corporate Inquiry">Other Corporate Inquiry</option>
                </select>
              </div>

              <div class="form-group" style="margin-bottom: 1.2rem;">
                <label for="contactMessage" style="display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 0.4rem;" data-i18n="contact.msgLabel">Your Message / Requirements *</label>
                <textarea id="contactMessage" name="message" rows="4" required placeholder="Tell us about your project, goals, or the course you want to join..." style="width: 100%; padding: 0.75rem 1rem; border-radius: 6px; background: var(--bg-surface); border: 1px solid var(--border-color); color: #0B2240; font-size: 0.9rem; resize: vertical;"></textarea>
              </div>

              <!-- Privacy Policy Consent Checkbox -->
              <div class="privacy-consent-group" style="display: flex; align-items: flex-start; gap: 0.65rem; margin-bottom: 1.5rem; text-align: left;">
                <input type="checkbox" id="privacyConsent" name="privacy_consent" required style="margin-top: 3px; cursor: pointer; width: 18px; height: 18px; accent-color: var(--color-brand-cyan); flex-shrink: 0;">
                <label for="privacyConsent" style="font-size: 0.82rem; color: #334155; line-height: 1.5; cursor: pointer;">
                  I agree to the <a href="<?php echo esc_url( pak_igniters_page_url( 'privacy' ) ); ?>" target="_blank" style="color: var(--color-brand-cyan); text-decoration: underline;">Privacy Policy</a> and consent to being contacted by PAK IGNITERS regarding my inquiry. *
                </label>
              </div>

              <button type="submit" class="btn btn-primary" id="formSubmitBtn" style="width: 100%; padding: 0.85rem; font-size: 1rem; font-weight: 700; cursor: pointer;" data-i18n="contact.submitBtn">Send Inquiry &rarr;</button>
              <div id="formStatusMsg" style="display: none; margin-top: 1rem; font-size: 0.9rem; text-align: center;"></div>
            </form>
          </div>

        </div>
      </div>
    </section>

    <!-- ========================================================================
         Quick Contact Cards
         ======================================================================== -->
    <section class="quick-contact-section">
      <div class="container" style="max-width: 1100px; margin: 0 auto;">
        <div class="section-header" style="text-align: center; margin-bottom: 2.5rem;">
          <span class="section-eyebrow">REACH US DIRECTLY</span>
          <h2 style="font-size: 1.8rem; font-weight: 800; color: #0B2240; margin-top: 0.5rem;">Quick Contact</h2>
        </div>
        <div class="quick-contact-grid">

          <!-- Call Us -->
          <div class="quick-contact-card">
            <span class="qc-icon">📞</span>
            <h4>Call Us</h4>
            <a href="https://wa.me/923082481481" target="_blank" rel="noopener noreferrer">+92 308 2 481 481</a>
            <p style="margin-top: 0.4rem; font-size: 0.8rem;">Mon – Sat, 9am – 7pm PKT</p>
          </div>

          <!-- WhatsApp -->
          <div class="quick-contact-card">
            <span class="qc-icon">💬</span>
            <h4>WhatsApp</h4>
            <a href="https://wa.me/923082481481" target="_blank" rel="noopener noreferrer">Chat Instantly</a>
            <p style="margin-top: 0.4rem; font-size: 0.8rem;">wa.me/923082481481</p>
          </div>

          <!-- Email -->
          <div class="quick-contact-card">
            <span class="qc-icon">✉️</span>
            <h4>Email</h4>
            <a href="mailto:info.pakigniters@gmail.com">info.pakigniters@gmail.com</a>
            <p style="margin-top: 0.4rem; font-size: 0.8rem;">We reply within 24 hours</p>
          </div>

        </div>
      </div>
    </section>

  </main>

<?php
get_footer();