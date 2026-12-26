try {
    if (sessionStorage.getItem('pt')) {
        sessionStorage.removeItem('pt');
        document.documentElement.classList.add('pt-in');
    }
} catch {}
const nav = document.getElementById('nav');
const burger = document.getElementById('burger');

const services = nav.querySelector('.services-menu');
const mobile = matchMedia('(max-width: 1340px)');

const summary = services?.querySelector('summary');
let preview = false;
let closeTimer;

function closeServices() {
    clearTimeout(closeTimer);
    preview = false;
    if (services) services.open = false;
}

services?.addEventListener('pointerenter', event => {
    clearTimeout(closeTimer);
    if (mobile.matches || event.pointerType !== 'mouse' || services.open) return;
    preview = true;
    services.open = true;
});
services?.addEventListener('pointerleave', () => {
    if (preview && !services.contains(document.activeElement)) {
        closeTimer = setTimeout(closeServices, 160);
    }
});
summary?.addEventListener('click', event => {
    // A click on a hover preview keeps it open until dismissed.
    if (preview) {
        event.preventDefault();
        clearTimeout(closeTimer);
        preview = false;
    }
});

function toggleMenu(open) {
    if (!open) closeServices();
    nav.classList.toggle('open', open);
    burger.setAttribute('aria-expanded', String(open));
    if (open) nav.querySelector('a, summary')?.focus();
}

burger.addEventListener('click', () => toggleMenu(!nav.classList.contains('open')));
mobile.addEventListener('change', () => toggleMenu(false));
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (services?.open) {
        closeServices();
        services?.querySelector('summary').focus();
    } else if (nav.classList.contains('open')) {
        toggleMenu(false);
        burger.focus();
    }
});
document.addEventListener('click', event => {
    if (burger.contains(event.target)) return;
    if (event.target.closest('a') || !nav.contains(event.target)) toggleMenu(false);
});
document.addEventListener('focusin', event => {
    if (!services?.contains(event.target)) closeServices();
    if (!nav.contains(event.target) && !burger.contains(event.target)) toggleMenu(false);
});
document.querySelectorAll('.lang a').forEach(link => {
    link.addEventListener('click', () => { link.hash = location.hash; });
});

const form = document.getElementById('bookForm');
if (form) {
    form.addEventListener('submit', event => {
        event.preventDefault();
        const lines = [form.querySelector('h3').textContent];
        for (const [name, value] of new FormData(form)) {
            if (value.trim()) lines.push(form.elements.namedItem(name).labels[0].textContent + ': ' + value.trim());
        }
        window.open(form.dataset.waUrl + '?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
    });
    form.querySelector('button[type=submit]').disabled = false;
}

const backTop = document.querySelector('.back-top');
if (backTop) {
    const updateBackTop = () => {
        backTop.hidden = window.scrollY < 350;
    };
    window.addEventListener('scroll', updateBackTop, { passive: true });
    updateBackTop();
}

// Keep the translated label accessible once while the visual copy rolls into view.
document.querySelectorAll('a.btn').forEach(link => {
    const text = Array.from(link.childNodes).find(node => node.nodeType === Node.TEXT_NODE && node.textContent.trim());
    if (!text) return;

    const roll = document.createElement('span');
    roll.className = 'btn-roll';
    const label = document.createElement('span');
    label.textContent = text.textContent.trim();
    const copy = label.cloneNode(true);
    copy.setAttribute('aria-hidden', 'true');
    roll.append(label, copy);
    text.replaceWith(roll);
});
