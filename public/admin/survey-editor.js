(() => {
    const editor = document.querySelector('#survey-editor');
    const { definition, labels } = JSON.parse(document.querySelector('#survey-editor-data').textContent);
    const categories = editor.querySelector('[data-categories]');
    const shared = editor.querySelector('[data-shared-answers]');
    const status = editor.querySelector('[data-editor-status]');
    const limits = { category: 15, question: 25, answer: 6 };
    const blank = { bn: '', en: '' };
    const rows = list => [...list.children];

    function createRow(type) {
        return document.getElementById('survey-' + type + '-template').content.firstElementChild.cloneNode(true);
    }

    function languageFields(row) {
        return [...row.querySelectorAll('[data-language]')].filter(input => input.closest('[data-category],[data-question],[data-answer]') === row);
    }

    function populate(row, text = blank) {
        languageFields(row).forEach(field => { field.value = text?.[field.dataset.language] ?? ''; });
    }

    function translated(row) {
        return Object.fromEntries(languageFields(row).map(field => [field.dataset.language, field.value.trim()]));
    }

    function answerRow(answer = {}) {
        const row = createRow('answer');
        populate(row, answer.text);
        row.querySelector('[data-kind]').value = answer.kind || 'yes';
        return row;
    }

    function questionRow(question = {}) {
        const row = createRow('question');
        populate(row, question.text);
        row.querySelector('[data-guidance]').value = question.guidance || 'mind';
        const answers = row.querySelector('[data-custom-answers]');
        for (const answer of question.answers ?? []) answers.append(answerRow(answer));
        const hasCustom = answers.childElementCount > 0;
        row.querySelector('[data-custom-toggle]').checked = hasCustom;
        row.querySelector('[data-custom-panel]').hidden = !hasCustom;
        return row;
    }

    function categoryRow(category = {}) {
        const row = createRow('category');
        populate(row, category.title);
        row.querySelector('[data-visible]').checked = category.visible ?? true;
        row.querySelector('[data-guardian]').checked = category.guardian ?? false;
        const questions = category.questions ?? [{}];
        for (const question of questions) row.querySelector('[data-questions]').append(questionRow(question));
        return row;
    }

    function readAnswer(row) {
        return { text: translated(row), kind: row.querySelector('[data-kind]').value };
    }

    function readQuestion(row) {
        return {
            text: translated(row),
            guidance: row.querySelector('[data-guidance]').value,
            answers: row.querySelector('[data-custom-toggle]').checked ? rows(row.querySelector('[data-custom-answers]')).map(readAnswer) : [],
        };
    }

    function readCategory(row) {
        return {
            title: translated(row),
            guardian: row.querySelector('[data-guardian]').checked,
            visible: row.querySelector('[data-visible]').checked,
            questions: rows(row.querySelector('[data-questions]')).map(readQuestion),
        };
    }

    function rowKind(row) {
        return ['category', 'question', 'answer'].find(type => row.hasAttribute('data-' + type));
    }

    function updateList(list, type, minimum) {
        const items = rows(list);
        items.forEach((row, index) => {
            const controls = [...row.querySelectorAll('[data-action]')].filter(button => button.closest('[data-category],[data-question],[data-answer]') === row);
            const disabled = { up: index === 0, down: index === items.length - 1, remove: items.length <= minimum, duplicate: items.length >= limits[type] };
            for (const button of controls) {
                if (button.dataset.action in disabled) button.disabled = disabled[button.dataset.action];
            }
        });
    }

    function refresh() {
        updateList(categories, 'category', 1);
        updateList(shared, 'answer', 2);
        editor.querySelector('[data-action="add-category"]').disabled = categories.childElementCount >= limits.category;
        editor.querySelector('[data-shared-answers]').parentElement.querySelector('[data-action="add-answer"]').disabled = shared.childElementCount >= limits.answer;
        for (const category of rows(categories)) {
            const questions = category.querySelector('[data-questions]');
            const title = translated(category);
            category.querySelector('[data-category-title]').textContent = title.bn || title.en || labels.newCategory;
            category.querySelector('[data-category-count]').textContent = questions.childElementCount;
            category.querySelector('[data-action="add-question"]').disabled = questions.childElementCount >= limits.question;
            updateList(questions, 'question', 1);
            rows(questions).forEach((question, index) => {
                const text = translated(question);
                const options = question.querySelector('[data-custom-answers]');
                question.querySelector('[data-question-title]').textContent = text.bn || text.en || labels.newQuestion;
                question.querySelector('[data-question-number]').textContent = index + 1;
                question.querySelector('[data-action="add-answer"]').disabled = options.childElementCount >= limits.answer;
                updateList(options, 'answer', 2);
            });
        }
    }

    function focusRow(row) {
        if (row.tagName === 'DETAILS') row.open = true;
        languageFields(row)[0]?.focus();
    }

    function change() {
        status.textContent = labels.dirty;
        refresh();
    }

    for (const entry of definition.answers ?? []) shared.append(answerRow(entry));
    for (const entry of definition.categories ?? []) categories.append(categoryRow(entry));
    if (!categories.firstElementChild) categories.append(categoryRow());
    categories.firstElementChild.open = true;
    refresh();

    editor.addEventListener('input', change);
    editor.addEventListener('change', event => {
        if (!event.target.matches('[data-custom-toggle]')) return;
        const question = event.target.closest('[data-question]');
        const options = question.querySelector('[data-custom-answers]');
        question.querySelector('[data-custom-panel]').hidden = !event.target.checked;
        if (event.target.checked && !options.childElementCount) {
            for (const answer of rows(shared).map(readAnswer)) options.append(answerRow(answer));
        }
        change();
    });

    editor.addEventListener('click', event => {
        const button = event.target.closest('[data-action]');
        if (!button || button.disabled) return;
        const action = button.dataset.action;
        const row = button.closest('[data-category],[data-question],[data-answer]');
        if (action === 'add-category') {
            categories.append(categoryRow());
            focusRow(categories.lastElementChild);
        } else if (action === 'add-question') {
            const list = row.querySelector('[data-questions]');
            list.append(questionRow());
            focusRow(list.lastElementChild);
        } else if (action === 'add-answer') {
            const list = row ? row.querySelector('[data-custom-answers]') : shared;
            list.append(answerRow());
            focusRow(list.lastElementChild);
        } else if (action === 'duplicate') {
            const copy = rowKind(row) === 'category' ? categoryRow(readCategory(row)) : questionRow(readQuestion(row));
            row.after(copy);
            focusRow(copy);
        } else if (action === 'remove') {
            if (!window.confirm(labels.remove)) return;
            const next = row.nextElementSibling ?? row.previousElementSibling;
            row.remove();
            if (next) focusRow(next);
        } else if (action === 'up') {
            row.previousElementSibling?.before(row);
        } else if (action === 'down') {
            row.nextElementSibling?.after(row);
        }
        change();
        if ((action === 'up' || action === 'down') && button.disabled) {
            (row.querySelector('summary') ?? languageFields(row)[0])?.focus();
        }
    });

    editor.addEventListener('submit', event => {
        const required = [...editor.querySelectorAll('[data-language="bn"]')]
            .find(field => !field.closest('[data-custom-panel][hidden]') && !field.value.trim());
        if (required) {
            event.preventDefault();
            for (let ancestor = required.parentElement; ancestor; ancestor = ancestor.parentElement) {
                if (ancestor.tagName === 'DETAILS') ancestor.open = true;
            }
            status.textContent = labels.required;
            required.focus();
            return;
        }

        editor.elements.definition.value = JSON.stringify({
            categories: rows(categories).map(readCategory),
            answers: rows(shared).map(readAnswer),
        });
    });
})();
