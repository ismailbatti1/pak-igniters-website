<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="siteHeader">
    <div class="top-announcement-bar" aria-label="Announcements">
      <div class="container announcement-inner">
        <div class="announcement-left">
          <span class="announcement-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="m3 11 18-5v12L3 14v-3z"/>
              <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
            </svg>
          </span>
          <span class="announcement-label" data-i18n="announcement.label">Announcements:</span>
          <span class="announcement-pill" data-i18n="announcement.badge">New Batch Starting!</span>
          <span class="announcement-text" data-i18n="announcement.text">Admissions Open for Digital, E-Commerce &amp; Web Development Programs</span>
        </div>
        <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="announcement-cta" data-i18n="announcement.cta">Apply Now &rarr;</a>
      </div>
    </div>

    <div class="nav-bar-wrapper">
      <div class="container nav-container">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-wrapper" aria-label="PAK IGNITERS Home">
          <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/founder-emblem.png' ); ?>" alt="PAK IGNITERS Emblem" class="brand-emblem-img">
          <div class="brand-text-stack">
            <span class="brand-name" data-i18n="nav.brand">PAK IGNITERS</span>
            <span class="brand-tagline" data-i18n="nav.taglineMini">Unlock Your Potential</span>
          </div>
        </a>

        <ul class="nav-menu" id="navMenu">
          <li class="nav-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link <?php echo ( is_front_page() ) ? 'active' : ''; ?>" data-i18n="nav.home">Home</a></li>
          <li class="nav-item">
            <a href="<?php echo esc_url( pak_igniters_page_url( 'about' ) ); ?>" class="nav-link <?php echo is_page('about') ? 'active' : ''; ?>">
              <span data-i18n="nav.about">About</span>
              <svg class="nav-chevron" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </a>
            <ul class="nav-dropdown">
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'about' ) ); ?>" data-i18n="nav.aboutSub1">About Pak Igniters</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'about' ) ); ?>#vision" data-i18n="nav.aboutSub2">Mission &amp; Vision</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'about' ) ); ?>#leadership" data-i18n="nav.aboutSub3">Founder &amp; Leadership</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>" class="nav-link <?php echo is_page(array('departments','divisions')) ? 'active' : ''; ?>">
              <span data-i18n="nav.departments">Departments</span>
              <svg class="nav-chevron" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </a>
            <ul class="nav-dropdown">
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>" data-i18n="nav.deptAll">All 6 Departments</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#digital" data-i18n="departments.digitalName">Pak Igniters Digital</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#commerce" data-i18n="departments.commerceName">Pak Igniters Commerce</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#webstudio" data-i18n="departments.webstudioName">Pak Igniters Web Studio</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#academy" data-i18n="departments.academyName">Pak Igniters Academy</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#leadership" data-i18n="departments.leadershipName">Pak Igniters Leadership</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'departments' ) ); ?>#business" data-i18n="departments.businessName">Pak Igniters Business Solutions</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>" class="nav-link <?php echo is_page(array('courses','programs')) ? 'active' : ''; ?>">
              <span data-i18n="nav.programs">Programs</span>
              <svg class="nav-chevron" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </a>
            <ul class="nav-dropdown">
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>" data-i18n="nav.progAll">All Training Programs</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>#ecommerce">E-Commerce (Shopify &amp; Local)</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>#marketing">Digital Marketing (Complete)</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'courses' ) ); ?>#webdev">Web Development (WordPress)</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url( pak_igniters_page_url( 'services' ) ); ?>" class="nav-link <?php echo is_page(array('services','products')) ? 'active' : ''; ?>">
              <span data-i18n="nav.services">Services</span>
              <svg class="nav-chevron" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </a>
            <ul class="nav-dropdown">
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'services' ) ); ?>" data-i18n="nav.servAll">All Services</a></li>
              <li><a href="<?php echo esc_url( pak_igniters_page_url( 'products' ) ); ?>" data-i18n="nav.prodAll">Digital Products &amp; Toolkits</a></li>
            </ul>
          </li>
          <li class="nav-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>#collaborations" class="nav-link" data-i18n="nav.collaborations">Collaborations</a></li>
          <li class="nav-item"><a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="nav-link <?php echo is_page('contact') ? 'active' : ''; ?>" data-i18n="nav.contact">Contact</a></li>
          <li class="mobile-drawer-cta">
            <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-primary" style="width: 100%;" data-i18n="nav.getQuote">Get a Quote &rarr;</a>
          </li>
        </ul>

        <div class="nav-actions">
          <button class="lang-toggle-btn" id="langToggleBtn" title="Switch Language / زبان تبدیل کریں" aria-label="Toggle Language">
            <svg viewBox="0 0 24 24">
              <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>
            </svg>
            <span class="lang-label" data-i18n="nav.langSwitch">اردو</span>
          </button>

          <a href="<?php echo esc_url( pak_igniters_page_url( 'contact' ) ); ?>" class="btn btn-primary header-desktop-cta" data-i18n="nav.getQuote">Get a Quote &rarr;</a>

          <button class="mobile-toggle" id="mobileMenuBtn" aria-label="Open Mobile Menu">
            <svg viewBox="0 0 24 24"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>
          </button>
        </div>
      </div>
    </div>
  </header>