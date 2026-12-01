/**
 * PAK IGNITERS - MAIN APPLICATION CONTROLLER
 * Coordinates UI/UX, Dynamic Division Rendering, Bilingual Switching & Form Validation
 */

(function () {
  "use strict";

  // Application State
  const state = {
    currentLang: "en",
    activeDivisionFilter: "all"
  };

  // DOM Elements cache
  let langToggleBtn, mobileMenuBtn, navMenu, siteHeader, divisionsContainer, divisionTabsContainer, contactForm, formAlert;

  /**
   * Helper to set deeply nested property in an object
   */
  function setNestedProp(obj, path, value) {
    if (!obj || !path) return;
    const parts = path.split(".");
    let curr = obj;
    for (let i = 0; i < parts.length - 1; i++) {
      if (!curr[parts[i]]) curr[parts[i]] = {};
      curr = curr[parts[i]];
    }
    curr[parts[parts.length - 1]] = value;
  }

  /**
   * Universal Visual Overrides Engine:
   * Applies all edited texts, images, and buttons to the live website instantly!
   */
  function syncCmsContent() {
  const CURRENT_BUILD_VERSION = "2026.12.01.v6";
  if (localStorage.getItem("pak_igniters_build_ver") !== CURRENT_BUILD_VERSION) {
    localStorage.removeItem("pak_igniters_published_snapshot_html");
    localStorage.removeItem("pak_igniters_nav_menu_html");
    localStorage.removeItem("pak_igniters_published_overrides");
    localStorage.setItem("pak_igniters_build_ver", CURRENT_BUILD_VERSION);
  }

    try {
      // 0. Restore Navigation Menu if saved
      const savedMenu = localStorage.getItem("pak_igniters_nav_menu_html");
      const menuEl = document.getElementById("navMenu");
      if (savedMenu && menuEl) {
        menuEl.innerHTML = savedMenu;
      }

      // 0.1 Restore Full Section Snapshot (all added blocks & order)
      const savedSnapshot = localStorage.getItem("pak_igniters_published_snapshot_html");
      const urlParams = new URLSearchParams(window.location.search);
      const isStudio = urlParams.get("edit") === "true";
      if (savedSnapshot && !isStudio) {
        const existingSections = document.querySelectorAll("section");
        if (existingSections.length > 0) {
          const footer = document.querySelector("footer");
          existingSections.forEach(s => s.remove());
          const wrapper = document.createElement("div");
          wrapper.innerHTML = savedSnapshot;
          while (wrapper.firstChild) {
            if (footer) {
              footer.parentNode.insertBefore(wrapper.firstChild, footer);
            } else {
              document.body.appendChild(wrapper.firstChild);
            }
          }
        }
      }

      const raw = localStorage.getItem("pak_igniters_published_overrides") || 
                  localStorage.getItem("pak_igniters_draft_overrides") || 
                  localStorage.getItem("pak_igniters_published_content");
      if (!raw) return;

      const data = JSON.parse(raw);

      // 1. Apply Text Overrides into in-memory dictionary
      if (data.texts && window.PAK_IGNITERS_CONTENT) {
        Object.keys(data.texts).forEach(key => {
          const val = data.texts[key];
          if (window.PAK_IGNITERS_CONTENT.en) setNestedProp(window.PAK_IGNITERS_CONTENT.en, key, val);
          if (window.PAK_IGNITERS_CONTENT.ur) setNestedProp(window.PAK_IGNITERS_CONTENT.ur, key, val);

          // Direct DOM elements matching [data-i18n]
          document.querySelectorAll(`[data-i18n="${key}"]`).forEach(el => {
            if (el.tagName === "INPUT" || el.tagName === "TEXTAREA") {
              el.setAttribute("placeholder", val);
            } else {
              el.innerHTML = val;
            }
          });
        });
      }

      // Also support legacy elements array if present
      if (Array.isArray(data.elements)) {
        data.elements.forEach(item => {
          if (item.key) {
            document.querySelectorAll(`[data-i18n="${item.key}"]`).forEach(el => {
              el.innerHTML = item.html || item.text;
              if (item.href) el.setAttribute("href", item.href);
            });
            if (window.PAK_IGNITERS_CONTENT) {
              if (window.PAK_IGNITERS_CONTENT.en) setNestedProp(window.PAK_IGNITERS_CONTENT.en, item.key, item.text || item.html);
              if (window.PAK_IGNITERS_CONTENT.ur) setNestedProp(window.PAK_IGNITERS_CONTENT.ur, item.key, item.text || item.html);
            }
          }
        });
      }

      // 2. Apply Image Overrides
      if (data.images) {
        Object.keys(data.images).forEach(sel => {
          const imgData = data.images[sel];
          const el = document.querySelector(sel) || document.getElementById(sel);
          if (el) {
            if (el.tagName === "IMG") {
              el.src = imgData.src;
              if (imgData.alt) el.alt = imgData.alt;
            } else {
              let existingImg = el.querySelector("img");
              if (!existingImg) {
                el.innerHTML = `<img src="${imgData.src}" alt="${imgData.alt || 'Asset'}" style="max-width:100%;max-height:100%;object-fit:contain;border-radius:6px;">`;
              } else {
                existingImg.src = imgData.src;
                if (imgData.alt) existingImg.alt = imgData.alt;
              }
            }
          }
        });
      }

      // 3. Apply Button Overrides
      if (data.buttons) {
        Object.keys(data.buttons).forEach(btnKey => {
          const bData = data.buttons[btnKey];
          const btn = document.querySelector(btnKey) || document.querySelector(`[data-i18n="${btnKey}"]`);
          if (btn) {
            if (bData.text) btn.textContent = bData.text;
            if (bData.href && btn.tagName === "A") btn.setAttribute("href", bData.href);
            if (bData.style) {
              btn.classList.remove("btn-primary", "btn-secondary");
              btn.classList.add(bData.style);
            }
          }
        });
      }
    } catch (e) {
      console.warn("Visual overrides sync error:", e);
    }
  }

  function initApp() {
    langToggleBtn = document.getElementById("langToggleBtn");
    mobileMenuBtn = document.getElementById("mobileMenuBtn");
    navMenu = document.getElementById("navMenu");
    siteHeader = document.getElementById("siteHeader");
    divisionsContainer = document.getElementById("divisionsContainer");
    divisionTabsContainer = document.getElementById("divisionTabsContainer");
    contactForm = document.getElementById("contactForm");
    formAlert = document.getElementById("formAlert");

    // Sync content from CMS (published or draft preview)
    syncCmsContent();

    // Load saved language or default to English
    const savedLang = localStorage.getItem("pak_igniters_lang") || "en";
    setLanguage(savedLang);

    // Listen for storage events (e.g. published from another tab)
    window.addEventListener("storage", (e) => {
      if (e.key === "pak_igniters_published_content" || e.key === "pak_igniters_draft_content") {
        syncCmsContent();
        setLanguage(state.currentLang);
      }
    });

    window.addEventListener("pak_igniters_content_published", () => {
      syncCmsContent();
      setLanguage(state.currentLang);
    });

    // Event Listeners
    if (langToggleBtn) {
      langToggleBtn.addEventListener("click", () => {
        const nextLang = state.currentLang === "en" ? "ur" : "en";
        setLanguage(nextLang);
      });
    }

    
    if (mobileMenuBtn && navMenu) {
      mobileMenuBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        navMenu.classList.toggle("show");
        const isOpen = navMenu.classList.contains("show");
        mobileMenuBtn.setAttribute("aria-expanded", isOpen);
      });

      // Close menu when clicking outside
      document.addEventListener("click", (e) => {
        if (navMenu.classList.contains("show") && !navMenu.contains(e.target) && e.target !== mobileMenuBtn && !mobileMenuBtn.contains(e.target)) {
          navMenu.classList.remove("show");
          mobileMenuBtn.setAttribute("aria-expanded", "false");
        }
      });
    }

    // Close mobile menu on link or CTA click
    document.querySelectorAll(".nav-link, .mobile-drawer-cta .btn").forEach(link => {
      link.addEventListener("click", () => {
        if (navMenu) {
          navMenu.classList.remove("show");
          if (mobileMenuBtn) mobileMenuBtn.setAttribute("aria-expanded", "false");
        }
      });
    });


    // Header scroll background change
    window.addEventListener("scroll", () => {
      if (window.scrollY > 40) {
        siteHeader.classList.add("scrolled");
      } else {
        siteHeader.classList.remove("scrolled");
      }
    });

    // Division Filter Tabs
    if (divisionTabsContainer) {
      divisionTabsContainer.addEventListener("click", (e) => {
        const btn = e.target.closest(".division-tab-btn");
        if (!btn) return;
        const filter = btn.getAttribute("data-filter");
        setActiveDivisionFilter(filter);
      });
    }

    // Enquiry Type Tabs (Business vs Course vs General)
    const enquiryTabs = document.getElementById("enquiryTypeTabs");
    if (enquiryTabs) {
      enquiryTabs.addEventListener("click", (e) => {
        const btn = e.target.closest("button[data-enquiry]");
        if (!btn) return;
        enquiryTabs.querySelectorAll("button").forEach(b => {
          b.classList.remove("active");
          b.removeAttribute("style");
        });
        btn.classList.add("active");
        
        const type = btn.getAttribute("data-enquiry");
        const hiddenField = document.getElementById("formEnquiryType") || document.getElementById("enquiryTypeInput");
        const subjectField = document.getElementById("formSubjectInput");
        const serviceSelect = document.getElementById("contactSubject");
        
        if (type === "business") {
          if (hiddenField) hiddenField.value = "business";
          if (subjectField) subjectField.value = "New Business Inquiry - PAK IGNITERS";
          if (serviceSelect) serviceSelect.value = "Digital Marketing & Performance Ads";
        } else if (type === "course") {
          if (hiddenField) hiddenField.value = "course";
          if (subjectField) subjectField.value = "New Course Admission Inquiry - PAK IGNITERS";
          if (serviceSelect) serviceSelect.value = "Academy Skill Courses & Admissions";
        } else {
          if (hiddenField) hiddenField.value = "general";
          if (subjectField) subjectField.value = "New General Contact Inquiry - PAK IGNITERS";
          if (serviceSelect) serviceSelect.value = "Other Corporate Inquiry";
        }
      });
    }

    // Subscribe for Updates Form
    const subscribeForm = document.getElementById("subscribeForm");
    if (subscribeForm) {
      subscribeForm.addEventListener("submit", (e) => {
        e.preventDefault();
        const emailInput = document.getElementById("subscribeEmail");
        const statusEl = document.getElementById("subscribeStatus");
        const email = emailInput ? emailInput.value.trim() : "";
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
          if (statusEl) {
            statusEl.style.display = "block";
            statusEl.style.color = "#DC2626";
            statusEl.textContent = "Please enter a valid email address.";
          }
          return;
        }
        try {
          const subs = JSON.parse(localStorage.getItem("pak_igniters_subscribers") || "[]");
          if (!subs.includes(email)) subs.push(email);
          localStorage.setItem("pak_igniters_subscribers", JSON.stringify(subs));
        } catch (err) {}
        fetch("https://formsubmit.co/ajax/info.pakigniters@gmail.com", {
          method: "POST",
          headers: { "Content-Type": "application/json", "Accept": "application/json" },
          body: JSON.stringify({ _subject: "New Newsletter Subscriber - PAK IGNITERS", email })
        }).catch(() => {});
        if (statusEl) {
          statusEl.style.display = "block";
          statusEl.style.color = "#15803D";
          statusEl.textContent = "Subscribed! You'll receive our latest programs and updates.";
        }
        subscribeForm.reset();
      });
    }

    // Watch Introduction Modal
    const watchIntroBtn = document.getElementById("watchIntroBtn");
    const introModal = document.getElementById("introModal");
    const introModalClose = document.getElementById("introModalClose");
    if (watchIntroBtn && introModal) {
      watchIntroBtn.addEventListener("click", () => introModal.classList.add("open"));
      if (introModalClose) {
        introModalClose.addEventListener("click", () => introModal.classList.remove("open"));
      }
      introModal.addEventListener("click", (e) => {
        if (e.target === introModal) introModal.classList.remove("open");
      });
    }

    // Contact Form Validation & Handler
    if (contactForm) {
      contactForm.addEventListener("submit", handleFormSubmission);
    }
  }

  /**
   * Set and apply language throughout the entire DOM
   */
  function setLanguage(lang) {
    if (!window.PAK_IGNITERS_CONTENT || !window.PAK_IGNITERS_CONTENT[lang]) {
      console.warn("Language dictionary not found:", lang);
      return;
    }

    state.currentLang = lang;
    localStorage.setItem("pak_igniters_lang", lang);

    const dict = window.PAK_IGNITERS_CONTENT[lang];
    const isRtl = lang === "ur";

    // Set document HTML attributes
    document.documentElement.lang = lang;
    document.documentElement.dir = isRtl ? "rtl" : "ltr";

    // Update document title and meta description
    document.title = dict.meta.title;
    const metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc) metaDesc.setAttribute("content", dict.meta.description);

    // Update Language Toggle Button label
    if (langToggleBtn) {
      const labelSpan = langToggleBtn.querySelector(".lang-label");
      if (labelSpan) labelSpan.textContent = dict.nav.langSwitch;
    }

    // Update all elements with data-i18n (preserving user overrides)
    document.querySelectorAll("[data-i18n]").forEach(el => {
      const keyPath = el.getAttribute("data-i18n");
      const val = resolveKeyPath(dict, keyPath);
      if (val) {
        if (el.tagName === "INPUT" || el.tagName === "TEXTAREA") {
          el.setAttribute("placeholder", val);
        } else {
          el.innerHTML = val;
        }
      }
    });

    // Update chatbot suggestion chips
    const suggestionChips = document.querySelectorAll("#chatSuggestions .suggestion-chip");
    if (dict.chatbot && Array.isArray(dict.chatbot.suggestions) && suggestionChips.length > 0) {
      suggestionChips.forEach((chip, idx) => {
        if (dict.chatbot.suggestions[idx]) {
          chip.textContent = dict.chatbot.suggestions[idx];
        }
      });
    }

    // Render Division Cards
    renderDivisions();

    // Render Team Collaboration Members
    renderTeamMembers();

    // Re-apply all visual overrides on top of newly rendered dynamic sections
    syncCmsContent();
  }

  /**
   * Resolve nested key path e.g. "hero.headline"
   */
  function resolveKeyPath(obj, path) {
    return path.split(".").reduce((acc, part) => acc && acc[part], obj);
  }

  /**
   * Render the 6 official divisions
   */
  function renderDivisions() {
    if (!divisionsContainer) return;
    const dict = window.PAK_IGNITERS_CONTENT[state.currentLang];
    const items = dict.divisions.items;

    const filtered = state.activeDivisionFilter === "all"
      ? items
      : items.filter(item => item.id === state.activeDivisionFilter);

    divisionsContainer.innerHTML = "";

    filtered.forEach(item => {
      const card = document.createElement("div");
      card.className = "division-card";
      card.id = item.id;
      const cleanBadge = (item.badge || "").replace(/^#[0-9A-Fa-f]{3,8}\s*•\s*/, "");
      const cleanLead = (item.leadRole || "").replace(/^Department Lead:\s*/i, "");

      const featuresHtml = item.features
        .map(feat => `
          <li class="division-feature-item">
            <svg class="feature-check-icon" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
            </svg>
            <span>${feat}</span>
          </li>
        `).join("");

      card.innerHTML = `
        <div class="division-card-top">
          <div class="division-badge-row">
            <span class="division-pill" style="border-left: 3px solid ${item.color || '#0FA3E0'};">${cleanBadge}</span>
            <div class="division-icon-box" style="color: ${item.color || '#0FA3E0'};">
              ${getDivisionIcon(item.id)}
            </div>
          </div>
          <span class="division-master-label" style="font-size: 0.68rem; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; color: ${item.color || '#0FA3E0'}; display: block; margin-bottom: 0.35rem;">${state.currentLang === "ur" ? "پاک اگنائٹرز کا باضابطہ شعبہ" : "A PAK IGNITERS DEPARTMENT"}</span>
          <h3 class="division-title">${item.name}</h3>
          <p class="division-desc">${item.description}</p>
          <ul class="division-features">
            ${featuresHtml}
          </ul>
        </div>
        <div class="division-card-bottom">
          <span class="division-lead-tag">
            <strong>${state.currentLang === "ur" ? "شعبہ کے نگران:" : "Department Lead:"}</strong> ${cleanLead}
          </span>
          <a href="contact.html" class="btn btn-secondary" style="padding: 0.35rem 0.85rem; font-size: 0.8rem; border-color: ${item.color || 'var(--border-color)'};">
            ${state.currentLang === "ur" ? "رابطہ کریں" : "Inquire"} &rarr;
          </a>
        </div>
      `;

      divisionsContainer.appendChild(card);
    });
  }

  /**
   * Render Team Cards (Ismail, Warda, Farwa)
   */
  function renderTeamMembers() {
    const container = document.getElementById("teamContainer");
    if (!container) return;

    const dict = window.PAK_IGNITERS_CONTENT[state.currentLang];
    const members = dict.collaboration.members;

    container.innerHTML = members.map(m => `
      <div class="team-card">
        <div class="team-header-row">
          <div class="team-avatar">${m.name.charAt(0)}</div>
          <div>
            <h4 class="team-name">${m.name}</h4>
            <div class="team-role">${m.title}</div>
          </div>
        </div>
        <div class="team-branch-pill">${m.badge}</div>
        <p class="team-scope">${m.scope}</p>
      </div>
    `).join("");
  }

  function setActiveDivisionFilter(filter) {
    state.activeDivisionFilter = filter;
    document.querySelectorAll(".division-tab-btn").forEach(btn => {
      if (btn.getAttribute("data-filter") === filter) {
        btn.classList.add("active");
      } else {
        btn.classList.remove("active");
      }
    });
    renderDivisions();
  }

  /**
   * Contact Form Client Validation & Realistic Feedback (No Fake Success)
   */
  function handleFormSubmission(e) {
    e.preventDefault();

    const nameInput = document.getElementById("contactName") || document.getElementById("formName");
    const emailInput = document.getElementById("contactEmail") || document.getElementById("formEmail");
    const phoneInput = document.getElementById("contactPhone") || document.getElementById("formPhone");
    const subjectSelect = document.getElementById("contactSubject") || document.getElementById("formDivision");
    const messageInput = document.getElementById("contactMessage") || document.getElementById("formMessage");
    const privacyCheck = document.getElementById("privacyConsent");
    const statusBox = document.getElementById("formStatusMsg") || document.getElementById("formAlert");
    const submitBtn = document.getElementById("formSubmitBtn") || document.getElementById("submitQueryBtn");

    if (!nameInput || !emailInput || !messageInput) {
      if (contactForm) contactForm.submit();
      return;
    }

    const name = nameInput.value.trim();
    const email = emailInput.value.trim();
    const phone = phoneInput ? phoneInput.value.trim() : "";
    const subject = subjectSelect ? subjectSelect.value : "General Inquiry";
    const message = messageInput.value.trim();

    const isUrdu = state.currentLang === "ur";

    if (privacyCheck && !privacyCheck.checked) {
      if (statusBox) {
        statusBox.style.display = "block";
        statusBox.style.color = "#EF4444";
        statusBox.textContent = isUrdu 
          ? "براہ کرم پرائیویسی پالیسی سے اتفاق کریں۔"
          : "Please agree to the Privacy Policy to proceed.";
      }
      return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!name || !email || !message || !emailRegex.test(email)) {
      if (statusBox) {
        statusBox.style.display = "block";
        statusBox.style.color = "#EF4444";
        statusBox.textContent = isUrdu 
          ? "براہ کرم تمام مطلوبہ خانے درست طریقے سے پُر کریں۔"
          : "Please fill out all required fields with a valid email.";
      }
      return;
    }

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = isUrdu ? "ارسال کیا جا رہا ہے..." : "Sending inquiry...";
    }

    const hiddenType = document.getElementById("formEnquiryType");
    const enquiryType = hiddenType ? hiddenType.value : "Business Inquiry";

    const inquiryPayload = {
      enquiry_type: enquiryType,
      name: name,
      email: email,
      phone: phone,
      service: subject,
      message: message,
      _subject: "[" + enquiryType.toUpperCase() + "] PAK IGNITERS: " + subject + " (" + name + ")",
      _cc: "info.pakigniters@gmail.com",
      _replyto: email
    };

    try {
      const existingLogs = JSON.parse(localStorage.getItem("pak_igniters_inquiries") || "[]");
      existingLogs.push(Object.assign({}, inquiryPayload, { submittedAt: new Date().toISOString() }));
      localStorage.setItem("pak_igniters_inquiries", JSON.stringify(existingLogs));
    } catch(err) {}

    const waSummary = encodeURIComponent(
      "Assalam-o-Alaikum PAK IGNITERS! (" + enquiryType.toUpperCase() + ")\nName: " + name + "\nEmail: " + email + "\nPhone: " + phone + "\nTopic: " + subject + "\nMessage: " + message
    );
    const waLinkHtml = "<div style='margin-top:0.65rem;'><a href='https://wa.me/923082481481?text=" + waSummary + "' target='_blank' rel='noopener noreferrer' style='display:inline-block;padding:0.45rem 0.95rem;background:#25D366;color:#FFFFFF;border-radius:999px;font-size:0.82rem;font-weight:700;text-decoration:none;'>💬 Send via WhatsApp Instantly &rarr;</a></div>";

    fetch("https://formsubmit.co/ajax/info.pakigniters@gmail.com", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
      body: JSON.stringify(inquiryPayload)
    })
    .then(function(response) {
      return response.json().catch(function() { return { success: response.ok }; }).then(function(resData) {
        if (!response.ok || resData.success === "false" || resData.success === false) {
          throw new Error("FormSubmit delivery failed");
        }
        if (statusBox) {
          statusBox.style.display = "block";
          statusBox.style.color = "#15803D";
          statusBox.innerHTML = "<strong>" + (isUrdu ? "آپ کی انکوائری کامیابی سے ارسال کر دی گئی ہے!" : "✓ Inquiry Sent Successfully!") + "</strong><br><span style='font-size: 0.85rem; color: #475569;'>" + (isUrdu ? "ہماری ٹیم جلد آپ کی فراہم کردہ تفصیلات پر رابطہ کرے گی۔ شکریہ!" : "Thank you for reaching out! Our team will contact you shortly.") + "</span>" + waLinkHtml;
        }
        if (contactForm) contactForm.reset();
      });
    })
    .catch(function() {
      if (statusBox) {
        statusBox.style.display = "block";
        statusBox.style.color = "#0B2240";
        statusBox.innerHTML = "<strong>" + (isUrdu ? "آپ کی تفصیلات محفوظ کر لی گئی ہیں — واٹس ایپ پر فوری بھیجیں:" : "✓ Inquiry Saved! Send Instantly on WhatsApp:") + "</strong><br><span style='font-size: 0.85rem; color: #475569;'>" + (isUrdu ? "فوری جواب کے لیے نیچے واٹس ایپ بٹن پر کلک کریں۔" : "Click below to open your inquiry directly in WhatsApp with our team.") + "</span>" + waLinkHtml;
      }
    })
    .finally(function() {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = isUrdu ? "درخواست جمع کروائیں →" : "Send Inquiry →";
      }
    });
  }

  function getDivisionIcon(id) {
    switch (id) {
      case "digital":
        return `<svg viewBox="0 0 24 24"><path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/></svg>`;
      case "commerce":
        return `<svg viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>`;
      case "webstudio":
        return `<svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm-5 14H4v-4h11v4zm0-5H4V9h11v4zm5 5h-4V9h4v9z"/></svg>`;
      case "academy":
        return `<svg viewBox="0 0 24 24"><path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82zM12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/></svg>`;
      case "leadership":
        return `<svg viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>`;
      case "business":
        return `<svg viewBox="0 0 24 24"><path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v-2h-2v-2h2v-2h-2V9h8v10zm-2-8h-2v2h2v-2zm0 4h-2v2h2v-2z"/></svg>`;
      default:
        return `<svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>`;
    }
  }

  // Initialize on load
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initApp);
  } else {
    initApp();
  }
})();
