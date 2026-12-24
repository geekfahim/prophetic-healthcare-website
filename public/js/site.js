// Mobile menu
const burger = document.querySelector('.burger');
const nav = document.getElementById('nav');
burger?.addEventListener('click', () => {
  const open = nav.classList.toggle('open');
  burger.setAttribute('aria-expanded', open);
});

// Stat counters (run once when visible)
const nums = document.querySelectorAll('[data-count]');
const fmt = new Intl.NumberFormat('bn-BD');
const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
const run = el => {
  const end = +el.dataset.count;
  if (reduce) { el.textContent = fmt.format(end); return; }
  const t0 = performance.now(), dur = 1400;
  const tick = t => {
    const p = Math.min((t - t0) / dur, 1);
    el.textContent = fmt.format(Math.round(end * (1 - Math.pow(1 - p, 3))));
    if (p < 1) requestAnimationFrame(tick);
  };
  requestAnimationFrame(tick);
};
if ('IntersectionObserver' in window) {
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { run(e.target); io.unobserve(e.target); }
  }));
  nums.forEach(n => io.observe(n));
} else nums.forEach(run);
