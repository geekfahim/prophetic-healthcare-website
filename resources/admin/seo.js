const form = document.querySelector('#page-seo');

if (form) {
    const fields = form.elements;
    const source = form.querySelector('#share-image').dataset;
    const upload = fields.image;
    const remove = fields.remove_image;
    const alt = fields.image_alt;
    let localUrl;

    function render() {
        const own = localUrl || (!remove?.checked && source.saved);
        const url = own || source.fallback;
        alt.disabled = !own;
        alt.required = Boolean(own);
        form.querySelector('#image-source').hidden = Boolean(own) || !source.fallback;
        form.querySelector('#noindex-note').hidden = fields.indexable.value !== '0';

        for (const field of ['title', 'description']) {
            const base = fields[field].value.trim() || fields[field].placeholder;
            const og = fields['og_' + field].value.trim() || base;
            const twitter = fields['twitter_' + field].value.trim() || og;
            const element = field === 'title' ? 'strong' : 'p';
            for (const [key, value] of Object.entries({ snippet: base, og, twitter })) {
                form.querySelector('[data-preview="' + key + '"] ' + element).textContent = value;
            }
        }
        for (const media of form.querySelectorAll('.seo-media')) {
            const existing = media.querySelector('img');
            media.querySelector('span').hidden = Boolean(url);
            if (!url) {
                existing?.remove();
                continue;
            }
            const img = existing ?? new Image();
            if (img.getAttribute('src') !== url) img.src = url;
            img.alt = own ? alt.value : source.fallbackAlt;
            if (!existing) media.prepend(img);
        }
    }

    function updateImage() {
        if (localUrl) URL.revokeObjectURL(localUrl);
        const file = upload.files[0];
        localUrl = file ? URL.createObjectURL(file) : null;
        if (file && remove) remove.checked = false;
        render();
    }

    remove?.addEventListener('change', () => {
        if (remove.checked) upload.value = '';
        updateImage();
    });
    upload.addEventListener('change', updateImage);
    form.querySelector('[data-seo-autofill]')?.addEventListener('click', () => {
        for (const field of ['title', 'description']) {
            const base = fields[field];
            const social = fields['og_' + field];
            const twitter = fields['twitter_' + field];
            if (!base.value.trim()) base.value = base.placeholder;
            if (!social.value.trim()) social.value = base.value;
            if (!twitter.value.trim()) twitter.value = social.value;
        }
        const status = form.querySelector('[data-seo-autofill-status]');
        status.textContent = status.dataset.complete;
        render();
    });
    form.addEventListener('input', render);
    updateImage();
}
