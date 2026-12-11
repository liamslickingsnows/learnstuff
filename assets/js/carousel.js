(function () {
  const track = document.querySelector('[data-track]');
  const prev = document.querySelector('[data-prev]');
  const next = document.querySelector('[data-next]');
  if (!track || !prev || !next) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  function step() {
    const card = track.querySelector('.card');
    const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
    return card ? card.getBoundingClientRect().width + gap : track.clientWidth;
  }

  function updateButtons() {
    const max = track.scrollWidth - track.clientWidth;
    prev.disabled = track.scrollLeft <= 1;
    next.disabled = track.scrollLeft >= max - 1;
  }

  function scrollByCard(direction) {
    track.scrollBy({ left: direction * step(), behavior: reduceMotion.matches ? 'auto' : 'smooth' });
  }

  prev.addEventListener('click', () => scrollByCard(-1));
  next.addEventListener('click', () => scrollByCard(1));
  track.addEventListener('scroll', updateButtons, { passive: true });
  window.addEventListener('resize', updateButtons);
  updateButtons();
})();
