(() => {
  // Mark page as JS-ready immediately — enables scroll-reveal animations via CSS
  // Without this class, all .reveal elements remain fully visible (progressive enhancement)
  document.documentElement.classList.add('js-ready');

  // Mobile nav toggle
  const toggle = document.querySelector('[data-mobile-toggle]');
  const drawer = document.querySelector('[data-mobile-drawer]');
  if (toggle && drawer) {
    toggle.addEventListener('click', () => {
      const open = drawer.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('click', (e) => {
      if (!toggle.contains(e.target) && !drawer.contains(e.target)) {
        drawer.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // Tabs (The Process page)
  document.querySelectorAll('[data-tabs]').forEach((wrap) => {
    const tabs   = wrap.querySelectorAll('[role="tab"]');
    const panels = wrap.querySelectorAll('[role="tabpanel"]');
    const setActive = (id) => {
      tabs.forEach(t => t.setAttribute('aria-selected', t.getAttribute('aria-controls') === id ? 'true' : 'false'));
      panels.forEach(p => p.hidden = (p.id !== id));
    };
    tabs.forEach(t => t.addEventListener('click', () => setActive(t.getAttribute('aria-controls'))));
  });

  // Favorites (localStorage)
  const key = 'marine_favorites_v1';
  const getFavs = () => {
    try { return JSON.parse(localStorage.getItem(key) || '[]'); } catch { return []; }
  };
  const setFavs = (arr) => localStorage.setItem(key, JSON.stringify(arr));

  const refreshFavButtons = () => {
    const favs = new Set(getFavs());
    document.querySelectorAll('[data-fav]').forEach(btn => {
      const id     = btn.getAttribute('data-fav');
      const active = favs.has(id);
      btn.setAttribute('aria-pressed', String(active));
      btn.textContent = active ? 'Saved' : 'Save';
    });
  };

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-fav]');
    if (!btn) return;
    e.preventDefault();
    const id   = btn.getAttribute('data-fav');
    const favs = new Set(getFavs());
    if (favs.has(id)) favs.delete(id); else favs.add(id);
    setFavs([...favs]);
    refreshFavButtons();
  });

  refreshFavButtons();

  // Scroll reveal — only observe elements explicitly marked .reveal in HTML
  // Never auto-add .reveal via JS to avoid invisible content if observer is slow
  const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Always make all content visible immediately (no blank sections)
  const makeAllVisible = () => {
    document.querySelectorAll('.reveal').forEach(el => el.classList.add('in-view'));
  };

  if (!reduceMotion && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('in-view');
          io.unobserve(e.target);
        }
      });
    }, { threshold: 0.05, rootMargin: '0px 0px 0px 0px' });

    // Only observe elements explicitly marked .reveal in HTML
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));

    // Short fallback: if observer hasn't fired within 600ms, show everything
    setTimeout(() => {
      document.querySelectorAll('.reveal:not(.in-view)').forEach(el => el.classList.add('in-view'));
    }, 600);

  } else {
    // No IntersectionObserver or reduced motion — show everything immediately
    makeAllVisible();
  }

  // Hero subtle parallax
  const heroBg = document.querySelector('.hero-bg');
  if (heroBg && !reduceMotion) {
    window.addEventListener('scroll', () => {
      heroBg.style.transform = 'scale(1.04) translateY(' + (window.scrollY * 0.18) + 'px)';
    }, { passive: true });
  }

})();
