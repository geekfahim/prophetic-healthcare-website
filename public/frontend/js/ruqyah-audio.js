(() => {
    const library = document.querySelector('[data-ruqyah-audio]');
    const iframe = library?.querySelector('[data-youtube-player]');
    if (!iframe) return;

    const find = selector => library.querySelector(selector);
    const input = find('[data-track-search] input');
    const list = find('[data-track-list]');
    const template = find('[data-track-template]');
    const count = find('[data-track-count]');
    const loading = find('[data-track-loading]');
    const unavailable = find('[data-track-unavailable]');
    const empty = find('[data-empty-search]');
    const dock = find('[data-player]');
    const videoFrame = find('[data-video-frame]');
    const undock = find('[data-undock]');
    const title = find('[data-track-title]');
    const toggle = find('[data-toggle]');
    const previous = find('[data-previous]');
    const next = find('[data-next]');
    const seek = find('[data-seek]');
    const volume = find('[data-volume]');
    const elapsed = find('[data-elapsed]');
    const duration = find('[data-duration]');
    const error = find('[data-playback-error]');
    const audio = find('audio');
    const quickActions = document.querySelector('.quick-actions');
    const site = document.body;
    const locale = document.documentElement.lang;
    const number = new Intl.NumberFormat(locale);
    const digits = new Intl.NumberFormat(locale, { useGrouping: false });
    const normalize = value => value.normalize('NFC').toLocaleLowerCase(locale).trim();
    const readTrack = row => ({
        row, video: row.dataset.video,
        label: row.querySelector('[data-title]'),
        link: row.querySelector('[data-track-action]'),
    });

    let tracks = [...list.querySelectorAll('[data-track]')].map(readTrack);
    let active;
    let source;
    let player;
    let playing = false;
    let ready = false;
    let built = tracks.length > 0;
    let dragging = false;
    let playlistCheck;
    let progressTimer;
    let playerQueue = [];

    function syncOffsets() {
        const height = element => Math.ceil(element?.getBoundingClientRect().height ?? 0);
        site.style.setProperty('--ra-player-height', height(dock) + 'px');
        site.style.setProperty('--ra-quick-height', height(quickActions) + 'px');
        site.style.setProperty('--ra-video-height', (videoFrame.hasAttribute('data-docked') ? height(videoFrame) : 0) + 'px');
    }

    function dockVideo(show) {
        videoFrame.toggleAttribute('data-docked', show);
        undock.hidden = !show;
        syncOffsets();
    }

    function filter() {
        const query = normalize(input.value);
        let matches = 0;
        for (const track of tracks) {
            track.row.hidden = !normalize(track.label.textContent).includes(query);
            if (!track.row.hidden) matches++;
        }
        count.hidden = !tracks.length;
        count.textContent = (query ? library.dataset.filteredLabel : library.dataset.countLabel)
            .replace(':shown', number.format(matches)).replace(':total', number.format(tracks.length));
        find('[data-track-search]').hidden = !tracks.length;
        empty.hidden = !tracks.length || matches > 0;
    }

    function labelTrack(track, isPlaying = false) {
        track.link.toggleAttribute('data-playing', isPlaying);
        const label = isPlaying ? library.dataset.pauseLabel : library.dataset.playLabel;
        track.link.setAttribute('aria-label', label.replace(':title', () => track.label.textContent));
    }

    function setTitle(track) {
        const name = track.label.textContent;
        if (title.textContent !== name) {
            title.textContent = name;
            title.title = name;
        }
    }

    function canPlay(track) {
        return Boolean(track && (track.link.hasAttribute('data-local-audio') || ready));
    }

    function syncButtons() {
        const index = tracks.indexOf(active);
        toggle.disabled = !active && source !== 'youtube' && !tracks.some(canPlay);
        previous.disabled = !canPlay(tracks[index - 1]);
        next.disabled = index < 0 || !canPlay(tracks[index + 1]);
        toggle.toggleAttribute('data-playing', playing);
        toggle.setAttribute('aria-label', playing ? library.dataset.pause : library.dataset.play);
        if (active) labelTrack(active, playing);
    }

    function activate(track, type) {
        if (active && active !== track) {
            active.row.removeAttribute('aria-current');
            labelTrack(active);
        }
        active = track;
        source = type;
        active.row.setAttribute('aria-current', 'true');
        setTitle(track);
    }

    function formatTime(seconds) {
        const value = Math.floor(Math.max(0, seconds || 0));
        const hours = Math.floor(value / 3600);
        const minutes = Math.floor((value % 3600) / 60);
        const parts = hours ? [hours, String(minutes).padStart(2, '0')] : [minutes];
        parts.push(String(value % 60).padStart(2, '0'));
        return parts.join(':').replace(/[0-9]/g, digit => digits.format(Number(digit)));
    }

    function syncProgress() {
        const total = source === 'youtube' ? player.getDuration() : (source ? audio.duration : 0);
        const position = source === 'youtube' ? player.getCurrentTime() : audio.currentTime;
        const valid = Number.isFinite(total) && total > 0;
        duration.textContent = formatTime(valid ? total : 0);
        seek.disabled = !valid;
        if (!dragging) {
            seek.max = String(valid ? total : 0);
            seek.value = String(valid ? position : 0);
            elapsed.textContent = formatTime(valid ? position : 0);
            seek.setAttribute('aria-valuetext', elapsed.textContent + ' / ' + duration.textContent);
        }
        if (source === 'youtube' && !volume.matches(':active')) {
            volume.value = player.isMuted() ? '0' : String(player.getVolume());
        }
    }

    function setPlaying(value) {
        playing = value;
        if (value && !progressTimer) progressTimer = setInterval(syncProgress, 300);
        if (!value && progressTimer) {
            clearInterval(progressTimer);
            progressTimer = undefined;
        }
        syncButtons();
        syncProgress();
    }

    function playLocal() {
        audio.play().catch(exception => {
            if (source === 'audio' && exception.name !== 'AbortError') error.hidden = false;
        });
    }

    function select(track) {
        const local = track.link.hasAttribute('data-local-audio');
        if (!local && !ready) return;
        error.hidden = true;
        dragging = false;

        if (local) {
            const changed = active !== track || source !== 'audio';
            activate(track, 'audio');
            if (ready) player.pauseVideo();
            dockVideo(false);
            if (changed) {
                audio.src = track.link.href;
                audio.volume = Number(volume.value) / 100;
            }
            setPlaying(false);
            playLocal();
        } else {
            const preferredVolume = Number(volume.value);
            activate(track, 'youtube');
            audio.pause();
            dockVideo(true);
            player.setVolume(preferredVolume);
            if (preferredVolume) player.unMute();
            const index = playerQueue.indexOf(track.video);
            setPlaying(false);
            if (index >= 0) player.playVideoAt(index);
            else player.loadVideoById(track.video);
        }
    }

    function togglePlayback() {
        if (!active && source !== 'youtube') {
            const first = tracks.find(canPlay);
            if (first) select(first);
            return;
        }
        error.hidden = true;
        if (source === 'youtube') {
            if (playing) player.pauseVideo();
            else {
                dockVideo(true);
                player.playVideo();
            }
        } else if (playing) {
            audio.pause();
        } else {
            playLocal();
        }
    }

    async function fillTitles() {
        const videos = [...new Set(tracks.map(track => track.video))];
        const entries = new Map();
        for (const track of tracks) {
            if (!entries.has(track.video)) entries.set(track.video, []);
            entries.get(track.video).push(track);
        }
        for (let offset = 0; offset < videos.length; offset += 18) {
            const url = new URL(library.dataset.titlesUrl, location.href);
            for (const video of videos.slice(offset, offset + 18)) url.searchParams.append('videos[]', video);
            try {
                const response = await fetch(url, { headers: { Accept: 'application/json' } });
                if (!response.ok) continue;
                for (const [video, name] of Object.entries(await response.json())) {
                    for (const track of entries.get(video) ?? []) {
                        track.label.textContent = name;
                        labelTrack(track, active === track && playing);
                        if (active === track) setTitle(track);
                    }
                }
                filter();
            } catch {
                // Keep numbered entries playable if title lookup fails.
            }
        }
    }

    function buildPlaylist() {
        if (!ready) return;
        const videos = player.getPlaylist();
        if (!Array.isArray(videos) || !videos.length) return;

        playerQueue = videos;
        if (built) return;
        built = true;
        clearInterval(playlistCheck);
        loading.hidden = true;
        unavailable.hidden = true;
        tracks = videos.flatMap((video, index) => {
            if (!/^[A-Za-z0-9_-]{11}$/.test(video)) return [];
            const row = template.content.firstElementChild.cloneNode(true);
            row.dataset.video = video;
            const track = readTrack(row);
            row.querySelector('[data-number]').textContent = number.format(index + 1);
            track.label.textContent = library.dataset.trackLabel.replace(':number', number.format(index + 1));
            track.link.href = 'https://www.youtube.com/watch?v=' + video;
            labelTrack(track);
            return [track];
        });
        list.append(...tracks.map(track => track.row));
        filter();
        syncButtons();
        fillTitles();
    }

    function handleReady(event) {
        player = event.target;
        ready = true;
        if (!player.getPlaylist()?.length) player.cuePlaylist({ list: iframe.dataset.playlist, listType: 'playlist' });
        buildPlaylist();
        syncButtons();
        if (built) return;

        let attempts = 0;
        playlistCheck = setInterval(() => {
            buildPlaylist();
            if (++attempts >= 20 && !built) {
                clearInterval(playlistCheck);
                loading.hidden = true;
                unavailable.hidden = false;
            }
        }, 300);
    }

    function attachPlayer() {
        player = new YT.Player(iframe, {
            events: {
                onReady: handleReady,
                onStateChange: event => {
                    buildPlaylist();
                    const states = YT.PlayerState;
                    if (event.data === states.PLAYING) {
                        if (document.hidden) {
                            player.pauseVideo();
                            return;
                        }
                        const video = playerQueue[player.getPlaylistIndex()];
                        const track = tracks.find(entry => entry.video === video);
                        if (track && (source !== 'youtube' || active?.video !== video)) activate(track, 'youtube');
                        if (!track && source !== 'youtube') {
                            if (active) {
                                active.row.removeAttribute('aria-current');
                                labelTrack(active);
                            }
                            active = undefined;
                            source = 'youtube';
                            title.textContent = iframe.title;
                            title.title = iframe.title;
                        }
                        audio.pause();
                        dockVideo(true);
                        setPlaying(true);
                    } else if (source === 'youtube' && [states.PAUSED, states.ENDED, states.CUED].includes(event.data)) {
                        setPlaying(false);
                    }
                },
                onError: () => {
                    loading.hidden = true;
                    unavailable.hidden = false;
                    if (source === 'youtube') {
                        error.hidden = false;
                        setPlaying(false);
                        syncOffsets();
                    }
                },
            },
        });
    }

    dock.hidden = false;
    site.classList.add('ra-player-active');
    syncOffsets();
    if (window.ResizeObserver) {
        const observer = new ResizeObserver(syncOffsets);
        for (const element of [dock, quickActions, videoFrame]) if (element) observer.observe(element);
    }
    window.addEventListener('resize', syncOffsets);
    filter();
    syncButtons();
    loading.hidden = built;

    input.addEventListener('input', filter);
    toggle.addEventListener('click', togglePlayback);
    previous.addEventListener('click', () => select(tracks[tracks.indexOf(active) - 1]));
    next.addEventListener('click', () => select(tracks[tracks.indexOf(active) + 1]));
    undock.addEventListener('click', () => {
        player?.pauseVideo();
        dockVideo(false);
        toggle.focus({ preventScroll: true });
    });

    seek.addEventListener('input', () => {
        dragging = true;
        elapsed.textContent = formatTime(Number(seek.value));
        seek.setAttribute('aria-valuetext', elapsed.textContent + ' / ' + duration.textContent);
    });
    seek.addEventListener('change', () => {
        const position = Number(seek.value);
        if (source === 'youtube') player.seekTo(position, true);
        else if (source === 'audio') audio.currentTime = position;
        dragging = false;
    });
    seek.addEventListener('blur', () => { dragging = false; });
    volume.addEventListener('input', () => {
        const value = Number(volume.value);
        audio.volume = value / 100;
        if (ready) {
            player.setVolume(value);
            if (value) player.unMute();
        }
    });

    audio.addEventListener('play', () => { if (source === 'audio') setPlaying(true); });
    audio.addEventListener('pause', () => { if (source === 'audio') setPlaying(false); });
    audio.addEventListener('ended', () => { if (source === 'audio') setPlaying(false); });
    for (const event of ['loadedmetadata', 'durationchange', 'seeked']) {
        audio.addEventListener(event, () => { if (source === 'audio') syncProgress(); });
    }
    audio.addEventListener('error', () => {
        if (source !== 'audio') return;
        error.hidden = false;
        setPlaying(false);
    });

    list.addEventListener('click', event => {
        const link = event.target.closest('[data-track-action]');
        if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        const track = tracks.find(entry => entry.link === link);
        if (!canPlay(track)) return;
        event.preventDefault();
        if (track === active) togglePlayback();
        else select(track);
    });

    list.addEventListener('keydown', event => {
        const link = event.target.closest('[data-track-action]');
        if (event.key === ' ' && link && canPlay(tracks.find(track => track.link === link))) {
            event.preventDefault();
            link.click();
        }
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden && ready && source === 'youtube') player.pauseVideo();
    });

    if (window.YT?.Player) {
        attachPlayer();
    } else {
        window.onYouTubeIframeAPIReady = attachPlayer;
        const script = document.createElement('script');
        script.src = 'https://www.youtube.com/iframe_api';
        script.async = true;
        script.onerror = () => {
            loading.hidden = true;
            unavailable.hidden = false;
        };
        document.head.append(script);
    }
})();
