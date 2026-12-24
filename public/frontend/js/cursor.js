(() => {
    const motion = matchMedia('(hover:hover) and (pointer:fine) and (prefers-reduced-motion:no-preference) and (forced-colors:none)');
    const excluded = 'input, textarea, select, [contenteditable]:not([contenteditable="false"]), iframe';
    let dot;
    let frame = 0;
    let targetX = 0;
    let targetY = 0;
    let x = 0;
    let y = 0;
    let lastFrame = 0;
    let visible = false;

    function draw() {
        // A slight offset keeps the dot clear of the native pointer and text.
        dot.style.transform = `translate3d(${x + 8}px, ${y + 9}px, 0)`;
    }

    function animate(now) {
        frame = 0;
        const elapsed = lastFrame ? Math.min(now - lastFrame, 50) : 16;
        lastFrame = now;
        const ease = 1 - Math.exp(-elapsed / 72);
        x += (targetX - x) * ease;
        y += (targetY - y) * ease;

        if (Math.hypot(targetX - x, targetY - y) < 0.3) {
            x = targetX;
            y = targetY;
            lastFrame = 0;
        } else {
            frame = requestAnimationFrame(animate);
        }

        draw();
    }

    function hide() {
        if (!visible) return;
        visible = false;
        dot.classList.remove('is-visible');
        cancelAnimationFrame(frame);
        frame = 0;
        lastFrame = 0;
    }

    function follow(event) {
        if (event.pointerType !== 'mouse' || event.target.closest?.(excluded)) {
            hide();
            return;
        }

        targetX = event.clientX;
        targetY = event.clientY;
        if (!visible) {
            x = targetX;
            y = targetY;
            draw();
            dot.classList.add('is-visible');
            visible = true;
        } else if (!frame) {
            frame = requestAnimationFrame(animate);
        }
    }

    function syncPreference() {
        if (motion.matches) {
            if (!dot) {
                dot = document.createElement('span');
                dot.className = 'cursor-follower';
                dot.setAttribute('aria-hidden', 'true');
                document.body.append(dot);
            }
            document.addEventListener('pointermove', follow, { passive: true });
        } else {
            document.removeEventListener('pointermove', follow);
            hide();
        }
    }

    document.documentElement.addEventListener('pointerleave', hide);
    window.addEventListener('blur', hide);
    document.addEventListener('visibilitychange', () => { if (document.hidden) hide(); });
    motion.addEventListener('change', syncPreference);
    syncPreference();
})();
