<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- ======================================================================
       AI CHATBOT FLOATING WIDGET
       ====================================================================== -->
  <div class="chat-btn-container">
    <button class="chat-trigger-btn" id="chatTriggerBtn" aria-label="Open AI Assistant">
      <svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z"/></svg>
      <span data-i18n="chatbot.triggerTitle">Chat with AI</span>
    </button>
  </div>

  <div class="chat-window" id="chatWindow" role="dialog" aria-labelledby="chatHeaderTitle">
    <div class="chat-header">
      <div class="chat-header-info">
        <div class="chat-avatar">AI</div>
        <div class="chat-title-group">
          <h4 id="chatHeaderTitle" data-i18n="chatbot.windowHeader">Igniter AI Assistant</h4>
          <div class="chat-status">
            <span class="chat-status-dot"></span>
            <span data-i18n="chatbot.onlineStatus">Online • Ready to Help</span>
          </div>
        </div>
      </div>
      <button class="chat-close-btn" id="chatCloseBtn" aria-label="Close Chat">
        <svg viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
      </button>
    </div>

    <div class="chat-body" id="chatMessages">
      <div class="chat-bubble bot" data-i18n="chatbot.greeting">
        Salam &amp; Welcome to PAK IGNITERS! How can I help you explore our departments, courses, or services today?
      </div>
      <div class="chat-suggestions" id="chatSuggestions">
        <button class="suggestion-chip">What courses are available?</button>
        <button class="suggestion-chip">Tell me about Digital Marketing</button>
        <button class="suggestion-chip">How does E-Commerce support work?</button>
        <button class="suggestion-chip">Contact details</button>
      </div>
    </div>

    <div class="chat-footer">
      <div class="chat-input-row">
        <input type="text" id="chatInput" class="chat-input" placeholder="Type your question here..." data-i18n="chatbot.inputPlaceholder">
        <button class="chat-send-btn" id="chatSendBtn" aria-label="Send Message">
          <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        </button>
      </div>
    </div>
  </div>

  <!-- ======================================================================
       DEEP NAVY FOOTER WITH SUBTLE ARCHITECTURAL SKYLINE
       ====================================================================== -->
  <footer class="site-footer">
    <!-- Subtle Architectural Skyline Silhouette -->
    <svg class="footer-skyline" viewBox="0 0 420 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <g stroke="#7DD3FC" stroke-width="1.5" fill="rgba(125,211,252,0.08)">
        <path d="M68 135 L78 30 L84 18 L90 30 L100 135 Z"/>
        <ellipse cx="84" cy="118" rx="22" ry="8"/>
        <rect x="132" y="70" width="8" height="65"/>
        <path d="M148 135 V82 H182 V135"/>
        <path d="M150 82 C150 62, 180 62, 180 82 Z"/>
        <path d="M188 135 V72 H242 V135"/>
        <path d="M192 72 C192 42, 238 42, 238 72 Z"/>
        <path d="M248 135 V82 H282 V135"/>
        <path d="M250 82 C250 62, 280 62, 280 82 Z"/>
        <rect x="292" y="70" width="8" height="65"/>
        <path d="M312 135 V90 L330 78 L348 90 V135 Z"/>
        <line x1="10" y1="135" x2="410" y2="135"/>
      </g>
    </svg>

    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-lockup">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/founder-emblem.png' ); ?>" alt="PAK IGNITERS Emblem" class="brand-emblem-img" style="border-color: #FFFFFF;">
            <div class="brand-text-stack">
              <span class="brand-name footer-brand-name" data-i18n="nav.brand">PAK IGNITERS</span>
              <span class="brand-tagline" data-i18n="nav.taglineMini">Unlock Your Potential</span>
            </div>
          </a>
          <p class="footer-brand-desc" data-i18n="footer.aboutText">
            A multi-department platform for learning, creating and business growth.
          </p>
          <p style="margin-top: 0.65rem; font-size: 0.84rem;">
            <a href="https://wa.me/923082481481" target="_blank" rel="noopener noreferrer" class="footer-link" style="color: #4ADE80; font-weight: 700;">&#128222; +92 308 2 481 481 (WhatsApp)</a>
          </p>
          <div class="footer-social-row">
            <a href="https://www.facebook.com/pakigniters" target="_blank" rel="noopener noreferrer" class="social-icon-btn" aria-label="Facebook">
              <svg viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
            </a>
            <a href="https://www.instagram.com/p/DfXXrH6FuLS/?img_index=4&obrf=MXZjNmcwbWxldjI3Ng==" target="_blank" rel="noopener noreferrer" class="social-icon-btn" aria-label="Instagram">
              <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zm0 10.162a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
            </a>
            <a href="https://wa.me/923082481481" target="_blank" rel="noopener noreferrer" class="social-icon-btn" aria-label="YouTube &amp; Video">
              <svg viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
            </a>
            <a href="mailto:info.pakigniters@gmail.com" class="social-icon-btn" aria-label="LinkedIn &amp; Business">
              <svg viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
            </a>
          </div>
        </div>

        <div class="footer-col">
          <h5 data-i18n="footer.quickLinksHeading">Quick Links</h5>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-link" data-i18n="nav.home">Home</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'about' ) ); ?>" class="footer-link" data-i18n="nav.about">About Us</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>" class="footer-link" data-i18n="nav.departments">Departments</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>" class="footer-link" data-i18n="nav.programs">Programs</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'services' ) ); ?>" class="footer-link" data-i18n="nav.services">Services</a></li>
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#collaborations" class="footer-link" data-i18n="nav.collaborations">Collaborations</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="footer-link" data-i18n="nav.contact">Contact Us</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h5 data-i18n="footer.divisionsHeading">Our Departments</h5>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#digital" class="footer-link" data-i18n="departments.digitalName">Pak Igniters Digital</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#commerce" class="footer-link" data-i18n="departments.commerceName">Pak Igniters Commerce</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#webstudio" class="footer-link" data-i18n="departments.webstudioName">Pak Igniters Web Studio</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#academy" class="footer-link" data-i18n="departments.academyName">Pak Igniters Academy</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#leadership" class="footer-link" data-i18n="departments.leadershipName">Pak Igniters Leadership</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#business" class="footer-link" data-i18n="departments.businessName">Pak Igniters Business Solutions</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h5 data-i18n="footer.programsHeading">Explore Programs</h5>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>#marketing" class="footer-link">Digital Marketing</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>#ecommerce" class="footer-link">E-Commerce (Shopify)</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>#webdev" class="footer-link">Web Development</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>" class="footer-link" data-i18n="footer.progFreelancing">Freelancing</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>" class="footer-link" data-i18n="footer.progBusiness">Business &amp; Leadership</a></li>
            <li><a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>" class="footer-link" data-i18n="footer.progAll">View All Programs</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span data-i18n="footer.copyright">&copy; 2026 Pak Igniters. All Rights Reserved.</span>
        <span><a href="<?php echo esc_url( pak_igniters_page_url( 'privacy' ) ); ?>" data-i18n="footer.privacy">Privacy Policy</a> &nbsp;|&nbsp; <a href="<?php echo esc_url( pak_igniters_page_url( 'privacy' ) ); ?>" data-i18n="footer.terms">Terms &amp; Conditions</a></span>
      </div>
    </div>
  </footer>

<?php wp_footer(); ?>
</body>
</html>