<?php
/**
 * Front Page Template
 *
 * @package PakIgniters
 */

get_header();
?>

<main id="mainContent">

    <!-- ====================================================================
         HERO BANNER
         ==================================================================== -->
    <section class="hero-banner" id="home">
      <div class="container">
        <div class="hero-inner">
          <div class="hero-eyebrow-row">
            <span class="hero-eyebrow-text" data-i18n="hero.eyebrow">Learn . Create . Earn . Lead</span>
            <span class="hero-eyebrow-line" aria-hidden="true"></span>
          </div>

          <h1 class="hero-title-main" data-i18n="hero.titleHtml">
            Pakistan's Platform for
            <span class="hero-accent-cyan">Skills, Business &amp;</span>
            Digital Growth
          </h1>

          <p class="hero-subtitle-text" data-i18n="hero.descriptionHtml">
            Empowering Pakistan's youth, <span class="gold-brush">businesses</span> and professionals with practical training, digital solutions and real growth opportunities.
          </p>

          <div class="hero-actions">
            <a href="#departments" class="btn btn-primary" data-i18n="hero.ctaDepartments">Explore Our Departments &rarr;</a>
            <button type="button" class="hero-btn-play" id="watchIntroBtn">
              <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
              <span data-i18n="hero.ctaIntro">Watch Introduction</span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         4-PILLAR FEATURE STRIP
         ==================================================================== -->
    <section class="pillars-strip" aria-label="Core Pillars">
      <div class="container">
        <div class="pillars-grid">
          <div class="pillar-item">
            <div class="pillar-icon learn" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
              </svg>
            </div>
            <div>
              <div class="pillar-title" data-i18n="pillars.learnTitle">Learn</div>
              <div class="pillar-desc" data-i18n="pillars.learnDesc">In-Demand Skills</div>
            </div>
          </div>

          <div class="pillar-item">
            <div class="pillar-icon create" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                <polyline points="2 17 12 22 22 17"/>
                <polyline points="2 12 12 17 22 12"/>
              </svg>
            </div>
            <div>
              <div class="pillar-title" data-i18n="pillars.createTitle">Create</div>
              <div class="pillar-desc" data-i18n="pillars.createDesc">Digital Solutions</div>
            </div>
          </div>

          <div class="pillar-item">
            <div class="pillar-icon earn" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3v18h18"/>
                <path d="m19 9-5 5-4-4-3 3"/>
              </svg>
            </div>
            <div>
              <div class="pillar-title" data-i18n="pillars.earnTitle">Earn</div>
              <div class="pillar-desc" data-i18n="pillars.earnDesc">Real Opportunities</div>
            </div>
          </div>

          <div class="pillar-item">
            <div class="pillar-icon lead" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
              </svg>
            </div>
            <div>
              <div class="pillar-title" data-i18n="pillars.leadTitle">Lead</div>
              <div class="pillar-desc" data-i18n="pillars.leadDesc">Your Own Growth</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         OUR DEPARTMENTS (6 Pastel Cards)
         ==================================================================== -->
    <section class="departments-section" id="departments">
      <div class="container">
        <div class="section-heading-decorated">
          <div class="heading-with-lines">
            <h2 data-i18n="departments.heading">Our Departments</h2>
          </div>
          <p class="section-subheading" data-i18n="departments.subheading">
            A complete ecosystem of training, services and business solutions under one brand.
          </p>
        </div>

        <div class="dept-cards-grid">
          <a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#digital" class="dept-card dept-digital">
            <div class="dept-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m3 11 18-5v12L3 14v-3z"/>
                <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
              </svg>
            </div>
            <h3 class="dept-card-title" data-i18n="departments.digitalName">Pak Igniters Digital</h3>
            <p class="dept-card-desc" data-i18n="departments.digitalDesc">Digital Marketing &amp; Growth Services</p>
            <span class="dept-card-arrow" aria-hidden="true">&rarr;</span>
          </a>

          <a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#commerce" class="dept-card dept-commerce">
            <div class="dept-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="8" cy="21" r="1"/>
                <circle cx="19" cy="21" r="1"/>
                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
              </svg>
            </div>
            <h3 class="dept-card-title" data-i18n="departments.commerceName">Pak Igniters Commerce</h3>
            <p class="dept-card-desc" data-i18n="departments.commerceDesc">E-Commerce &amp; Online Business</p>
            <span class="dept-card-arrow" aria-hidden="true">&rarr;</span>
          </a>

          <a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#webstudio" class="dept-card dept-webstudio">
            <div class="dept-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="16 18 22 12 16 6"/>
                <polyline points="8 6 2 12 8 18"/>
                <line x1="14" y1="4" x2="10" y2="20"/>
              </svg>
            </div>
            <h3 class="dept-card-title" data-i18n="departments.webstudioName">Pak Igniters Web Studio</h3>
            <p class="dept-card-desc" data-i18n="departments.webstudioDesc">Website &amp; Web Development</p>
            <span class="dept-card-arrow" aria-hidden="true">&rarr;</span>
          </a>

          <a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#academy" class="dept-card dept-academy">
            <div class="dept-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
              </svg>
            </div>
            <h3 class="dept-card-title" data-i18n="departments.academyName">Pak Igniters Academy</h3>
            <p class="dept-card-desc" data-i18n="departments.academyDesc">Practical Training &amp; Professional Courses</p>
            <span class="dept-card-arrow" aria-hidden="true">&rarr;</span>
          </a>

          <a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#leadership" class="dept-card dept-leadership">
            <div class="dept-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
              </svg>
            </div>
            <h3 class="dept-card-title" data-i18n="departments.leadershipName">Pak Igniters Leadership</h3>
            <p class="dept-card-desc" data-i18n="departments.leadershipDesc">Leadership &amp; Personal Growth</p>
            <span class="dept-card-arrow" aria-hidden="true">&rarr;</span>
          </a>

          <a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#business" class="dept-card dept-business">
            <div class="dept-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
              </svg>
            </div>
            <h3 class="dept-card-title" data-i18n="departments.businessName">Pak Igniters Business Solutions</h3>
            <p class="dept-card-desc" data-i18n="departments.businessDesc">End-to-End Business Support &amp; Consulting</p>
            <span class="dept-card-arrow" aria-hidden="true">&rarr;</span>
          </a>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         EXPLORE OUR PROGRAMS
         ==================================================================== -->
    <section class="programs-section" id="programs">
      <div class="container">
        <div class="programs-layout">
          <div class="programs-intro">
            <h2 data-i18n="programs.heading">Explore Our Programs</h2>
            <p data-i18n="programs.subheading">Industry-relevant training programs designed for real skills, practical experience and career growth.</p>
            <a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>" class="btn btn-primary" data-i18n="programs.cta">View All Programs &rarr;</a>
          </div>

          <div class="programs-grid">
            <a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>#ecommerce" class="program-card">
              <div class="program-thumb">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/program-ecommerce.jpg' ); ?>" alt="E-Commerce Shopify and Local Program">
              </div>
              <div class="program-body">
                <h3 data-i18n="programs.ecomTitle">E-Commerce<br>(Shopify &amp; Local)</h3>
                <div class="program-meta">
                  <span class="program-meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span data-i18n="programs.ecomDuration">4-6 Weeks</span>
                  </span>
                  <span class="program-meta-item">
                    <svg viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="14" width="4" height="7" rx="1"/><rect x="10" y="9" width="4" height="12" rx="1"/><rect x="17" y="4" width="4" height="17" rx="1"/></svg>
                    <span data-i18n="programs.ecomLevel">Intermediate</span>
                  </span>
                </div>
              </div>
            </a>

            <a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>#marketing" class="program-card">
              <div class="program-thumb">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/program-marketing.jpg' ); ?>" alt="Digital Marketing Complete Program">
              </div>
              <div class="program-body">
                <h3 data-i18n="programs.mktTitle">Digital Marketing<br>(Complete)</h3>
                <div class="program-meta">
                  <span class="program-meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span data-i18n="programs.mktDuration">8 Weeks</span>
                  </span>
                  <span class="program-meta-item">
                    <svg viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="14" width="4" height="7" rx="1"/><rect x="10" y="9" width="4" height="12" rx="1"/><rect x="17" y="4" width="4" height="17" rx="1"/></svg>
                    <span data-i18n="programs.mktLevel">Beginner to Advanced</span>
                  </span>
                </div>
              </div>
            </a>

            <a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>#webdev" class="program-card">
              <div class="program-thumb">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/program-webdev.jpg' ); ?>" alt="Web Development WordPress Program">
              </div>
              <div class="program-body">
                <h3 data-i18n="programs.webTitle">Web Development<br>(WordPress)</h3>
                <div class="program-meta">
                  <span class="program-meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span data-i18n="programs.webDuration">8-10 Weeks</span>
                  </span>
                  <span class="program-meta-item">
                    <svg viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="14" width="4" height="7" rx="1"/><rect x="10" y="9" width="4" height="12" rx="1"/><rect x="17" y="4" width="4" height="17" rx="1"/></svg>
                    <span data-i18n="programs.webLevel">Beginner to Advanced</span>
                  </span>
                </div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         RECOGNIZED FOR IMPACT & COLLABORATIONS BANNER
         ==================================================================== -->
    <section class="impact-section" id="collaborations">
      <div class="container">
        <div class="impact-banner">
          <div class="impact-left">
            <div class="impact-trophy" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                <path d="M4 22h16"/>
                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
              </svg>
            </div>
            <div>
              <h2 data-i18n="impact.headingHtml">Recognized for <em>Impact</em></h2>
              <p data-i18n="impact.subheading">Our work, training and initiatives are trusted by leading platforms and partners.</p>
            </div>
          </div>

          <div class="impact-right">
            <div class="collab-heading" data-i18n="impact.collabHeading">In Collaboration with</div>
            <div class="collab-logos">
              <div class="bano-qabil-lockup" aria-label="Bano Qabil">
                <span class="bano-qabil-mark">bq</span>
                <span class="bano-qabil-text">Bano<br>Qabil</span>
              </div>
              <span class="collab-divider" aria-hidden="true"></span>
              <div class="brand-lockup">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/founder-emblem.png' ); ?>" alt="Pak Igniters Emblem" class="brand-emblem-img">
                <div class="brand-text-stack" style="text-align: left;">
                  <span class="brand-name" style="font-size: 1.05rem;" data-i18n="nav.brand">PAK IGNITERS</span>
                  <span class="brand-tagline" style="font-size: 0.5rem;" data-i18n="nav.taglineMini">Unlock Your Potential</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         WHY CHOOSE PAK IGNITERS?
         ==================================================================== -->
    <section class="why-choose-section">
      <div class="container">
        <div class="why-choose-layout">
          <h2 class="why-choose-heading" data-i18n="whyChoose.headingHtml">Why Choose<br>Pak Igniters?</h2>
          <div class="why-choose-grid">
            <div class="why-item">
              <div class="why-icon navy" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"/>
                  <circle cx="12" cy="12" r="6"/>
                  <circle cx="12" cy="12" r="2"/>
                </svg>
              </div>
              <div class="why-label" data-i18n="whyChoose.item1">Practical &amp;<br>Result-Oriented</div>
            </div>

            <div class="why-item">
              <div class="why-icon cyan" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                  <polyline points="2 17 12 22 22 17"/>
                  <polyline points="2 12 12 17 22 12"/>
                </svg>
              </div>
              <div class="why-label" data-i18n="whyChoose.item2">Integrated<br>Training &amp; Services</div>
            </div>

            <div class="why-item">
              <div class="why-icon gold" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                  <circle cx="9" cy="7" r="4"/>
                  <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
              </div>
              <div class="why-label" data-i18n="whyChoose.item3">Experienced<br>Team &amp; Mentors</div>
            </div>

            <div class="why-item">
              <div class="why-icon gold" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M3 18v-6a9 9 0 0 1 18 0v6"/>
                  <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/>
                </svg>
              </div>
              <div class="why-label" data-i18n="whyChoose.item4">Ongoing<br>Support &amp; Guidance</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         DUAL ACTION STRIP: GET IN TOUCH & SUBSCRIBE FOR UPDATES
         ==================================================================== -->
    <section class="dual-action-section">
      <div class="container">
        <div class="dual-action-grid">
          <div class="action-card touch">
            <div class="action-card-left">
              <div class="action-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
              </div>
              <div>
                <h3 data-i18n="actions.touchTitle">Get in Touch</h3>
                <p data-i18n="actions.touchDesc">Tell us about your goals. Our team will get back to you shortly.</p>
              </div>
            </div>
            <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-navy" data-i18n="actions.touchBtn">Contact Us &rarr;</a>
          </div>

          <div class="action-card subscribe">
            <div class="action-card-left">
              <div class="action-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect width="20" height="16" x="2" y="4" rx="2"/>
                  <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                </svg>
              </div>
              <div>
                <h3 data-i18n="actions.subTitle">Subscribe for Updates</h3>
                <p data-i18n="actions.subDesc">Get the latest programs, offers and announcements from Pak Igniters.</p>
                <div class="subscribe-status" id="subscribeStatus"></div>
              </div>
            </div>
            <form class="subscribe-form" id="subscribeForm">
              <input type="email" id="subscribeEmail" placeholder="Enter your email address" data-i18n="actions.subPlaceholder" required aria-label="Email address">
              <button type="submit" class="btn btn-primary" data-i18n="actions.subBtn">Subscribe &rarr;</button>
            </form>
          </div>
        </div>
      </div>
    </section>

  </main>

<!-- ======================================================================
       INTRODUCTION OVERVIEW MODAL
       ====================================================================== -->
  <div class="intro-modal-backdrop" id="introModal" role="dialog" aria-modal="true" aria-labelledby="introModalTitle">
    <div class="intro-modal-card">
      <button type="button" class="intro-modal-close" id="introModalClose" aria-label="Close">&times;</button>
      <span class="section-eyebrow" data-i18n="modal.eyebrow">PAK IGNITERS ECOSYSTEM</span>
      <h2 id="introModalTitle" style="font-family: var(--font-heading); font-size: 1.5rem; font-weight: 800; color: #0B2240; margin-bottom: 0.75rem;" data-i18n="modal.title">
        Learn. Create. Earn. Lead.
      </h2>
      <p style="color: #475569; font-size: 0.95rem; line-height: 1.65; margin-bottom: 1.25rem;" data-i18n="modal.descHtml">
        Founded by <strong>Mirza Usman Ghani</strong>, PAK IGNITERS unites 6 specialized departments — Digital Marketing, Commerce, Web Studio, Academy, Leadership, and Business Solutions — helping learners master real-world skills and businesses scale globally.
      </p>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.75rem; margin-bottom: 1.5rem;">
        <div style="background: #F4F7FB; padding: 0.9rem; border-radius: 10px;">
          <strong style="color: #0B2240; display: block; font-size: 0.9rem;" data-i18n="modal.card1Title">6 Specialized Departments</strong>
          <span style="font-size: 0.8rem; color: #475569;" data-i18n="modal.card1Desc">From training to enterprise delivery</span>
        </div>
        <div style="background: #EAF6FD; padding: 0.9rem; border-radius: 10px;">
          <strong style="color: #0B2240; display: block; font-size: 0.9rem;" data-i18n="modal.card2Title">Direct WhatsApp</strong>
          <a href="https://wa.me/923082481481" target="_blank" rel="noopener noreferrer" style="font-size: 0.85rem; color: #0082BA; font-weight: 700; text-decoration: none;">+92 308 2 481 481</a>
        </div>
      </div>
      <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>" class="btn btn-primary" data-i18n="modal.ctaPrograms">Explore Programs &rarr;</a>
        <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-secondary" data-i18n="modal.ctaContact">Contact Admissions</a>
      </div>
    </div>
  </div>

  

<?php
get_footer();