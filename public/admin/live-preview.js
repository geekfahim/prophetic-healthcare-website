const frame = document.querySelector('#cms-preview-frame');
const stage = document.querySelector('#cms-preview-stage');
const language = document.querySelector('#cms-preview-language');
const viewport = document.querySelector('#cms-preview-viewport');
const status = document.querySelector('#cms-preview-status');
let previewTimer;
let previewRequest;
let previewScroll = 0;

function resizePreview() {
    const width = Number(viewport.value);
    const scale = Math.min(1, stage.clientWidth / width);
    if (scale === 0) return;

    frame.style.width = width + 'px';
    frame.style.height = stage.clientHeight / scale + 'px';
    frame.style.marginInline = 'auto';
    frame.style.marginLeft = Math.max(0, (stage.clientWidth - width) / 2) + 'px';
    frame.style.transform = 'scale(' + scale + ')';
}

async function refreshPreview() {
    const request = new AbortController();
    previewRequest = request;
    status.textContent = status.dataset.loading;
    const fields = new FormData(document.getElementById('cms-editor'));
    fields.delete('_method');

    try {
        const response = await fetch(language.value, {
            method: 'POST',
            body: fields,
            headers: { Accept: 'application/json' },
            redirect: 'error',
            signal: request.signal,
        });
        if (!response.ok || !response.headers.get('Content-Type')?.includes('text/html')) {
            throw new Error('Preview request failed');
        }
        const html = await response.text();
        if (request.signal.aborted) return;
        previewScroll = frame.contentDocument?.scrollingElement?.scrollTop ?? 0;
        frame.srcdoc = html;
        status.textContent = status.dataset.ready;
    } catch (error) {
        if (error.name !== 'AbortError') status.textContent = status.dataset.error;
    }
}

function schedulePreview() {
    window.clearTimeout(previewTimer);
    previewRequest?.abort();
    previewTimer = window.setTimeout(refreshPreview, 450);
}

frame.addEventListener('load', () => {
    const document = frame.contentDocument;
    if (!document) return;
    document.addEventListener('click', event => {
        if (event.target.closest?.('a[href]')) event.preventDefault();
    });
    if (document.scrollingElement) document.scrollingElement.scrollTop = previewScroll;
});

document.getElementById('cms-editor').addEventListener('input', schedulePreview);
document.getElementById('cms-editor').addEventListener('change', schedulePreview);
language.addEventListener('change', schedulePreview);
viewport.addEventListener('change', resizePreview);
new ResizeObserver(resizePreview).observe(stage);
schedulePreview();
