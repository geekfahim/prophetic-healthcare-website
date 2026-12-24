(() => {
  const desktop = matchMedia('(min-width: 1101px) and (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference) and (forced-colors: none)');
  const heroes = '.hero:has(.hero-particles), .phero:has(.hero-particles)';
  const clamp = value => Math.max(-1, Math.min(1, value));
  const heroTweens = new Map();
  let hero = null;
  let heroBounds;
  let pointer;
  let frame = 0;

  function updateHero(next, x, y) {
    if (next !== hero) {
      heroTweens.get(hero)?.x(0);
      heroTweens.get(hero)?.y(0);
      hero = next;
      if (hero) heroBounds = hero.getBoundingClientRect();
    }
    if (!hero || !heroBounds.width || !heroBounds.height) return;

    let tween = heroTweens.get(hero);
    if (!tween) {
      const element = hero;
      const offset = { x: 0, y: 0 };
      const options = {
        duration: 0.7,
        ease: 'power3.out',
        onUpdate: () => {
          element.style.setProperty('--hero-pointer-x', `${offset.x.toFixed(2)}px`);
          element.style.setProperty('--hero-pointer-y', `${offset.y.toFixed(2)}px`);
        },
      };
      tween = { x: gsap.quickTo(offset, 'x', options), y: gsap.quickTo(offset, 'y', options) };
      heroTweens.set(hero, tween);
    }
    tween.x(8 * clamp((x - heroBounds.left) / heroBounds.width * 2 - 1));
    tween.y(6 * clamp((y - heroBounds.top) / heroBounds.height * 2 - 1));
  }

  function follow(event) {
    if (event.pointerType !== 'mouse' || !(event.target instanceof Element)) return;
    pointer = event;
    if (frame) return;
    frame = requestAnimationFrame(() => {
      frame = 0;
      const { target, clientX, clientY } = pointer;
      if (window.gsap) updateHero(target.closest(heroes), clientX, clientY);
    });
  }

  function reset() {
    cancelAnimationFrame(frame);
    frame = 0;
    pointer = null;
    updateHero(null);
  }

  function leave(event) {
    if (!event.relatedTarget) reset();
  }

  function sync() {
    const listen = desktop.matches ? 'addEventListener' : 'removeEventListener';
    document[listen]('pointermove', follow, { passive: true });
    document[listen]('pointerout', leave, { passive: true });
    window[listen]('scroll', reset, { passive: true, capture: true });
    window[listen]('resize', reset, { passive: true });
    window[listen]('blur', reset);
    if (desktop.matches) return;

    reset();
    for (const [element, tween] of heroTweens) {
      tween.x.tween.kill();
      tween.y.tween.kill();
      element.style.removeProperty('--hero-pointer-x');
      element.style.removeProperty('--hero-pointer-y');
    }
    heroTweens.clear();
  }

  desktop.addEventListener('change', sync);
  sync();
})();
