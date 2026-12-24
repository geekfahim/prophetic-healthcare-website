const heroCarousel = document.querySelector('[data-hero-carousel]');

if (heroCarousel) {
    const slides = [...heroCarousel.querySelectorAll('.hero-carousel-slide')];
    const controls = heroCarousel.querySelector('.hero-carousel-controls');
    const pause = controls.querySelector('[data-carousel-pause]');
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    let active = 0;
    let paused = false;
    let hovered = false;
    let inView = true;
    let timer;

    function nextSlide() {
        slides.forEach(slide => slide.classList.remove('is-leaving'));
        slides[active].classList.remove('is-active');
        slides[active].classList.add('is-leaving');
        slides[active].setAttribute('aria-hidden', 'true');
        active = (active + 1) % slides.length;
        slides[active].classList.add('is-active');
        slides[active].removeAttribute('aria-hidden');
    }

    function schedule() {
        clearTimeout(timer);
        pause.hidden = reducedMotion.matches;
        if (!inView || paused || hovered || reducedMotion.matches || document.hidden || heroCarousel.contains(document.activeElement)) return;
        timer = setTimeout(() => {
            nextSlide();
            schedule();
        }, 2500);
    }

    controls.hidden = false;
    controls.querySelector('[data-carousel-next]').addEventListener('click', () => {
        nextSlide();
        schedule();
    });
    pause.addEventListener('click', () => {
        paused = !paused;
        pause.setAttribute('aria-pressed', String(paused));
        pause.querySelector('[data-pause-icon]').hidden = paused;
        pause.querySelector('[data-play-icon]').hidden = !paused;
        schedule();
    });
    heroCarousel.addEventListener('pointerenter', event => {
        if (event.pointerType === 'mouse') hovered = true;
        schedule();
    });
    heroCarousel.addEventListener('pointerleave', () => {
        hovered = false;
        schedule();
    });
    heroCarousel.addEventListener('focusin', schedule);
    heroCarousel.addEventListener('focusout', () => queueMicrotask(schedule));
    document.addEventListener('visibilitychange', schedule);
    reducedMotion.addEventListener('change', schedule);
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            inView = entry.isIntersecting;
            schedule();
        }).observe(heroCarousel);
    }
    schedule();
}
