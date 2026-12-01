/**
 * Aanur Theme Vanilla JS
 * Core interactions, video observers, accessibility, sound toggle,
 * portfolio filtering, review modal & AJAX, and WhatsApp Live Chat widget.
 */

document.addEventListener('DOMContentLoaded', function () {

  // 1. Mobile Menu Drawer
  var menuToggle = document.querySelector('.aanur-menu-toggle');
  var mobileDrawer = document.querySelector('.aanur-mobile-drawer');

  if (menuToggle && mobileDrawer) {
    menuToggle.addEventListener('click', function () {
      var isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
      menuToggle.setAttribute('aria-expanded', !isExpanded);
      mobileDrawer.classList.toggle('is-active');

      if (!isExpanded) {
        var firstLink = mobileDrawer.querySelector('a');
        if (firstLink) firstLink.focus();
      }
    });

    // Close on Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && mobileDrawer.classList.contains('is-active')) {
        mobileDrawer.classList.remove('is-active');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.focus();
      }
    });

    // Close on drawer link click
    mobileDrawer.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mobileDrawer.classList.remove('is-active');
        menuToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // 2. Prefers Reduced Motion check
  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 3. Lazyload & Smart Play for Videos (Zero initial network load, 60fps)
  var lazyVideos = document.querySelectorAll('video.aanur-lazy-video, video[data-src], video[autoplay]');
  if ('IntersectionObserver' in window && lazyVideos.length > 0) {
    var videoObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        var video = entry.target;
        if (entry.isIntersecting) {
          // Lazy load video source on demand
          if (video.dataset && video.dataset.src && !video.src) {
            video.src = video.dataset.src;
            video.load();
          }
          if (!prefersReducedMotion) {
            var playPromise = video.play();
            if (playPromise !== undefined) {
              playPromise.catch(function () {
                // Auto-play was prevented by browser policy
              });
            }
          }
        } else {
          if (!video.paused) {
            video.pause();
          }
        }
      });
    }, { threshold: 0.1, rootMargin: '150px 0px' });

    lazyVideos.forEach(function (video) {
      videoObserver.observe(video);
    });
  }

  // 4. Video Sound Toggle (Showreel & Hero)
  var soundToggles = document.querySelectorAll('.aanur-sound-toggle, .aanur-audio-toggle');
  soundToggles.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var container = btn.closest('.aanur-video-container') || btn.closest('.aanur-showreel-section') || btn.closest('.aanur-hero-section') || document;
      var video = container.querySelector('video');
      if (!video) return;

      var isMuted = video.muted;
      video.muted = !isMuted;
      var isNowUnmuted = !video.muted;
      btn.setAttribute('aria-pressed', isNowUnmuted ? 'true' : 'false');

      var unmuteText = btn.getAttribute('data-unmute-text') || 'Watch with sound';
      var muteText = btn.getAttribute('data-mute-text') || 'Mute sound';

      var label = btn.querySelector('.aanur-audio-label');
      var icon = btn.querySelector('.aanur-audio-icon');
      if (label) {
        label.textContent = isNowUnmuted ? muteText : unmuteText;
      } else if (!icon) {
        btn.textContent = isNowUnmuted ? muteText : unmuteText;
      }
      if (icon) {
        icon.innerHTML = isNowUnmuted ? '&#128266;' : '&#128263;';
      }
    });
  });

  // 5. FAQ Accordion Single-Open Enhancement
  var faqItems = document.querySelectorAll('.aanur-faq-details');
  if (faqItems.length > 0) {
    faqItems.forEach(function (item) {
      item.addEventListener('toggle', function () {
        if (item.open) {
          faqItems.forEach(function (other) {
            if (other !== item && other.open) {
              other.open = false;
            }
          });
        }
      });
    });
  }

  // 6. Interactive Work/Portfolio Filter
  var filterButtons = document.querySelectorAll('.aanur-filter-btn');
  var workArticles = document.querySelectorAll('.aanur-work-card, article[data-category]');

  if (filterButtons.length > 0 && workArticles.length > 0) {
    filterButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filterVal = btn.getAttribute('data-filter') || 'all';

        // Update active class on buttons
        filterButtons.forEach(function (b) {
          b.classList.remove('is-active');
          b.setAttribute('aria-selected', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-selected', 'true');

        // Filter articles
        workArticles.forEach(function (card) {
          var categories = (card.getAttribute('data-category') || '').split(' ');
          if (filterVal === 'all' || categories.indexOf(filterVal) !== -1) {
            card.style.display = '';
            card.style.opacity = '0';
            setTimeout(function () {
              card.style.transition = 'opacity 0.25s ease';
              card.style.opacity = '1';
            }, 10);
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  }

  // 7. Interactive Star Rating Picker
  var starBtns = document.querySelectorAll('.aanur-star-btn');
  var ratingInput = document.getElementById('review-rating-input');
  var ratingText = document.querySelector('.aanur-star-rating-text');

  var ratingLabels = {
    1: '1.0 / 5.0 (Needs Improvement)',
    2: '2.0 / 5.0 (Fair)',
    3: '3.0 / 5.0 (Good)',
    4: '4.0 / 5.0 (Very Good)',
    5: '5.0 / 5.0 (Exceptional)'
  };

  if (starBtns.length > 0 && ratingInput) {
    function setStars(val) {
      starBtns.forEach(function (btn) {
        var btnVal = parseInt(btn.getAttribute('data-value'), 10);
        if (btnVal <= val) {
          btn.classList.add('is-active');
        } else {
          btn.classList.remove('is-active');
        }
      });
      if (ratingText && ratingLabels[val]) {
        ratingText.textContent = ratingLabels[val];
      }
    }

    starBtns.forEach(function (btn) {
      var val = parseInt(btn.getAttribute('data-value'), 10);

      btn.addEventListener('mouseenter', function () {
        starBtns.forEach(function (b) {
          var bVal = parseInt(b.getAttribute('data-value'), 10);
          if (bVal <= val) {
            b.classList.add('is-hover');
          } else {
            b.classList.remove('is-hover');
          }
        });
      });

      btn.addEventListener('mouseleave', function () {
        starBtns.forEach(function (b) {
          b.classList.remove('is-hover');
        });
      });

      btn.addEventListener('click', function () {
        ratingInput.value = val;
        setStars(val);
      });
    });
  }

  // 8. Service Review Modal & AJAX Submission
  var reviewModal = document.getElementById('aanur-review-modal');
  var openModalBtns = document.querySelectorAll('.aanur-open-review-modal-btn');
  var closeModalElements = document.querySelectorAll('[data-close-modal]');

  function openReviewModal() {
    if (!reviewModal) return;
    reviewModal.classList.add('is-open');
    reviewModal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('aanur-modal-lock');

    var firstInput = reviewModal.querySelector('#review-author');
    if (firstInput) {
      setTimeout(function () {
        firstInput.focus();
      }, 150);
    }
  }

  function closeReviewModal() {
    if (!reviewModal) return;
    reviewModal.classList.remove('is-open');
    reviewModal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('aanur-modal-lock');
  }

  if (openModalBtns.length > 0) {
    openModalBtns.forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        openReviewModal();
      });
    });
  }

  if (closeModalElements.length > 0) {
    closeModalElements.forEach(function (el) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        closeReviewModal();
      });
    });
  }

  window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && reviewModal && reviewModal.classList.contains('is-open')) {
      closeReviewModal();
    }
  });

  var reviewForm = document.querySelector('.aanur-ajax-review-form');
  if (reviewForm) {
    reviewForm.addEventListener('submit', function (e) {
      e.preventDefault();

      var submitBtn = reviewForm.querySelector('button[type="submit"]');
      var responseBox = reviewForm.querySelector('.aanur-review-form-response');
      if (!responseBox) {
        responseBox = document.createElement('div');
        responseBox.className = 'aanur-review-form-response';
        reviewForm.appendChild(responseBox);
      }

      responseBox.style.cssText = 'margin-top: 16px; padding: 14px 18px; border-radius: 8px; font-family: var(--aanur-font-body); font-size: 14px;';
      responseBox.style.display = 'none';

      var origBtnHtml = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Submitting Review...';
      }

      var formData = new FormData(reviewForm);
      formData.append('action', 'aanur_submit_review');
      if (window.aanurData && window.aanurData.reviewNonce) {
        formData.append('nonce', window.aanurData.reviewNonce);
      }

      var ajaxUrl = (window.aanurData && window.aanurData.ajaxUrl) ? window.aanurData.ajaxUrl : '/wp-admin/admin-ajax.php';

      fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data.success) {
          responseBox.style.display = 'block';
          responseBox.style.background = 'rgba(34, 211, 238, 0.1)';
          responseBox.style.border = '1px solid #22D3EE';
          responseBox.style.color = '#22D3EE';
          responseBox.textContent = data.data.message || 'Thank you! Your verified review has been published.';

          var revGrid = document.querySelector('.aanur-reviews-listing-grid');
          var newCard = null;
          if (revGrid && data.data.review) {
            var r = data.data.review;
            var starsHtml = '';
            for (var s = 0; s < 5; s++) {
              starsHtml += (s < r.rating) ? '&#9733;' : '&#9734;';
            }

            newCard = document.createElement('article');
            newCard.className = 'c6 aanur-review-item-card';
            newCard.style.opacity = '0';
            newCard.style.transition = 'opacity 0.4s ease';
            newCard.innerHTML =
              '<div class="aanur-review-card-top">' +
                '<div class="aanur-reviewer-avatar">' + r.initials + '</div>' +
                '<div class="aanur-reviewer-meta">' +
                  '<div style="display: flex; align-items: center; gap: 8px;">' +
                    '<strong class="aanur-reviewer-name">' + r.name + '</strong>' +
                    '<span class="aanur-verified-pill">&#10003; Verified Client</span>' +
                  '</div>' +
                  '<span class="aanur-reviewer-role">' + (r.role ? r.role : 'Client') + (r.company ? ' &middot; ' + r.company : '') + '</span>' +
                '</div>' +
              '</div>' +
              '<div class="aanur-review-stars-row" style="margin: 16px 0 10px;">' +
                '<span class="aanur-stars-gold">' + starsHtml + '</span>' +
                '<span class="aanur-review-date">' + r.date + '</span>' +
              '</div>' +
              '<h4 class="aanur-review-title">&ldquo;' + r.title + '&rdquo;</h4>' +
              '<p class="aanur-review-content">' + r.content + '</p>';

            revGrid.insertBefore(newCard, revGrid.firstChild);
            setTimeout(function () {
              newCard.style.opacity = '1';
            }, 30);
          }

          reviewForm.reset();
          if (ratingInput) ratingInput.value = '5';
          if (starBtns.length > 0) setStars(5);

          // Auto-close modal after brief delay so user sees feedback, then smooth scroll to review
          setTimeout(function () {
            closeReviewModal();
            responseBox.style.display = 'none';
            if (newCard) {
              newCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
          }, 1800);

        } else {
          responseBox.style.display = 'block';
          responseBox.style.background = 'rgba(239, 68, 68, 0.1)';
          responseBox.style.border = '1px solid #ef4444';
          responseBox.style.color = '#f87171';
          responseBox.textContent = data.data.message || 'Error submitting review. Please verify all fields.';
        }
      })
      .catch(function () {
        responseBox.style.display = 'block';
        responseBox.style.background = 'rgba(239, 68, 68, 0.1)';
        responseBox.style.border = '1px solid #ef4444';
        responseBox.style.color = '#f87171';
        responseBox.textContent = 'Network error. Please try again.';
      })
      .finally(function () {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = origBtnHtml;
        }
      });
    });
  }

  // 9. Footer Newsletter Subscription
  var footerNewsForm = document.querySelector('.aanur-footer-subscribe-box');
  var footerNewsMsg = document.querySelector('.aanur-footer-subscribe-msg');
  if (footerNewsForm && footerNewsMsg) {
    footerNewsForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var input = footerNewsForm.querySelector('.aanur-footer-subscribe-input');
      var email = input ? input.value.trim() : '';
      if (!email) return;

      var btn = footerNewsForm.querySelector('.aanur-footer-subscribe-btn');
      if (btn) btn.textContent = 'Subscribed!';
      footerNewsMsg.style.display = 'block';
      footerNewsMsg.style.cssText = 'margin-top: 10px; font-size: 13px; color: #22D3EE; font-family: var(--aanur-font-body);';
      footerNewsMsg.textContent = '✓ Subscribed to monthly product & SEO notes.';
      if (input) input.disabled = true;
    });
  }

  // 10. WhatsApp Live Chat Widget Interaction
  var waWidget = document.getElementById('aanur-whatsapp-widget');
  var waTrigger = document.getElementById('aanur-wa-trigger');
  var waCloseBtn = document.getElementById('aanur-wa-close-card');
  var waCard = document.getElementById('aanur-wa-card');
  var waForm = document.getElementById('aanur-wa-form');
  var waInput = document.getElementById('aanur-wa-input');
  var waChips = document.querySelectorAll('.aanur-wa-chip');

  if (waWidget && waTrigger && waCard) {
    function toggleWaCard(show) {
      var isOpen = waWidget.classList.contains('is-open');
      var shouldOpen = (typeof show === 'boolean') ? show : !isOpen;

      if (shouldOpen) {
        waWidget.classList.add('is-open');
        waTrigger.setAttribute('aria-expanded', 'true');
        waCard.setAttribute('aria-hidden', 'false');
        if (waInput) {
          setTimeout(function () { waInput.focus(); }, 150);
        }
      } else {
        waWidget.classList.remove('is-open');
        waTrigger.setAttribute('aria-expanded', 'false');
        waCard.setAttribute('aria-hidden', 'true');
      }
    }

    waTrigger.addEventListener('click', function (e) {
      e.preventDefault();
      toggleWaCard();
    });

    if (waCloseBtn) {
      waCloseBtn.addEventListener('click', function (e) {
        e.preventDefault();
        toggleWaCard(false);
      });
    }

    // Quick Prompt Chips Click (1-click instant WhatsApp launch or input prefill)
    if (waChips.length > 0) {
      waChips.forEach(function (chip) {
        chip.addEventListener('click', function (e) {
          e.preventDefault();
          var msg = chip.getAttribute('data-msg') || chip.textContent.trim();
          if (chip.hasAttribute('data-wa-instant')) {
            var phone = waWidget.getAttribute('data-phone') || '15550192834';
            var waUrl = 'https://wa.me/' + encodeURIComponent(phone) + '?text=' + encodeURIComponent(msg);
            window.open(waUrl, '_blank', 'noopener,noreferrer');
            setTimeout(function () {
              toggleWaCard(false);
            }, 350);
          } else if (waInput) {
            waInput.value = msg;
            waInput.focus();
          }
        });
      });
    }

    // Submit & Open WhatsApp Chat (wa.me)
    if (waForm && waInput) {
      waForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var message = waInput.value.trim();
        if (!message) return;

        var phone = waWidget.getAttribute('data-phone') || '15550192834';
        var waUrl = 'https://wa.me/' + encodeURIComponent(phone) + '?text=' + encodeURIComponent(message);

        // Open in WhatsApp Web / App
        window.open(waUrl, '_blank', 'noopener,noreferrer');

        // Reset and close
        waInput.value = '';
        setTimeout(function () {
          toggleWaCard(false);
        }, 400);
      });
    }

    // Close on Escape
    window.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && waWidget.classList.contains('is-open')) {
        toggleWaCard(false);
      }
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
      if (waWidget.classList.contains('is-open') && !waWidget.contains(e.target)) {
        toggleWaCard(false);
      }
    });
  }

});
