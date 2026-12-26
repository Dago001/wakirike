(function () {
  'use strict';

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
      if (remember) {
        try { localStorage.setItem(storageKey, '1'); } catch (e) {}
      }
    };

    let dismissed = false;
    try { dismissed = localStorage.getItem(storageKey) === '1'; } catch (e) {}

    if (!dismissed) {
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
