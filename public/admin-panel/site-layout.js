for (const menu of document.querySelectorAll('[data-layout-menu]')) {
    const updateRows = () => {
        const rows = [...menu.children];
        rows.forEach((row, index) => {
            for (const field of row.querySelectorAll('[name]')) {
                field.name = field.name.replace(/^(menus\[[^\]]+\])\[\d+\]/, '$1[' + index + ']');
            }
            row.querySelector('[data-layout-move="up"]').disabled = index === 0;
            row.querySelector('[data-layout-move="down"]').disabled = index === rows.length - 1;
        });
    };

    menu.addEventListener('click', event => {
        const button = event.target.closest('[data-layout-move]');
        if (!button) return;

        const row = button.closest('[data-layout-row]');
        if (button.dataset.layoutMove === 'up') {
            row.previousElementSibling?.before(row);
        } else {
            row.nextElementSibling?.after(row);
        }

        updateRows();
        if (button.disabled) row.querySelector('[data-visibility-toggle]').focus();
        menu.dispatchEvent(new Event('change', { bubbles: true }));
    });

    updateRows();
}
