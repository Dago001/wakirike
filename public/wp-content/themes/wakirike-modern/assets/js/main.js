(function () {
  'use strict';

  // =========================================================================
  // 0. Breathing Wakirike Logo Page Transition Preloader (1.2s arrival)
  // =========================================================================
  const pageLoader = document.querySelector('[data-wdc-page-loader]');
  if (pageLoader) {
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const minDisplayMs = reducedMotion ? 150 : 1200;
    const startTs = Date.now();
    let loaderHidden = false;

    const hideLoader = function () {
      if (loaderHidden) return;
      loaderHidden = true;
      pageLoader.classList.remove('is-visible');
      pageLoader.setAttribute('aria-hidden', 'true');
    };

    const scheduleHide = function () {
      const elapsed = Date.now() - startTs;
      const remaining = Math.max(0, minDisplayMs - elapsed);
      window.setTimeout(hideLoader, remaining);
    };

    if (document.readyState === 'complete') {
      scheduleHide();
    } else {
      window.addEventListener('load', scheduleHide, { once: true });
      // Hard failsafe so loader can never get stuck
      window.setTimeout(hideLoader, 2400);
    }

    // Handle browser Back/Forward cache restore cleanly
    window.addEventListener('pageshow', function (e) {
      if (e.persisted) {
        hideLoader();
      }
    });

    // Show breathing logo smoothly when navigating between internal pages
    document.addEventListener('click', function (e) {
      if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
        return;
      }
      const link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
      if (!link) return;
      if (link.target === '_blank' || link.hasAttribute('download')) return;

      const href = link.getAttribute('href') || '';
      if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:')) {
        return;
      }

      let dest;
      try {
        dest = new URL(link.href, window.location.href);
      } catch (err) {
        return;
      }

      if (dest.origin !== window.location.origin) return;
      if (dest.pathname.indexOf('/wp-admin') !== -1 || dest.pathname.indexOf('/wp-login') !== -1) return;
      if (dest.pathname === window.location.pathname && dest.search === window.location.search && dest.hash) return;
      if (/\.(pdf|zip|png|jpe?g|webp|docx?|xlsx?)$/i.test(dest.pathname)) return;

      // Mobile dropdown parent toggles should not trigger navigation loader
      if (window.innerWidth <= 768 && link.parentElement && link.parentElement.classList.contains('menu-item-has-children')) {
        return;
      }

      e.preventDefault();
      loaderHidden = false;
      pageLoader.setAttribute('aria-hidden', 'false');
      pageLoader.classList.add('is-visible');
      window.setTimeout(function () {
        window.location.href = dest.href;
      }, reducedMotion ? 80 : 350);
    });
  }

  // =========================================================================
  // 0.5. NDPA 2023 Cookie Consent Management System
  // =========================================================================
  let cookieBanner = document.querySelector('[data-cookie-banner]');
  let cookieModal = document.querySelector('[data-cookie-modal]');

  const WDC_Consent = (function () {
    const refreshEls = function () {
      if (!cookieBanner) cookieBanner = document.querySelector('[data-cookie-banner]');
      if (!cookieModal) cookieModal = document.querySelector('[data-cookie-modal]');
    };
    const getCookieName = function () {
      refreshEls();
      return (cookieBanner && cookieBanner.getAttribute('data-cookie-name')) || 'wdc_cookie_consent';
    };
    const getPolicyVersion = function () {
      refreshEls();
      return (cookieBanner && cookieBanner.getAttribute('data-policy-version')) || '1.0';
    };
    const getExpiryDays = function () {
      refreshEls();
      return parseInt((cookieBanner && cookieBanner.getAttribute('data-expiry-days')) || '180', 10);
    };
    const cookieName = getCookieName();
    const policyVersion = getPolicyVersion();
    const expiryDays = getExpiryDays();

    let currentRecord = null;

    const readCookie = function (name) {
      const m = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/[.$?*|{}()[\]\\/+^]/g, '\\$&') + '=([^;]*)'));
      return m ? decodeURIComponent(m[1]) : null;
    };

    const writeCookie = function (name, value, days) {
      const maxAge = Math.max(1, days) * 86400;
      let str = name + '=' + encodeURIComponent(value) + '; Path=/; Max-Age=' + maxAge + '; SameSite=Lax';
      if (window.location.protocol === 'https:') {
        str += '; Secure';
      }
      document.cookie = str;
    };

    const expireCookie = function (name) {
      const host = window.location.hostname;
      const domains = ['', host, '.' + host];
      const parts = host.split('.');
      if (parts.length > 2) {
        domains.push('.' + parts.slice(-2).join('.'));
      }
      domains.forEach(function (d) {
        const domPart = d ? '; Domain=' + d : '';
        document.cookie = name + '=; Path=/; Expires=Thu, 01 Jan 1970 00:00:00 GMT' + domPart;
      });
    };

    const isValidRecord = function (rec) {
      if (!rec || typeof rec !== 'object') return false;
      if (rec.version !== policyVersion) return false;
      if (rec.expiresAt && new Date(rec.expiresAt).getTime() <= Date.now()) return false;
      return true;
    };

    const loadRecord = function () {
      let raw = readCookie(cookieName);
      if (!raw) {
        try { raw = localStorage.getItem(cookieName); } catch (e) {}
      }
      if (!raw) return null;
      try {
        const parsed = JSON.parse(raw);
        return isValidRecord(parsed) ? parsed : null;
      } catch (e) {
        return null;
      }
    };

    const updateGoogleConsentMode = function (rec) {
      if (typeof window.gtag === 'function') {
        window.gtag('consent', 'update', {
          analytics_storage: rec.analytics ? 'granted' : 'denied',
          ad_storage: rec.marketing ? 'granted' : 'denied',
          ad_user_data: rec.marketing ? 'granted' : 'denied',
          ad_personalization: rec.marketing ? 'granted' : 'denied',
          functionality_storage: rec.functional ? 'granted' : 'denied',
          personalization_storage: rec.functional ? 'granted' : 'denied',
          security_storage: 'granted'
        });
      }
    };

    const activateConsentedScripts = function (rec) {
      const blocked = document.querySelectorAll('script[type="text/plain"][data-cookie-category]');
      blocked.forEach(function (el) {
        if (el.getAttribute('data-cookie-activated') === '1') return;
        const cat = el.getAttribute('data-cookie-category');
        if (!cat || !rec[cat]) return;

        const script = document.createElement('script');
        Array.prototype.slice.call(el.attributes).forEach(function (attr) {
          if (attr.name !== 'type' && attr.name !== 'data-cookie-category' && attr.name !== 'data-cookie-activated') {
            script.setAttribute(attr.name, attr.value);
          }
        });
        script.type = 'text/javascript';
        if (el.textContent) {
          script.textContent = el.textContent;
        }
        el.setAttribute('data-cookie-activated', '1');
        if (el.parentNode) {
          el.parentNode.insertBefore(script, el.nextSibling);
        }
      });
    };

    const cleanupRevokedCookies = function (rec) {
      if (!rec.analytics) {
        document.cookie.split(';').forEach(function (c) {
          const name = c.split('=')[0].trim();
          if (name === '_ga' || name === '_gid' || name === '_gat' || name.indexOf('_ga_') === 0) {
            expireCookie(name);
          }
        });
      }
    };

    const saveRecord = function (choices) {
      const now = new Date();
      const exp = new Date(now.getTime() + expiryDays * 86400 * 1000);
      currentRecord = {
        version: policyVersion,
        timestamp: now.toISOString(),
        expiresAt: exp.toISOString(),
        necessary: true,
        analytics: !!choices.analytics,
        functional: !!choices.functional,
        marketing: !!choices.marketing
      };

      const serialized = JSON.stringify(currentRecord);
      writeCookie(cookieName, serialized, expiryDays);
      try { localStorage.setItem(cookieName, serialized); } catch (e) {}

      updateGoogleConsentMode(currentRecord);
      activateConsentedScripts(currentRecord);
      cleanupRevokedCookies(currentRecord);
      syncModalControls();

      try {
        window.dispatchEvent(new CustomEvent('wdc:consent-updated', { detail: currentRecord }));
      } catch (e) {}

      return currentRecord;
    };

    const syncModalControls = function () {
      if (!cookieModal) return;
      const state = currentRecord || { analytics: false, functional: false, marketing: false };
      ['analytics', 'functional', 'marketing'].forEach(function (cat) {
        const input = cookieModal.querySelector('[data-cookie-toggle="' + cat + '"]');
        const pill = cookieModal.querySelector('[data-cookie-status="' + cat + '"]');
        const enabled = !!state[cat];
        if (input) input.checked = enabled;
        if (pill) {
          pill.textContent = enabled ? 'Enabled' : 'Disabled';
          pill.classList.toggle('is-enabled', enabled);
        }
      });

      const metaNote = cookieModal.querySelector('[data-cookie-meta-note]');
      if (metaNote) {
        if (currentRecord && currentRecord.timestamp) {
          const dt = new Date(currentRecord.timestamp);
          metaNote.textContent = 'Consent saved (Policy v' + currentRecord.version + ') on ' + dt.toLocaleString() + '.';
        } else {
          metaNote.textContent = 'No optional cookie consent recorded yet (Policy v' + policyVersion + '). All optional categories are off by default.';
        }
      }
    };

    const showBanner = function () {
      if (!cookieBanner) return;
      cookieBanner.style.display = 'block';
      window.requestAnimationFrame(function () {
        cookieBanner.classList.add('is-open');
        cookieBanner.setAttribute('aria-hidden', 'false');
      });
    };

    const hideBanner = function () {
      if (!cookieBanner) return;
      cookieBanner.classList.remove('is-open');
      cookieBanner.setAttribute('aria-hidden', 'true');
      window.setTimeout(function () {
        if (!cookieBanner.classList.contains('is-open')) {
          cookieBanner.style.display = 'none';
        }
      }, 260);
    };

    let lastFocusedEl = null;

    const openModal = function () {
      if (!cookieModal) return;
      lastFocusedEl = document.activeElement;
      syncModalControls();
      cookieModal.style.display = 'flex';
      window.requestAnimationFrame(function () {
        cookieModal.classList.add('is-open');
        cookieModal.setAttribute('aria-hidden', 'false');
        const card = cookieModal.querySelector('.wdc-cookie-modal-card');
        if (card) card.focus();
      });
    };

    const closeModal = function () {
      if (!cookieModal) return;
      cookieModal.classList.remove('is-open');
      cookieModal.setAttribute('aria-hidden', 'true');
      window.setTimeout(function () {
        if (!cookieModal.classList.contains('is-open')) {
          cookieModal.style.display = 'none';
        }
      }, 250);
      if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
        lastFocusedEl.focus();
      }
    };

    const init = function () {
      currentRecord = loadRecord();
      if (currentRecord) {
        updateGoogleConsentMode(currentRecord);
        activateConsentedScripts(currentRecord);
      } else if (cookieBanner) {
        // Show banner after initial page-transition loader completes
        window.setTimeout(showBanner, 1350);
      }
      syncModalControls();

      document.querySelectorAll('[data-cookie-accept-all]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          saveRecord({ analytics: true, functional: true, marketing: true });
          hideBanner();
          closeModal();
        });
      });

      document.querySelectorAll('[data-cookie-necessary-only]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          saveRecord({ analytics: false, functional: false, marketing: false });
          hideBanner();
          closeModal();
        });
      });

      document.querySelectorAll('[data-cookie-open-modal]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          openModal();
        });
      });

      document.querySelectorAll('[data-cookie-close-modal]').forEach(function (btn) {
        btn.addEventListener('click', closeModal);
      });

      if (cookieModal) {
        cookieModal.addEventListener('click', function (e) {
          if (e.target === cookieModal) closeModal();
        });

        ['analytics', 'functional', 'marketing'].forEach(function (cat) {
          const input = cookieModal.querySelector('[data-cookie-toggle="' + cat + '"]');
          const pill = cookieModal.querySelector('[data-cookie-status="' + cat + '"]');
          if (input && pill) {
            input.addEventListener('change', function () {
              pill.textContent = input.checked ? 'Enabled' : 'Disabled';
              pill.classList.toggle('is-enabled', input.checked);
            });
          }
        });

        const saveBtn = cookieModal.querySelector('[data-cookie-save-prefs]');
        if (saveBtn) {
          saveBtn.addEventListener('click', function () {
            const getVal = function (cat) {
              const el = cookieModal.querySelector('[data-cookie-toggle="' + cat + '"]');
              return !!(el && el.checked);
            };
            saveRecord({
              analytics: getVal('analytics'),
              functional: getVal('functional'),
              marketing: getVal('marketing')
            });
            hideBanner();
            closeModal();
          });
        }
      }

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && cookieModal && cookieModal.classList.contains('is-open')) {
          closeModal();
        }
      });
    };

    init();

    return {
      get: function () { return currentRecord; },
      has: function (category) {
        if (category === 'necessary') return true;
        return !!(currentRecord && currentRecord[category]);
      },
      openPreferences: openModal
    };
  })();
  window.WDC_Consent = WDC_Consent;

  // Full-Hero Cinematic Background Slider
  const heroSlider = document.querySelector('[data-hero-slider]');
  if (heroSlider) {
    const slides = heroSlider.querySelectorAll('[data-hero-slide]');
    const dots = heroSlider.querySelectorAll('[data-hero-dot]');
    const captionEl = heroSlider.querySelector('[data-hero-caption]');
    let current = 0;
    let timer = null;

    const ensureSlideBg = function (slideEl) {
      if (!slideEl) return;
      const deferred = slideEl.getAttribute('data-bg-url');
      if (deferred) {
        slideEl.style.backgroundImage = "url('" + deferred + "')";
        slideEl.removeAttribute('data-bg-url');
      }
    };

    const showHeroSlide = function (idx) {
      current = (idx + slides.length) % slides.length;
      ensureSlideBg(slides[current]);
      ensureSlideBg(slides[(current + 1) % slides.length]);
      slides.forEach(function (s, i) { s.classList.toggle('is-active', i === current); });
      dots.forEach(function (d, i) { d.classList.toggle('is-active', i === current); });
      if (captionEl && slides[current]) {
        captionEl.textContent = 'Now showing: ' + (slides[current].getAttribute('data-slide-title') || '');
      }
    };

    // Defer loading extra hero slide images until after initial paint
    window.addEventListener('load', function () {
      window.setTimeout(function () {
        if (slides[1]) ensureSlideBg(slides[1]);
      }, 1500);
    });

    const startAuto = function () {
      if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
      }
      stopAuto();
      timer = window.setInterval(function () { showHeroSlide(current + 1); }, 5000);
    };

    const stopAuto = function () {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    };

    dots.forEach(function (d, i) {
      d.addEventListener('click', function () {
        showHeroSlide(i);
        startAuto();
      });
    });

    heroSlider.addEventListener('mouseenter', stopAuto);
    heroSlider.addEventListener('mouseleave', startAuto);

    if (slides.length > 1) {
      startAuto();
    }
  }

  // Mobile navigation toggle
  const navToggle = document.querySelector('[data-nav-toggle]');
  const primaryNav = document.querySelector('[data-primary-nav]');

  if (navToggle && primaryNav) {
    navToggle.addEventListener('click', function () {
      const expanded = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!expanded));
      primaryNav.classList.toggle('is-open', !expanded);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && primaryNav.classList.contains('is-open')) {
        navToggle.setAttribute('aria-expanded', 'false');
        primaryNav.classList.remove('is-open');
      }
    });

    // Mobile dropdown toggle (e.g. Media Hub)
    primaryNav.querySelectorAll('li.menu-item-has-children > a').forEach(function (link) {
      link.addEventListener('click', function (e) {
        if (window.innerWidth <= 768) {
          e.preventDefault();
          var parentLi = link.closest('li');
          if (parentLi) {
            parentLi.classList.toggle('is-sub-open');
          }
        }
      });
    });
  }

  // Gallery & Adverts category filter
  const filterBtns = document.querySelectorAll('[data-filter-btn]');
  const filterItems = document.querySelectorAll('[data-filter-item], [data-gallery-item][data-cat]');
  const galleryItems = document.querySelectorAll('[data-gallery-item]');

  if (filterBtns.length && filterItems.length) {
    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        const target = btn.getAttribute('data-filter-btn');
        filterBtns.forEach(function (b) {
          b.classList.remove('is-active');
          b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-pressed', 'true');

        filterItems.forEach(function (item) {
          const cat = item.getAttribute('data-cat');
          const show = target === 'all' || cat === target;
          item.classList.toggle('is-hidden', !show);
        });
      });
    });
  }

  // Lightbox viewer
  const lightbox = document.querySelector('[data-lightbox]');
  const lightboxImg = document.querySelector('[data-lightbox-img]');
  const lightboxCap = document.querySelector('[data-lightbox-caption]');
  const lightboxClose = document.querySelector('[data-lightbox-close]');

  if (lightbox && lightboxImg && lightboxCap) {
    galleryItems.forEach(function (item) {
      item.addEventListener('click', function () {
        const src = item.getAttribute('data-src');
        const cap = item.getAttribute('data-caption') || '';
        lightboxImg.setAttribute('src', src);
        lightboxImg.setAttribute('alt', cap);
        lightboxCap.textContent = cap;
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
      });
    });

    const closeLightbox = function () {
      lightbox.classList.remove('is-open');
      lightbox.setAttribute('aria-hidden', 'true');
      lightboxImg.setAttribute('src', '');
    };

    if (lightboxClose) {
      lightboxClose.addEventListener('click', closeLightbox);
    }
    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) {
        closeLightbox();
      }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
        closeLightbox();
      }
    });
  }

  // Updates Popup Notification (remembers dismissal per update version ID)
  const popup = document.querySelector('[data-wdc-popup]');
  const popupClose = document.querySelector('[data-popup-close]');
  const popupOpen = document.querySelector('[data-popup-open]');

  if (popup) {
    const version = popup.getAttribute('data-popup-version') || 'wdc-update-1';
    const storageKey = 'wdc_popup_dismissed_' + version;

    const showPopup = function () {
      popup.classList.add('is-open');
      popup.setAttribute('aria-hidden', 'false');
      if (popupOpen) popupOpen.classList.add('is-hidden');
    };

    const hidePopup = function (remember) {
      popup.classList.remove('is-open');
      popup.setAttribute('aria-hidden', 'true');
      if (popupOpen) popupOpen.classList.remove('is-hidden');
      if (remember && window.WDC_Consent && window.WDC_Consent.has('functional')) {
        try { localStorage.setItem(storageKey, '1'); } catch (e) {}
      }
    };

    let dismissed = false;
    if (window.WDC_Consent && window.WDC_Consent.has('functional')) {
      try { dismissed = localStorage.getItem(storageKey) === '1'; } catch (e) {}
    }

    if (!dismissed && window.WDC_Consent && window.WDC_Consent.get()) {
      window.setTimeout(showPopup, 2500);
    }

    if (popupClose) {
      popupClose.addEventListener('click', function () { hidePopup(true); });
    }
    if (popupOpen) {
      popupOpen.addEventListener('click', showPopup);
    }
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && popup.classList.contains('is-open')) {
        hidePopup(true);
      }
    });
  }

  // Professional Popup Advertisement Modal
  const adModal = document.querySelector('[data-wdc-ad-modal]');
  if (adModal) {
    const campaign = adModal.getAttribute('data-ad-campaign') || 'wdc-ad-1';
    const delaySec = parseInt(adModal.getAttribute('data-ad-delay') || '3', 10);
    const freq = adModal.getAttribute('data-ad-freq') || 'session';
    const key = 'wdc_ad_seen_' + campaign;

    const alreadySeen = function () {
      try {
        if (freq === 'session') return sessionStorage.getItem(key) === '1';
        if (freq === 'campaign') return localStorage.getItem(key) === '1';
      } catch (e) {}
      return false;
    };

    const markSeen = function () {
      if (!window.WDC_Consent || !window.WDC_Consent.has('functional')) return;
      try {
        if (freq === 'session') sessionStorage.setItem(key, '1');
        if (freq === 'campaign') localStorage.setItem(key, '1');
      } catch (e) {}
    };

    const openAd = function () {
      adModal.style.display = 'flex';
      window.requestAnimationFrame(function () {
        adModal.classList.add('is-open');
        adModal.setAttribute('aria-hidden', 'false');
      });
    };

    const closeAd = function () {
      adModal.classList.remove('is-open');
      adModal.setAttribute('aria-hidden', 'true');
      markSeen();
      window.setTimeout(function () {
        if (!adModal.classList.contains('is-open')) {
          adModal.style.display = 'none';
        }
      }, 300);
    };

    if (!alreadySeen()) {
      window.setTimeout(openAd, Math.max(0, delaySec) * 1000);
    }

    adModal.querySelectorAll('[data-ad-close]').forEach(function (btn) {
      btn.addEventListener('click', closeAd);
    });
    adModal.addEventListener('click', function (e) {
      if (e.target === adModal) closeAd();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && adModal.classList.contains('is-open')) {
        closeAd();
      }
    });
  }
})();
