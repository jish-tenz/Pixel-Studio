/* ============================================================
   PIXEL STUDIO — main.js
   Events: click, submit, keydown, mouseover, scroll
   Logic:  form validation, show/hide, dark mode toggle,
           TTS, fade-in observer, keyboard carousel nav
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  /* ── 1. DARK / LIGHT MODE TOGGLE (click event) ── */
  const modeBtn = document.getElementById('modeToggle');
  if (modeBtn) {
    const saved = localStorage.getItem('psMode');
    if (saved === 'light') { document.body.classList.add('light-mode'); modeBtn.textContent = '☀ Light'; }
    else { modeBtn.textContent = '☽ Dark'; }

    modeBtn.addEventListener('click', function () {
      document.body.classList.toggle('light-mode');
      const isLight = document.body.classList.contains('light-mode');
      modeBtn.textContent = isLight ? '☀ Light' : '☽ Dark';
      localStorage.setItem('psMode', isLight ? 'light' : 'dark');
    });
  }

  /* ── 2. TEXT-TO-SPEECH (click event) ── */
  const ttsBtn = document.getElementById('ttsBtn');
  if (ttsBtn) {
    ttsBtn.addEventListener('click', function () {
      if (window.speechSynthesis.speaking) {
        window.speechSynthesis.cancel();
        ttsBtn.textContent = '🔊 Read Aloud';
        return;
      }
      const mainContent = document.getElementById('mainContent');
      const text = mainContent ? mainContent.innerText : document.body.innerText;
      const utterance = new SpeechSynthesisUtterance(text.slice(0, 3000));
      utterance.rate = 0.95;
      utterance.pitch = 1;
      utterance.onend = function () { ttsBtn.textContent = '🔊 Read Aloud'; };
      window.speechSynthesis.speak(utterance);
      ttsBtn.textContent = '⏹ Stop Reading';
    });
  }

  /* ── 3. FADE-IN ON SCROLL (scroll / IntersectionObserver) ── */
  const fadeEls = document.querySelectorAll('.fade-in');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    fadeEls.forEach(function (el) { observer.observe(el); });
  } else {
    fadeEls.forEach(function (el) { el.classList.add('visible'); });
  }

  /* ── 4. KEYBOARD CAROUSEL NAVIGATION (keydown event) ── */
  document.addEventListener('keydown', function (e) {
    const carousel = document.getElementById('heroCarousel');
    if (!carousel) return;
    if (e.key === 'ArrowLeft') {
      const bsCarousel = bootstrap.Carousel.getInstance(carousel);
      if (bsCarousel) bsCarousel.prev();
    }
    if (e.key === 'ArrowRight') {
      const bsCarousel = bootstrap.Carousel.getInstance(carousel);
      if (bsCarousel) bsCarousel.next();
    }
  });

  /* ── 5. CARD HOVER — MOUSEOVER EVENT ── */
  document.querySelectorAll('.ps-card').forEach(function (card) {
    card.addEventListener('mouseover', function () {
      this.style.borderColor = 'var(--accent-red)';
    });
    card.addEventListener('mouseleave', function () {
      this.style.borderColor = 'var(--border-subtle)';
    });
  });

  /* ── 6. HIGHLIGHT ACTIVE NAV LINK ── */
  const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  navLinks.forEach(function (link) {
    const href = link.getAttribute('href');
    if (href && (href === currentPage || href.includes(currentPage.replace('.php', '')))) {
      link.classList.add('active');
      link.setAttribute('aria-current', 'page');
    }
  });

  /* ── 7. CONTACT FORM VALIDATION (submit event) ── */
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      let valid = true;

      const fields = [
        { id: 'contactName',    min: 2,  msg: 'Name must be at least 2 characters.' },
        { id: 'contactEmail',   email: true, msg: 'Please enter a valid email address.' },
        { id: 'contactSubject', min: 3,  msg: 'Subject must be at least 3 characters.' },
        { id: 'contactMessage', min: 10, msg: 'Message must be at least 10 characters.' }
      ];

      fields.forEach(function (f) {
        const group = document.getElementById(f.id)?.closest('.ps-form-group');
        const input = document.getElementById(f.id);
        if (!input || !group) return;
        group.classList.remove('has-error');
        const val = input.value.trim();
        let err = false;
        if (f.email) {
          err = !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
        } else {
          err = val.length < f.min;
        }
        if (err) {
          group.classList.add('has-error');
          group.querySelector('.error-msg').textContent = f.msg;
          valid = false;
        }
      });

      if (valid) {
        const successDiv = document.getElementById('contactSuccess');
        if (successDiv) {
          successDiv.style.display = 'block';
          contactForm.reset();
          setTimeout(function () { successDiv.style.display = 'none'; }, 5000);
        }
      }
    });
  }

  /* ── 8. LOGIN / REGISTER FORM VALIDATION (submit event) ── */
  // Handled in login.php via fetch() calls to includes/auth.php

  /* ── 9. TOGGLE LOGIN / REGISTER TABS (click event) ── */
  const tabBtns = document.querySelectorAll('.auth-tab-btn');
  tabBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      tabBtns.forEach(function (b) { b.classList.remove('active'); });
      this.classList.add('active');
      const target = this.dataset.tab;
      document.querySelectorAll('.auth-panel').forEach(function (p) {
        p.style.display = p.id === target ? 'block' : 'none';
      });
    });
  });

  /* ── 10. PORTFOLIO FILTER (click event + show/hide logic) ── */
  const filterBtns = document.querySelectorAll('.filter-btn');
  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterBtns.forEach(function (b) { b.classList.remove('active'); });
      this.classList.add('active');
      const filter = this.dataset.filter;
      document.querySelectorAll('.portfolio-item').forEach(function (item) {
        if (filter === 'all' || item.dataset.cat === filter) {
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });

  /* ── 11. PASSWORD STRENGTH INDICATOR (keydown event) ── */
  const regPassInput = document.getElementById('regPass');
  const strengthBar  = document.getElementById('strengthBar');
  const strengthText = document.getElementById('strengthText');
  if (regPassInput && strengthBar) {
    regPassInput.addEventListener('keyup', function () {
      const val = this.value;
      let score = 0;
      if (val.length >= 8) score++;
      if (/[A-Z]/.test(val)) score++;
      if (/[0-9]/.test(val)) score++;
      if (/[^A-Za-z0-9]/.test(val)) score++;
      const colours = ['#e94560', '#f5a623', '#00d4ff', '#28a745'];
      const labels  = ['Weak', 'Fair', 'Good', 'Strong'];
      strengthBar.style.width = (score * 25) + '%';
      strengthBar.style.background = colours[score - 1] || '#555';
      if (strengthText) strengthText.textContent = labels[score - 1] || '';
    });
  }

  /* ── 12. READ MORE TOGGLE ON PROJECT CARDS (click + logic) ── */
  document.querySelectorAll('.read-more-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const target = document.getElementById(this.dataset.target);
      if (!target) return;
      const isHidden = target.style.display === 'none' || !target.style.display;
      target.style.display = isHidden ? 'block' : 'none';
      this.textContent = isHidden ? '— Read Less' : '+ Read More';
    });
  });

});
