(() => {
    const panel = document.querySelector('#survey-panel');
    const profile = panel.querySelector('[data-step="profile"]');
    const form = panel.querySelector('[data-step="questions"]');
    const results = panel.querySelector('[data-step="results"]');
    const topicLabel = panel.querySelector('#survey-topic');
    const categories = JSON.parse(document.querySelector('#survey-data').textContent);
    const choices = form.querySelector('[data-survey-choices]');
    const phone = profile.querySelector('input[type=tel]');
    const error = profile.querySelector('[role=alert]');
    const next = form.querySelector('button[type="submit"]');
    const numbers = new Intl.NumberFormat(document.documentElement.lang);
    let questions = [], answers = [], index = 0;

    function show(step) {
        panel.querySelectorAll('[data-step]').forEach(el => el.hidden = el.dataset.step !== step);
        topicLabel.hidden = step === 'topics';
        panel.focus({preventScroll:true});
        if (panel.getBoundingClientRect().top < 85 || panel.getBoundingClientRect().bottom > innerHeight - 72) {
            panel.scrollIntoView({block:'start', behavior:'instant'});
        }
    }

    panel.querySelectorAll('[data-topic]').forEach(button => {
        button.addEventListener('click', () => {
            const topic = categories[Number(button.dataset.topic)];
            questions = topic.questions;
            answers = [];
            topicLabel.textContent = topic.title;
            profile.querySelector('[data-adult]').hidden = topic.guardian;
            profile.querySelector('[data-child]').hidden = !topic.guardian;
            show('profile');
        });
    });

    function question(position) {
        index = position;
        const current = questions[index];
        form.querySelector('legend').textContent = current.text;
        form.querySelector('progress').max = questions.length;
        form.querySelector('progress').value = index + 1;
        form.querySelector('#question-count').textContent = [index + 1, questions.length].map(numbers.format).join(' / ');
        choices.replaceChildren(...current.answers.map((answer, choiceIndex) => {
            const label = document.createElement('label');
            const input = document.createElement('input');
            input.type = 'radio';
            input.name = 'response';
            input.required = true;
            input.value = String(choiceIndex);
            input.checked = answers[index] === choiceIndex;
            label.append(input, document.createTextNode(answer.label));
            return label;
        }));
        const last = index === questions.length - 1;
        form.querySelector('[data-next]').hidden = last;
        form.querySelector('[data-finish]').hidden = !last;
        next.disabled = answers[index] === undefined;
        show('questions');
    }

    phone.addEventListener('input', () => {
        error.hidden = true;
        phone.removeAttribute('aria-invalid');
    });
    profile.addEventListener('submit', event => {
        event.preventDefault();
        const value = phone.value.trim().replace(/[০-৯]/g, digit => digit.charCodeAt(0) - 2534).replace(/[\s-]/g, '');
        if (phone.value.trim() && !/^(?:\+?88)?01[3-9]\d{8}$/.test(value)) {
            error.hidden = false;
            phone.setAttribute('aria-invalid','true');
            phone.focus();
            return;
        }
        question(0);
    });
    form.addEventListener('change', () => {
        answers[index] = Number(form.elements.response.value);
        next.disabled = false;
    });

    function summarize() {
        const tips = new Set();
        const list = results.querySelector('ol');
        list.replaceChildren();
        results.querySelector('details').open = false;
        const counts = { yes: 0, no: 0, unsure: 0 };
        questions.forEach((question, i) => {
            const answer = question.answers[answers[i]];
            counts[answer.kind] += 1;
            if (answer.kind === 'yes') tips.add(question.guidance + '_tip');
            const item = document.createElement('li');
            item.textContent = question.text + ' — ' + answer.label;
            list.append(item);
        });
        results.querySelectorAll('[data-count]').forEach(el => {
            el.textContent = numbers.format(counts[el.dataset.count]);
        });
        if (!tips.size) tips.add('none');
        if (counts.unsure) tips.add('uncertain');
        results.querySelectorAll('[data-tip]').forEach(el => el.hidden = !tips.has(el.dataset.tip));
        show('results');
    }

    form.addEventListener('submit', event => {
        event.preventDefault();
        if (answers[index] === undefined) return;
        if (index === questions.length - 1) summarize();
        else question(index + 1);
    });
    function reset() {
        profile.reset();
        form.reset();
        choices.replaceChildren();
        error.hidden = true;
        phone.removeAttribute('aria-invalid');
        results.querySelector('ol').replaceChildren();
        results.querySelectorAll('[data-count]').forEach(el => el.textContent = '');
        results.querySelectorAll('[data-tip]').forEach(el => el.hidden = true);
        form.querySelector('legend').textContent = '';
        topicLabel.textContent = '';
        questions = [];
        answers = [];
        show('topics');
    }
    profile.querySelector('[data-back]').onclick = reset;
    form.querySelector('[data-back]').onclick = () => index ? question(index - 1) : show('profile');
    results.querySelector('[data-back]').onclick = () => question(index);
    results.querySelector('#survey-reset').onclick = reset;
    window.addEventListener('pagehide', reset);
})();
