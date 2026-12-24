(() => {
    const library = document.querySelector('[data-ruqyah-audio]');
    const iframe = library?.querySelector('[data-youtube-player]');
    if (!iframe) return;

    const search = library.querySelector('[data-track-search]');
    const input = search.querySelector('input');
    const list = library.querySelector('[data-track-list]');
    const template = library.querySelector('[data-track-template]');
    const loading = library.querySelector('[data-track-loading]');
    const unavailable = library.querySelector('[data-track-unavailable]');
    const empty = library.querySelector('[data-empty-search]');
    const title = library.querySelector('[data-track-title]');
    const audio = library.querySelector('audio');
    const error = library.querySelector('[data-playback-error]');
    const normalize = value => value.normalize('NFC').toLocaleLowerCase().trim();
    let rows = [...list.querySelectorAll('[data-track]')];
    let activeLink;
    let player;
    let ready = false;
    let built = rows.length > 0;
    let checkTimer;

    function filter() {
        const query = normalize(input.value);
        let matches = 0;
        for (const row of rows) {
            row.hidden = !normalize(row.querySelector('[data-title]').textContent).includes(query);
            if (!row.hidden) matches++;
        }
        search.hidden = !rows.length;
        empty.hidden = !rows.length || matches > 0;
    }

    async function fillTitles(entries) {
        const videos = [...new Set(entries.map(entry => entry.video))];
        const byVideo = new Map();
        for (const entry of entries) {
            if (!byVideo.has(entry.video)) byVideo.set(entry.video, []);
            byVideo.get(entry.video).push(entry);
        }

        for (let offset = 0; offset < videos.length; offset += 18) {
            const url = new URL(library.dataset.titlesUrl, location.href);
            for (const video of videos.slice(offset, offset + 18)) {
                url.searchParams.append('videos[]', video);
            }
            try {
                const response = await fetch(url, { headers: { Accept: 'application/json' } });
                if (!response.ok) continue;
                for (const [video, name] of Object.entries(await response.json())) {
                    for (const { nameNode, link } of byVideo.get(video) ?? []) {
                        nameNode.textContent = name;
                        link.setAttribute('aria-label', library.dataset.playLabel.replace(':title', () => name));
                    }
                }
                filter();
            } catch {
                // The numbered entries remain playable when title metadata is unavailable.
            }
        }
    }

    function buildPlaylist() {
        if (!ready || built) return;
        const videos = player.getPlaylist();
        if (!Array.isArray(videos) || !videos.length) return;

        built = true;
        clearInterval(checkTimer);
        loading.hidden = true;
        unavailable.hidden = true;
        const count = new Intl.NumberFormat(document.documentElement.lang);
        const entries = [];

        videos.forEach((video, index) => {
            if (!/^[A-Za-z0-9_-]{11}$/.test(video)) return;
            const row = template.content.firstElementChild.cloneNode(true);
            const nameNode = row.querySelector('[data-title]');
            const link = row.querySelector('[data-video]');
            nameNode.textContent = library.dataset.trackLabel.replace(':number', count.format(index + 1));
            link.dataset.video = video;
            link.dataset.index = String(index);
            link.href = 'https://www.youtube.com/watch?v=' + video;
            link.setAttribute('aria-label', library.dataset.playLabel.replace(':title', nameNode.textContent));
            entries.push({ video, row, nameNode, link });
        });

        rows = entries.map(entry => entry.row);
        list.append(...rows);
        filter();
        fillTitles(entries);
    }

    function handleReady(event) {
        player = event.target;
        ready = true;
        if (!player.getPlaylist()?.length) {
            player.cuePlaylist({ list: iframe.dataset.playlist, listType: 'playlist' });
        }
        buildPlaylist();
        if (built) return;

        let attempts = 0;
        checkTimer = setInterval(() => {
            buildPlaylist();
            if (++attempts >= 20 && !built) {
                clearInterval(checkTimer);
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
                    if (event.data === YT.PlayerState.PLAYING) audio.pause();
                },
                onError: () => {
                    loading.hidden = true;
                    unavailable.hidden = false;
                },
            },
        });
    }

    filter();
    loading.hidden = built;
    input.addEventListener('input', filter);
    audio.addEventListener('error', () => { error.hidden = false; });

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

    library.addEventListener('click', event => {
        const link = event.target.closest('[data-play], [data-video]');
        if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        const video = link.dataset.video;
        if (video && !ready) return;

        event.preventDefault();
        activeLink?.removeAttribute('aria-current');
        link.setAttribute('aria-current', 'true');
        const changed = activeLink !== link;
        activeLink = link;
        error.hidden = true;

        if (video) {
            audio.pause();
            audio.hidden = true;
            title.hidden = true;
            const index = link.dataset.index === undefined
                ? player.getPlaylist()?.indexOf(video) ?? -1
                : Number(link.dataset.index);
            if (index >= 0) player.playVideoAt(index);
            else player.loadVideoById(video);
            iframe.scrollIntoView({ block: 'nearest' });
            return;
        }

        if (ready) player.pauseVideo();
        if (changed) {
            title.textContent = link.closest('[data-track]').querySelector('[data-title]').textContent;
            audio.src = link.href;
        }
        title.hidden = false;
        audio.hidden = false;
        audio.play().catch(exception => {
            if (activeLink === link && exception.name !== 'AbortError' && exception.name !== 'NotAllowedError') {
                error.hidden = false;
            }
        });
    });
})();
