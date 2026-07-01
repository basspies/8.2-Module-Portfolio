/* ==========================================================================
   DEV/PORTFOLIO — main.js
   Mobiel menu, actieve nav-status en contactformulier-feedback.
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  /* ---------- Taalwissel (NL/EN) ---------- */
  const langButtons = document.querySelectorAll('.lang-btn');
  const textEls = document.querySelectorAll('[data-en]');
  const altEls = document.querySelectorAll('[data-en-alt]');
  const ariaEls = document.querySelectorAll('[data-en-aria]');
  const placeholderEls = document.querySelectorAll('[data-en-placeholder]');
  const metaDescription = document.querySelector('meta[name="description"][data-en-content]');

  const originalText = new Map();
  const originalAlt = new Map();
  const originalAria = new Map();
  const originalPlaceholder = new Map();

  textEls.forEach((el) => originalText.set(el, el.textContent));
  altEls.forEach((el) => originalAlt.set(el, el.getAttribute('alt')));
  ariaEls.forEach((el) => originalAria.set(el, el.getAttribute('aria-label')));
  placeholderEls.forEach((el) => originalPlaceholder.set(el, el.getAttribute('placeholder')));

  const originalDescription = metaDescription ? metaDescription.getAttribute('content') : '';

  const formMessages = {
    nl: {
      incomplete: 'Vul alle velden in voordat je verzendt.',
      success: 'Bedankt! Je bericht is verzonden — ik neem snel contact op.'
    },
    en: {
      incomplete: 'Please fill in all fields before submitting.',
      success: "Thanks! Your message has been sent — I'll get back to you soon."
    }
  };

  let currentLang = 'nl';

  const applyLanguage = (lang) => {
    currentLang = lang;
    document.documentElement.lang = lang;

    textEls.forEach((el) => {
      el.textContent = lang === 'en' ? el.dataset.en : originalText.get(el);
    });
    altEls.forEach((el) => {
      el.setAttribute('alt', lang === 'en' ? el.dataset.enAlt : originalAlt.get(el));
    });
    ariaEls.forEach((el) => {
      el.setAttribute('aria-label', lang === 'en' ? el.dataset.enAria : originalAria.get(el));
    });
    placeholderEls.forEach((el) => {
      el.setAttribute('placeholder', lang === 'en' ? el.dataset.enPlaceholder : originalPlaceholder.get(el));
    });
    if (metaDescription) {
      metaDescription.setAttribute('content', lang === 'en' ? metaDescription.dataset.enContent : originalDescription);
    }

    langButtons.forEach((btn) => btn.classList.toggle('active', btn.dataset.lang === lang));
    localStorage.setItem('portfolio-lang', lang);
  };

  langButtons.forEach((btn) => {
    btn.addEventListener('click', () => applyLanguage(btn.dataset.lang));
  });

  applyLanguage(localStorage.getItem('portfolio-lang') || 'nl');

  /* ---------- Thema wissel (licht/donker) ---------- */
  const themeToggle = document.querySelector('.theme-toggle');

  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const nextTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', nextTheme);
      localStorage.setItem('portfolio-theme', nextTheme);
    });
  }

  /* ---------- Mobiel menu ---------- */
  const navToggle = document.querySelector('.nav-toggle');
  const navLinks = document.querySelector('.nav-links');

  if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
      const isOpen = navLinks.classList.toggle('open');
      navToggle.setAttribute('aria-expanded', String(isOpen));
    });

    navLinks.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* ---------- Contactformulier ---------- */
  const contactForm = document.querySelector('.contact-form');
  const formNote = document.querySelector('.form-note');

  if (contactForm && formNote) {
    contactForm.addEventListener('submit', (event) => {
      event.preventDefault();

      const name = contactForm.querySelector('#name').value.trim();
      const email = contactForm.querySelector('#email').value.trim();
      const message = contactForm.querySelector('#message').value.trim();

      if (!name || !email || !message) {
        formNote.textContent = formMessages[currentLang].incomplete;
        formNote.classList.remove('success');
        return;
      }

      formNote.textContent = formMessages[currentLang].success;
      formNote.classList.add('success');
      contactForm.reset();
    });
  }

  /* ---------- Actieve nav-link tijdens scrollen ---------- */
  const sections = document.querySelectorAll('main section[id]');
  const navAnchors = document.querySelectorAll('.nav-links a');

  if (sections.length && navAnchors.length) {
    const navObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        navAnchors.forEach((a) => {
          a.classList.toggle('active', a.getAttribute('href') === `#${entry.target.id}`);
        });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });

    sections.forEach((section) => navObserver.observe(section));
  }

  /* ---------- Scroll-reveal animaties ---------- */
  const revealTargets = document.querySelectorAll('.about-grid, .skill-card, .project-card, .contact-grid');

  if (revealTargets.length) {
    revealTargets.forEach((el) => el.classList.add('reveal'));

    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });

    revealTargets.forEach((el) => revealObserver.observe(el));
  }

  /* ---------- Geanimeerde statistieken ---------- */
  const statNumbers = document.querySelectorAll('.stat-number');

  if (statNumbers.length) {
    const animateStat = (el) => {
      const target = parseInt(el.textContent.replace(/\D/g, ''), 10);
      const suffix = el.textContent.replace(/[0-9]/g, '');
      if (!target) return;

      let current = 0;
      const step = Math.max(1, Math.round(target / 30));

      const tick = () => {
        current = Math.min(target, current + step);
        el.textContent = current + suffix;
        if (current < target) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };

    const statObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animateStat(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    statNumbers.forEach((el) => statObserver.observe(el));
  }

  /* ---------- Lightbox voor projectafbeeldingen ---------- */
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightbox-img');
  const lightboxClose = document.querySelector('.lightbox-close');

  if (lightbox && lightboxImg) {
    const openLightbox = (src, alt) => {
      lightboxImg.src = src;
      lightboxImg.alt = alt || '';
      lightbox.classList.add('open');
      lightbox.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    };

    const closeLightbox = () => {
      lightbox.classList.remove('open');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    };

    document.querySelectorAll('.project-media img').forEach((img) => {
      img.addEventListener('click', () => openLightbox(img.currentSrc || img.src, img.alt));
    });

    lightboxClose?.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (event) => {
      if (event.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeLightbox();
    });
  }

  /* ---------- Back to top ---------- */
  const backToTop = document.getElementById('backToTop');

  if (backToTop) {
    window.addEventListener('scroll', () => {
      backToTop.classList.toggle('visible', window.scrollY > 480);
    });

    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
});
