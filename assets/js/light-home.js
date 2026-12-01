/**
 * Aanur Light Homepage Interactive Scripts
 * Handles FAQ accordion, contact form chips, AJAX inquiry, and mobile menu.
 */

document.addEventListener('DOMContentLoaded', function () {
  // 1. Mobile Menu Toggle
  const menuToggle = document.querySelector('.aanur-light-menu-toggle');
  const mobileDrawer = document.querySelector('.aanur-light-mobile-drawer');

  if (menuToggle && mobileDrawer) {
    menuToggle.addEventListener('click', function () {
      const isOpen = mobileDrawer.classList.toggle('is-open');
      menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    // Close when clicking a link
    mobileDrawer.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mobileDrawer.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // 2. FAQ Accordion
  const faqButtons = document.querySelectorAll('.aanur-light-faq-btn');
  faqButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const isExpanded = btn.getAttribute('aria-expanded') === 'true';
      const answer = btn.nextElementSibling;
      const icon = btn.querySelector('.aanur-light-faq-icon');

      // Close all other FAQs
      faqButtons.forEach(function (otherBtn) {
        if (otherBtn !== btn) {
          otherBtn.setAttribute('aria-expanded', 'false');
          if (otherBtn.nextElementSibling) {
            otherBtn.nextElementSibling.classList.remove('is-open');
          }
          const otherIcon = otherBtn.querySelector('.aanur-light-faq-icon');
          if (otherIcon) otherIcon.textContent = '+';
        }
      });

      // Toggle current
      if (isExpanded) {
        btn.setAttribute('aria-expanded', 'false');
        if (answer) answer.classList.remove('is-open');
        if (icon) icon.textContent = '+';
      } else {
        btn.setAttribute('aria-expanded', 'true');
        if (answer) answer.classList.add('is-open');
        if (icon) icon.textContent = '−';
      }
    });
  });

  // 3. Contact Form Chips (Budget and Services)
  const budgetChips = document.querySelectorAll('.aanur-budget-chip');
  const selectedBudgetInput = document.getElementById('selected-budget');

  budgetChips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      budgetChips.forEach(c => c.classList.remove('is-active'));
      chip.classList.add('is-active');
      if (selectedBudgetInput) {
        selectedBudgetInput.value = chip.getAttribute('data-value') || chip.textContent.trim();
      }
    });
  });

  const serviceChips = document.querySelectorAll('.aanur-service-chip');
  serviceChips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      chip.classList.toggle('is-active');
    });
  });

  // 4. Contact Form Submission
  const contactForm = document.getElementById('aanur-light-contact-form');
  const responseBox = document.getElementById('aanur-contact-response');

  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();

      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const origBtnText = submitBtn ? submitBtn.textContent : '';

      const nameInput = document.getElementById('inquiry-name');
      const emailInput = document.getElementById('inquiry-email');
      const companyInput = document.getElementById('inquiry-company');
      const messageInput = document.getElementById('inquiry-message');

      const name = nameInput ? nameInput.value.trim() : '';
      const email = emailInput ? emailInput.value.trim() : '';
      const company = companyInput ? companyInput.value.trim() : '';
      const description = messageInput ? messageInput.value.trim() : '';

      // Collect active services
      const selectedServices = [];
      document.querySelectorAll('.aanur-service-chip.is-active').forEach(function (chip) {
        selectedServices.push(chip.getAttribute('data-value') || chip.textContent.trim());
      });

      const budget = selectedBudgetInput ? selectedBudgetInput.value : '';

      if (!name || !email) {
        if (responseBox) {
          responseBox.style.display = 'block';
          responseBox.style.color = '#B91C1C';
          responseBox.textContent = 'Please enter both your name and email address.';
        }
        return;
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.setAttribute('aria-busy', 'true');
        submitBtn.textContent = 'Sending...';
      }

      const formData = new FormData();
      formData.append('action', 'aanur_submit_contact');
      formData.append('name', name);
      formData.append('email', email);
      formData.append('company', company);
      formData.append('budget', budget);
      formData.append('description', description);
      selectedServices.forEach(function (s) {
        formData.append('services[]', s);
      });

      if (window.aanurData && window.aanurData.nonce) {
        formData.append('nonce', window.aanurData.nonce);
      }

      const ajaxUrl = (window.aanurData && window.aanurData.ajaxUrl) ? window.aanurData.ajaxUrl : '/wp-admin/admin-ajax.php';

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.removeAttribute('aria-busy');
            submitBtn.textContent = origBtnText;
          }
          if (responseBox) {
            responseBox.style.display = 'block';
            if (data.success) {
              responseBox.style.color = '#166534';
              responseBox.textContent = (data.data && data.data.message) ? data.data.message : 'Thank you! We will reply within one business day.';
              contactForm.reset();
              document.querySelectorAll('.chip.is-active').forEach(c => c.classList.remove('is-active'));
            } else {
              responseBox.style.color = '#B91C1C';
              responseBox.textContent = (data.data && data.data.message) ? data.data.message : 'An error occurred. Please try again.';
            }
          }
        })
        .catch(() => {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.removeAttribute('aria-busy');
            submitBtn.textContent = origBtnText;
          }
          if (responseBox) {
            responseBox.style.display = 'block';
            responseBox.style.color = '#B91C1C';
            responseBox.textContent = 'Network error. Please try again or email hello@aanur.com.';
          }
        });
    });
  }

  // 5. Service Row Hover Image Preview (Cursor Follower - respects reduced motion)
  const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const serviceRows = document.querySelectorAll('.aanur-service-row');
  const previewBox = document.getElementById('aanur-service-cursor-preview');
  const previewImg = document.getElementById('aanur-service-cursor-img');

  if (!prefersReducedMotion && serviceRows.length && previewBox && previewImg) {
    let mouseX = 0;
    let mouseY = 0;
    let targetX = 0;
    let targetY = 0;
    let isTracking = false;
    let isHoveringRow = false;

    // Preload service images into browser memory
    serviceRows.forEach(function (row) {
      const src = row.getAttribute('data-service-img');
      if (src) {
        const img = new Image();
        img.src = src;
      }
    });

    function renderCursor() {
      // Smooth lerp (linear interpolation)
      targetX += (mouseX - targetX) * 0.18;
      targetY += (mouseY - targetY) * 0.18;
      previewBox.style.left = targetX + 'px';
      previewBox.style.top = targetY + 'px';

      if (isTracking) {
        requestAnimationFrame(renderCursor);
      }
    }

    document.addEventListener('mousemove', function (e) {
      mouseX = e.clientX;
      mouseY = e.clientY;
      if (isHoveringRow && !isTracking) {
        targetX = e.clientX;
        targetY = e.clientY;
        isTracking = true;
        requestAnimationFrame(renderCursor);
      }
    });

    serviceRows.forEach(function (row) {
      row.addEventListener('mouseenter', function (e) {
        const imgSrc = row.getAttribute('data-service-img');
        const rowTitle = row.getAttribute('data-service-title');
        if (imgSrc) {
          if (previewImg.src !== imgSrc) {
            previewImg.src = imgSrc;
          }
          if (rowTitle) {
            previewImg.alt = rowTitle + ' preview by Aanur Studio';
          }
          previewBox.classList.add('is-active');
          isHoveringRow = true;
          mouseX = e.clientX;
          mouseY = e.clientY;
          if (!isTracking) {
            targetX = e.clientX;
            targetY = e.clientY;
            isTracking = true;
            requestAnimationFrame(renderCursor);
          }
        }
      });

      row.addEventListener('mouseleave', function () {
        isHoveringRow = false;
        previewBox.classList.remove('is-active');
      });
    });

    const servicesSection = document.getElementById('services');
    if (servicesSection) {
      servicesSection.addEventListener('mouseleave', function () {
        isHoveringRow = false;
        previewBox.classList.remove('is-active');
        isTracking = false;
      });
    }
  }

  // 6. Mobile Testimonials Show More Toggle
  const reviewsMoreBtns = document.querySelectorAll('.aanur-reviews-more-btn');
  reviewsMoreBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const section = btn.closest('.aanur-light-reviews-section') || document;
      const grid = section.querySelector('.aanur-light-reviews-grid');
      if (grid) {
        const expanded = grid.classList.toggle('is-expanded');
        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        const showLabel = btn.getAttribute('data-show-text') || 'Show all reviews';
        const hideLabel = btn.getAttribute('data-hide-text') || 'Show fewer reviews';
        btn.textContent = expanded ? hideLabel : showLabel;
      }
    });
  });

  // 7. Trexalab-Style Staggered Rolling Text Button Hover Animation
  if (!prefersReducedMotion) {
    function buildRollChars(text) {
      const wrap = document.createElement('span');
      wrap.className = 'aanur-roll-wrap';
      wrap.setAttribute('aria-hidden', 'true');
      const chars = Array.from(text);
      chars.forEach(function (ch, idx) {
        const sp = document.createElement('span');
        sp.className = 'aanur-roll-char';
        sp.style.setProperty('--char-idx', String(idx));
        sp.textContent = ch === ' ' ? '\u00A0' : ch;
        wrap.appendChild(sp);
      });
      return wrap;
    }

    const rollSelectors = [
      '.aanur-wa-pill-btn',
      '.aanur-btn-primary-light',
      '.aanur-btn-outline-light',
      '.aanur-light-cta-btn',
      '.aanur-light-hero a[href*="contact"]',
      '.aanur-light-hero a[href*="work"]',
      '.aanur-light-hero a[href*="services"]',
      '.aanur-light-showreel-card a',
      '.aanur-light-pricing-grid a',
      '#aanur-light-contact-form button[type="submit"]',
      '.aanur-wa-trigger-btn .aanur-wa-trigger-label',
      '.aanur-tf-email-btn',
      '.aanur-light-footer-link',
      '.aanur-light-footer-menu a',
      '.aanur-dock-cta',
      '.aanur-price-cta-dark'
    ].join(', ');

    document.querySelectorAll(rollSelectors).forEach(function (el) {
      if (el.dataset.rollInit === '1') return;

      // Special case: WhatsApp Pill / Direct Buttons with icon + text span
      if (el.classList.contains('aanur-wa-pill-btn')) {
        const labelSpan = el.querySelector('span:not(.aanur-wa-pill-icon)');
        if (labelSpan && labelSpan.textContent.trim().length > 0) {
          const text = labelSpan.textContent.trim();
          if (!el.getAttribute('aria-label')) el.setAttribute('aria-label', text);
          labelSpan.textContent = '';
          labelSpan.appendChild(buildRollChars(text));
          el.classList.add('aanur-roll-btn');
          el.dataset.rollInit = '1';
        }
        return;
      }

      // Trigger pill text span
      if (el.classList.contains('aanur-wa-trigger-label')) {
        const text = el.textContent.trim();
        if (!text) return;
        el.textContent = '';
        el.appendChild(buildRollChars(text));
        el.dataset.rollInit = '1';
        return;
      }

      // Standard single-line text CTA links & buttons (skip icon-only or multi-block elements)
      if (el.children.length === 0) {
        const text = el.textContent.trim();
        if (text.length > 0 && text.length <= 48) {
          if (!el.getAttribute('aria-label')) el.setAttribute('aria-label', text);
          el.textContent = '';
          el.appendChild(buildRollChars(text));
          el.classList.add('aanur-roll-btn');
          el.dataset.rollInit = '1';
        }
      }
    });
  }

  // 8. Floating Bottom Dock Quick Menu Toggle
  const dockToggle = document.getElementById('aanur-dock-menu-toggle');
  const dockPopover = document.getElementById('aanur-dock-popover');
  if (dockToggle && dockPopover) {
    function setDockOpen(open) {
      dockPopover.classList.toggle('is-open', open);
      dockToggle.classList.toggle('is-open', open);
      dockToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      dockPopover.setAttribute('aria-hidden', open ? 'false' : 'true');
    }

    dockToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      setDockOpen(!dockPopover.classList.contains('is-open'));
    });

    dockPopover.querySelectorAll('a').forEach(function (lnk) {
      lnk.addEventListener('click', function () {
        setDockOpen(false);
      });
    });

    document.addEventListener('click', function (e) {
      if (dockPopover.classList.contains('is-open') && !dockPopover.contains(e.target) && !dockToggle.contains(e.target)) {
        setDockOpen(false);
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && dockPopover.classList.contains('is-open')) {
        setDockOpen(false);
        dockToggle.focus();
      }
    });
  }
});
