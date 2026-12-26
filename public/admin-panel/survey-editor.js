(() => {
    const editor = document.querySelector('#survey-editor');
    if (!editor) return;

    const { definition, labels } = JSON.parse(document.querySelector('#survey-editor-data').textContent);
    const surveyTitle = editor.querySelector('[data-survey-title]');
    const questions = editor.querySelector('[data-questions]');
    const ranges = editor.querySelector('[data-ranges]');
    const status = editor.querySelector('[data-editor-status]');
    const addQuestion = editor.querySelector('[data-action="add-question"]');
    const rows = list => [...list.children];
    const fields = node => [...node.querySelectorAll('[data-language]')];
    const writeText = (node, text) => fields(node).forEach(field => {
        field.value = text?.[field.dataset.language] ?? '';
    });
    const readText = node => Object.fromEntries(fields(node).map(field => [field.dataset.language, field.value.trim()]));

    function rowTemplate(type) {
        return document.getElementById('survey-' + type + '-template').content.firstElementChild.cloneNode(true);
    }

    function questionRow(question = {}) {
        const row = rowTemplate('question');
        if (question.id) row.dataset.id = question.id;
        writeText(row.querySelector('[data-question-text]'), question.text);
        row.querySelector('[data-weight]').value = question.weight ?? 1;
        row.querySelector('[data-guidance]').value = question.guidance ?? '';
        return row;
    }

    function rangeRow(range = {}) {
        const row = rowTemplate('range');
        if (range.id) row.dataset.id = range.id;
        for (const node of row.querySelectorAll('[data-range-text]')) {
            writeText(node, range[node.dataset.rangeText]);
        }
        for (const node of row.querySelectorAll('[data-range-value]')) {
            node.value = range[node.dataset.rangeValue] ?? (node.type === 'color' ? '#225bb4' : '');
        }
        return row;
    }

    function readQuestion(row) {
        return {
            id: row.dataset.id ?? null,
            text: readText(row.querySelector('[data-question-text]')),
            weight: row.querySelector('[data-weight]').value,
            guidance: row.querySelector('[data-guidance]').value || null,
        };
    }

    function readRange(row) {
        const range = { id: row.dataset.id ?? null };
        for (const node of row.querySelectorAll('[data-range-text]')) {
            range[node.dataset.rangeText] = readText(node);
        }
        for (const node of row.querySelectorAll('[data-range-value]')) {
            range[node.dataset.rangeValue] = node.value;
        }
        return range;
    }

    function refresh() {
        const questionRows = rows(questions);
        const rangeRows = rows(ranges);
        addQuestion.disabled = questionRows.length >= 25;
        questionRows.forEach((row, index) => {
            const { text } = readQuestion(row);
            row.querySelector('[data-row-title]').textContent = text.bn || text.en || labels.question;
            row.querySelector('[data-question-number]').textContent = index + 1;
            const disabled = { up: index === 0, down: index === questionRows.length - 1, remove: questionRows.length === 1, duplicate: addQuestion.disabled };
            for (const button of row.querySelectorAll('[data-action]')) button.disabled = disabled[button.dataset.action];
        });
        rangeRows.forEach(row => {
            const { title, min, max } = readRange(row);
            const label = title.bn || title.en || labels.range;
            row.querySelector('[data-row-title]').textContent = min !== '' && max !== '' ? label + ' · ' + min + '–' + max + '%' : label;
            row.querySelector('[data-action="remove"]').disabled = rangeRows.length === 1;
        });
    }

    function focusRow(row) {
        row.open = true;
        row.querySelector('input, textarea')?.focus();
    }

    writeText(surveyTitle, definition.title);
    editor.querySelector('[data-guardian]').checked = Boolean(definition.guardian);
    for (const question of definition.questions ?? []) questions.append(questionRow(question));
    if (!questions.firstElementChild) questions.append(questionRow());
    for (const range of definition.ranges ?? []) ranges.append(rangeRow(range));
    if (!ranges.firstElementChild) ranges.append(rangeRow({ min: 0, max: 100 }));
    questions.firstElementChild.open = true;
    refresh();

    function changed() {
        status.textContent = labels.dirty;
        refresh();
    }
    editor.addEventListener('input', changed);

    editor.addEventListener('click', event => {
        const button = event.target.closest('[data-action]');
        if (!button || button.disabled) return;
        const row = button.closest('[data-question],[data-range]');

        switch (button.dataset.action) {
            case 'add-question':
                questions.append(questionRow());
                focusRow(questions.lastElementChild);
                break;
            case 'add-range':
                ranges.append(rangeRow());
                focusRow(ranges.lastElementChild);
                break;
            case 'duplicate': {
                const duplicate = questionRow({ ...readQuestion(row), id: null });
                row.after(duplicate);
                focusRow(duplicate);
                break;
            }
            case 'remove': {
                if (!window.confirm(labels.remove)) return;
                const next = row.nextElementSibling ?? row.previousElementSibling;
                row.remove();
                next?.querySelector('summary')?.focus();
                break;
            }
            case 'up':
                row.previousElementSibling?.before(row);
                row.querySelector('summary').focus();
                break;
            case 'down':
                row.nextElementSibling?.after(row);
                row.querySelector('summary').focus();
                break;
        }
        changed();
    });

    editor.addEventListener('submit', event => {
        const required = [...editor.querySelectorAll('[data-language="bn"]')].find(field =>
            !field.closest('[data-range-text="cta_text"]') && !field.value.trim());
        const invalid = required ?? [...editor.querySelectorAll('input')].find(field => !field.validity.valid);
        if (invalid) {
            event.preventDefault();
            for (let node = invalid.parentElement; node && node !== editor; node = node.parentElement) {
                if (node.tagName === 'DETAILS') node.open = true;
            }
            if (required) status.textContent = labels.required;
            else invalid.reportValidity();
            invalid.focus();
            return;
        }
        editor.elements.definition.value = JSON.stringify({
            title: readText(surveyTitle),
            guardian: editor.querySelector('[data-guardian]').checked,
            questions: rows(questions).map(readQuestion),
            ranges: rows(ranges).map(readRange),
        });
    });
})();
