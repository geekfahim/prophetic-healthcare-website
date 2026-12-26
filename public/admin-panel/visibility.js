function renderVisibility(button) {
    const hidden = button.previousElementSibling.value === '1';
    button.setAttribute('aria-pressed', String(!hidden));
    button.classList.toggle('btn-outline-secondary', hidden);
    button.classList.toggle('btn-outline-primary', !hidden);
    button.querySelector('i').classList.toggle('bi-eye', !hidden);
    button.querySelector('i').classList.toggle('bi-eye-slash', hidden);
    button.querySelector('[data-visible-label]').hidden = hidden;
    button.querySelector('[data-hidden-label]').hidden = !hidden;
}

document.getElementById('cms-editor').addEventListener('click', event => {
    const button = event.target.closest('[data-visibility-toggle]');
    if (!button) return;
    const input = button.previousElementSibling;
    input.value = input.value === '1' ? '0' : '1';
    renderVisibility(button);
    input.dispatchEvent(new Event('change', { bubbles: true }));
});

