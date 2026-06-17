/* ==========================================================================
   DEV/PORTFOLIO — main.js
   Mobiel menu, actieve nav-status en contactformulier-feedback.
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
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
        formNote.textContent = 'Vul alle velden in voordat je verzendt.';
        formNote.classList.remove('success');
        return;
      }

      formNote.textContent = 'Bedankt! Je bericht is verzonden — ik neem snel contact op.';
      formNote.classList.add('success');
      contactForm.reset();
    });
  }
});
