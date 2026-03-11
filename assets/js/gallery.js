(() => {
  const main = document.querySelector('[data-gallery-main]');
  const thumbs = document.querySelectorAll('[data-gallery-thumb]');
  if (!main || thumbs.length === 0) return;

  const setSrc = (src) => {
    const img = main.querySelector('img');
    if (img) img.src = src;
    main.setAttribute('data-current', src);
  };

  thumbs.forEach(t => t.addEventListener('click', () => setSrc(t.getAttribute('data-src'))));

  // Lightbox (simple)
  main.addEventListener('click', () => {
    const src = main.getAttribute('data-current') || main.querySelector('img')?.src;
    if (!src) return;
    const overlay = document.createElement('div');
    overlay.style.position = 'fixed';
    overlay.style.inset = '0';
    overlay.style.background = 'rgba(0,0,0,.75)';
    overlay.style.display = 'grid';
    overlay.style.placeItems = 'center';
    overlay.style.padding = '20px';
    overlay.style.zIndex = '9999';
    overlay.tabIndex = -1;

    const img = document.createElement('img');
    img.src = src;
    img.alt = 'Full-size listing photo';
    img.style.maxWidth = 'min(1100px, 95vw)';
    img.style.maxHeight = '85vh';
    img.style.borderRadius = '16px';
    img.style.boxShadow = '0 30px 90px rgba(0,0,0,.55)';
    overlay.appendChild(img);

    const hint = document.createElement('div');
    hint.textContent = 'Click anywhere to close';
    hint.style.color = 'rgba(255,255,255,.80)';
    hint.style.fontFamily = 'Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial';
    hint.style.marginTop = '12px';
    overlay.appendChild(hint);

    overlay.addEventListener('click', () => overlay.remove());
    document.body.appendChild(overlay);
    overlay.focus();
  });
})();