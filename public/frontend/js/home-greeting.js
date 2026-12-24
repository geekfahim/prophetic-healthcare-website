(() => {
    const controls = document.querySelector('[data-welcome-audio]');
    if (!controls) return;

    const player = controls.querySelector('audio');
    const play = controls.querySelector('[data-audio-play]');
    const mute = controls.querySelector('[data-audio-mute]');
    const settings = controls.dataset;
    const key = 'prophetic-healthcare:welcome-audio';
    const day = 24 * 60 * 60 * 1000;
    let timer;
    let eligibleAt;
    let attempted = false;
    let pending = false;

    function read(storage, name) {
        try {
            return window[storage].getItem(name);
        } catch {
            return undefined;
        }
    }

    function write(storage, name, data) {
        try {
            window[storage].setItem(name, data);
        } catch {
            // The current page still respects the preference without storage.
        }
    }

    function readPreferences() {
        try {
            const preferences = JSON.parse(read('localStorage', key) || '{}');
            return preferences && typeof preferences === 'object' ? preferences : {};
        } catch {
            return {};
        }
    }

    let preferences = readPreferences();
    function remember(values) {
        preferences = { ...readPreferences(), ...preferences, ...values };
        write('localStorage', key, JSON.stringify(preferences));
    }

    function render() {
        const isPlaying = !player.paused && !player.ended;
        play.setAttribute('aria-label', isPlaying ? play.dataset.pauseLabel : play.dataset.playLabel);
        play.querySelector('[data-icon-play]').toggleAttribute('hidden', isPlaying);
        play.querySelector('[data-icon-pause]').toggleAttribute('hidden', !isPlaying);
        mute.setAttribute('aria-pressed', String(player.muted));
        mute.querySelector('[data-icon-sound]').toggleAttribute('hidden', player.muted);
        mute.querySelector('[data-icon-muted]').toggleAttribute('hidden', !player.muted);
    }

    function canAutoplay() {
        if (attempted || pending || document.hidden || player.muted || player.volume === 0 || preferences.paused) return false;
        const last = Math.max(Number(preferences.lastPlayed) || 0, Number(readPreferences().lastPlayed) || 0);
        switch (settings.frequency) {
            case 'daily':
                return read('localStorage', key) !== undefined && Date.now() - last >= day;
            case 'once':
                return read('localStorage', key) !== undefined && !last;
            case 'session':
                return read('sessionStorage', key) === null;
            case 'always':
                return true;
            default:
                return false;
        }
    }

    async function start() {
        if (pending) return;
        pending = true;
        if (!player.hasAttribute('src')) player.src = settings.url;
        try {
            await player.play();
            attempted = true;
            if (!player.muted && player.volume > 0) {
                remember({ lastPlayed: Date.now() });
                write('sessionStorage', key, 'played');
            }
        } catch {
            // A delayed play can lose browser activation. The next gesture or Play can retry.
        } finally {
            pending = false;
            render();
        }
    }

    function onInteraction(event) {
        if (!event.isTrusted || !canAutoplay() || controls.contains(event.target)) return;
        if (event.target.closest?.('input, textarea, select, [contenteditable="true"], button[type="submit"]')) return;
        const link = event.target.closest?.('a[href]');
        if (link && !link.getAttribute('href').startsWith('#')) return;

        eligibleAt ??= Date.now() + Number(settings.delay) * 1000;
        const remaining = eligibleAt - Date.now();
        if (remaining <= 0) {
            clearTimeout(timer);
            start();
        } else {
            clearTimeout(timer);
            timer = setTimeout(() => { if (canAutoplay()) start(); }, remaining);
        }
    }

    player.volume = Math.max(0, Math.min(100, Number(settings.volume))) / 100;
    player.muted = preferences.muted === true;
    for (const event of ['play', 'pause', 'ended', 'volumechange']) player.addEventListener(event, render);

    play.addEventListener('click', () => {
        clearTimeout(timer);
        if (!player.paused && !player.ended) {
            remember({ paused: true });
            player.pause();
        } else {
            remember({ paused: false });
            start();
        }
    });
    mute.addEventListener('click', () => {
        clearTimeout(timer);
        player.muted = !player.muted;
        remember({ muted: player.muted });
        render();
    });
    window.addEventListener('storage', event => {
        if (event.key !== key) return;
        preferences = readPreferences();
        player.muted = preferences.muted === true;
        if (preferences.paused && !player.paused) player.pause();
        render();
    });

    controls.hidden = false;
    render();
    document.addEventListener('click', onInteraction, true);
})();
