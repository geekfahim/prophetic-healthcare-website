const sections = document.querySelector('#cms-sections');
const template = document.querySelector('#cms-section-template');
const addSection = document.querySelector('#cms-section-add');
const editor = document.querySelector('#cms-editor');

function updateSections() {
    const fields = [...sections.children];
    fields.forEach((section, index) => {
        for (const field of section.querySelectorAll('[name]')) {
            field.name = field.name.replace(/^sections\[[^\]]+\]/, 'sections[' + index + ']');
        }
        section.querySelector('[data-section-action="up"]').disabled = index === 0;
        section.querySelector('[data-section-action="down"]').disabled = index === fields.length - 1;
        section.querySelector('[data-section-action="duplicate"]').disabled = fields.length >= 30;
    });
    addSection.disabled = fields.length >= 30;
}

addSection.addEventListener('click', () => {
    if (sections.children.length >= 30) return;
    sections.append(template.content.cloneNode(true));
    updateSections();
    sections.lastElementChild.querySelector('select').focus();
    editor.dispatchEvent(new Event('change', { bubbles: true }));
});

sections.addEventListener('click', event => {
    const button = event.target.closest('[data-section-action]');
    if (!button) return;
    const section = button.closest('[data-section]');
    const next = section.nextElementSibling;
    const previous = section.previousElementSibling;
    switch (button.dataset.sectionAction) {
        case 'up':
            if (previous) previous.before(section);
            break;
        case 'down':
            if (next) next.after(section);
            break;
        case 'duplicate': {
            if (sections.children.length >= 30) return;
            const duplicate = template.content.cloneNode(true).firstElementChild;
            const source = [...section.querySelectorAll('[name]')];
            duplicate.querySelectorAll('[name]').forEach((field, index) => { field.value = source[index].value; });
            renderVisibility(duplicate.querySelector('[data-visibility-toggle]'));
            section.after(duplicate);
            duplicate.querySelector('select').focus();
            break;
        }
        case 'remove':
            section.remove();
            (next?.querySelector('select') ?? previous?.querySelector('select') ?? addSection).focus();
            break;
    }
    updateSections();
    editor.dispatchEvent(new Event('change', { bubbles: true }));
});

updateSections();

const homeSections = document.querySelector('#cms-home-sections');

if (homeSections) {
    function updateHomeOrder() {
        const rows = [...homeSections.children];
        rows.forEach((row, index) => {
            row.querySelectorAll('[name]').forEach(field => {
                field.name = field.name.replace(/^home_sections\[\d+\]/, 'home_sections[' + index + ']');
            });
            row.querySelector('[data-home-move="up"]').disabled = index === 0;
            row.querySelector('[data-home-move="down"]').disabled = index === rows.length - 1;
        });
    }

    homeSections.addEventListener('click', event => {
        const button = event.target.closest('[data-home-move]');
        if (!button) return;
        const row = button.closest('[data-home-section]');
        if (button.dataset.homeMove === 'up') {
            row.previousElementSibling?.before(row);
        } else {
            row.nextElementSibling?.after(row);
        }
        updateHomeOrder();
        if (button.disabled) row.querySelector('[data-visibility-toggle]').focus();
        editor.dispatchEvent(new Event('change', { bubbles: true }));
    });

    updateHomeOrder();
}

