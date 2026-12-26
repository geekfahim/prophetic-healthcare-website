(() => {
    const form = document.getElementById('welcome-audio-settings');
    const preview = form.querySelector('[data-audio-preview]');
    const { source, audio, media_id: library, volume } = form.elements;
    let objectUrl;

    function updateVolume() {
        preview.volume = Math.max(0, Math.min(100, Number(volume.value))) / 100;
    }

    function updatePreview() {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = undefined;

        const kind = source.value;
        for (const field of form.querySelectorAll('[data-audio-field]')) {
            field.hidden = field.dataset.audioField !== kind;
        }
        audio.required = kind === 'upload';
        library.required = kind === 'library';

        let url;
        if (kind === 'upload' && audio.files[0]) {
            objectUrl = URL.createObjectURL(audio.files[0]);
            url = objectUrl;
        } else if (kind === 'library') {
            url = library.selectedOptions[0]?.dataset.url;
        } else if (kind === 'current' || kind === 'default') {
            url = preview.dataset[kind];
        }

        preview.pause();
        if (url) preview.src = url;
        else preview.removeAttribute('src');
        preview.hidden = !url;
        updateVolume();
    }

    for (const field of [source, audio, library]) field.addEventListener('change', updatePreview);
    volume.addEventListener('input', updateVolume);
    updatePreview();
})();
