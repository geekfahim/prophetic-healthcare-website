(() => {
    for (const field of document.querySelectorAll('[data-blog-image-field]')) {
        const input = field.querySelector('input[type="file"]');
        const image = field.querySelector('[data-blog-image]');
        const current = image.src;
        let objectUrl;
        input.addEventListener('change', () => {
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = input.files[0] ? URL.createObjectURL(input.files[0]) : undefined;
            image.src = objectUrl || current;
        });
    }

    const editor = document.querySelector('[data-blog-editor]');
    if (!editor) return;
    const slug = editor.querySelector('input[name="slug"]');
    const englishTitle = editor.querySelector('#blog-title-en');
    let customSlug = slug.value !== '';
    slug.addEventListener('input', () => { customSlug = slug.value !== ''; });
    englishTitle.addEventListener('input', () => {
        if (!customSlug && !slug.readOnly) {
            slug.value = englishTitle.value.normalize('NFKD').toLowerCase()
                .replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        }
    });

    for (const toolbar of editor.querySelectorAll('[data-blog-toolbar]')) {
        const textarea = document.getElementById(toolbar.dataset.blogToolbar);
        toolbar.addEventListener('click', event => {
            const button = event.target.closest('[data-format]');
            if (!button) return;

            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selected = textarea.value.slice(start, end);
            const lineStart = textarea.value.lastIndexOf('\n', start - 1) + 1;
            textarea.focus();

            switch (button.dataset.format) {
                case 'heading':
                    textarea.setRangeText('## ', lineStart, lineStart, 'end');
                    break;
                case 'list': {
                    const items = textarea.value.slice(lineStart, end).split('\n').map(line => '- ' + line).join('\n');
                    textarea.setRangeText(items, lineStart, end, 'end');
                    break;
                }
                case 'bold':
                    textarea.setRangeText('**' + selected + '**', start, end, 'end');
                    if (!selected) textarea.setSelectionRange(start + 2, start + 2);
                    break;
                case 'italic':
                    textarea.setRangeText('*' + selected + '*', start, end, 'end');
                    if (!selected) textarea.setSelectionRange(start + 1, start + 1);
                    break;
                case 'link': {
                    const label = selected || '…';
                    const address = 'https://';
                    textarea.setRangeText('[' + label + '](' + address + ')', start, end, 'end');
                    textarea.setSelectionRange(start + label.length + 3, start + label.length + 3 + address.length);
                    break;
                }
            }
        });
    }
})();
