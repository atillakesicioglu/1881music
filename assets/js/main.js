// ============================================================
// 1881 Music - Ana Site JavaScript
// ============================================================

document.addEventListener('DOMContentLoaded', () => {

  // ---- Sticky Header ----
  const header = document.getElementById('siteHeader');
  if (header) {
    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 50);
    });
  }

  // ---- Mobile Nav Toggle ----
  const navToggle = document.getElementById('navToggle');
  const navMenu   = document.getElementById('navMenu');
  if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => {
      navMenu.classList.toggle('open');
      const open = navMenu.classList.contains('open');
      navToggle.setAttribute('aria-expanded', open);
      navToggle.querySelectorAll('span').forEach((s, i) => {
        if (open) {
          if (i === 0) s.style.transform = 'translateY(7px) rotate(45deg)';
          if (i === 1) s.style.opacity = '0';
          if (i === 2) s.style.transform = 'translateY(-7px) rotate(-45deg)';
        } else {
          s.style.transform = '';
          s.style.opacity = '';
        }
      });
    });

    // Close on outside click
    document.addEventListener('click', (e) => {
      if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
        navMenu.classList.remove('open');
        navToggle.querySelectorAll('span').forEach(s => {
          s.style.transform = '';
          s.style.opacity = '';
        });
      }
    });
  }

  // ---- Hero Particles ----
  const particleContainer = document.querySelector('.hero-particles');
  if (particleContainer) {
    for (let i = 0; i < 20; i++) {
      const p = document.createElement('div');
      p.className = 'particle';
      p.style.left = Math.random() * 100 + '%';
      p.style.animationDuration = (8 + Math.random() * 12) + 's';
      p.style.animationDelay    = (Math.random() * 8) + 's';
      p.style.width = p.style.height = (1 + Math.random() * 3) + 'px';
      particleContainer.appendChild(p);
    }
  }

  // ---- Artist Search ----
  const searchInput = document.getElementById('artistSearch');
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      const q = searchInput.value.toLowerCase().trim();
      document.querySelectorAll('.artist-card').forEach(card => {
        const name = card.querySelector('.artist-card-name')?.textContent.toLowerCase() || '';
        const bio  = card.querySelector('.artist-card-bio')?.textContent.toLowerCase()  || '';
        card.style.display = (name.includes(q) || bio.includes(q)) ? '' : 'none';
      });
      const visible = document.querySelectorAll('.artist-card:not([style*="display: none"])').length;
      const emptyEl = document.getElementById('searchEmpty');
      if (emptyEl) emptyEl.style.display = visible === 0 ? 'block' : 'none';
    });
  }

  // ---- YouTube Modal ----
  const modal      = document.getElementById('ytModal');
  const ytFrame    = document.getElementById('ytFrame');
  const ytTitle    = document.getElementById('ytModalTitle');
  const closeBtn   = document.getElementById('ytModalClose');
  const overlay    = document.getElementById('ytModalOverlay');

  function openModal(videoId, title) {
    if (!modal || !ytFrame) return;
    ytFrame.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
    if (ytTitle) ytTitle.textContent = title || '';
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    if (!modal || !ytFrame) return;
    modal.classList.remove('active');
    ytFrame.src = '';
    document.body.style.overflow = '';
  }

  if (closeBtn)  closeBtn.addEventListener('click', closeModal);
  if (overlay)   overlay.addEventListener('click', closeModal);
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

  // Song card clicks (grid view)
  document.querySelectorAll('.song-card[data-video-id]').forEach(card => {
    card.addEventListener('click', () => {
      openModal(card.dataset.videoId, card.dataset.title || '');
    });
  });

  // Song list item clicks (detail page)
  document.querySelectorAll('.song-list-item[data-video-id]').forEach(item => {
    item.addEventListener('click', () => {
      openModal(item.dataset.videoId, item.dataset.title || '');
    });
  });

  // Play buttons
  document.querySelectorAll('[data-play-video]').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      openModal(btn.dataset.playVideo, btn.dataset.playTitle || '');
    });
  });

  // ---- Scroll Reveal ----
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.artist-card, .song-card, .about-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    revealObserver.observe(el);
  });

  // IntersectionObserver visible handler
  const visibleObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        visibleObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.artist-card, .song-card, .about-card').forEach(el => {
    visibleObserver.observe(el);
  });

});
