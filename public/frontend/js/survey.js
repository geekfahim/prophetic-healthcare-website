(() => {
    const panel = document.querySelector('#survey-panel');
    if (!panel) return;

    const intro = panel.querySelector('[data-step="profile"]');
    const form = panel.querySelector('[data-step="questions"]');
    const results = panel.querySelector('[data-step="results"]');
    const topicLabel = panel.querySelector('#survey-topic');
    const topics = JSON.parse(document.querySelector('#survey-data').textContent);
    const choices = form.querySelector('[data-survey-choices]');
    const contact = intro.querySelector('[data-contact-fields]');
    const error = panel.querySelector('#survey-error');
    const next = form.querySelector('button[type="submit"]');
    const numbers = new Intl.NumberFormat(document.documentElement.lang);
    const percentages = new Intl.NumberFormat(document.documentElement.lang, { style: 'percent', maximumFractionDigits: 2 });
    let topic, token, answers = [], index = 0;

    function show(step) {
        panel.querySelectorAll('[data-step]').forEach(el => { el.hidden = el.dataset.step !== step; });
        topicLabel.hidden = step === 'topics';
        error.hidden = true;
        panel.focus({ preventScroll: true });
        if (panel.getBoundingClientRect().top < 85 || panel.getBoundingClientRect().bottom > innerHeight - 72) {
            panel.scrollIntoView({ block: 'start', behavior: 'instant' });
        }
    }

    function question(position) {
        index = position;
        const current = topic.questions[index];
        form.querySelector('legend').textContent = current.text;
        form.querySelector('progress').max = topic.questions.length;
        form.querySelector('progress').value = index + 1;
        form.querySelector('#question-count').textContent = [index + 1, topic.questions.length].map(numbers.format).join(' / ');
        choices.replaceChildren(...current.answers.map(answer => {
            const label = document.createElement('label');
            const input = document.createElement('input');
            input.type = 'radio';
            input.name = 'response';
            input.required = true;
            input.value = answer.kind;
            input.checked = answers[index] === answer.kind;
            label.append(input, document.createTextNode(answer.label));
            return label;
        }));
        const last = index === topic.questions.length - 1;
        form.querySelector('[data-next]').hidden = last;
        form.querySelector('[data-finish]').hidden = !last;
        next.disabled = answers[index] === undefined;
        show('questions');
    }

    async function post(url, data) {
        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': panel.dataset.csrf },
            body: JSON.stringify(data),
        });

        if (!response.ok) {
            if (response.status === 422) {
                const failure = await response.json();
                const message = Object.values(failure.errors ?? {}).flat()[0];
                if (message) throw Object.assign(new Error(message), { validation: true });
            }
            const stale = [404, 409, 419].includes(response.status);
            throw new Error(stale ? panel.dataset.staleText : panel.dataset.errorText);
        }
        return response.json();
    }

    function busy(container, pending) {
        container.setAttribute('aria-busy', String(pending));
        for (const input of container.querySelectorAll('button, input')) input.disabled = pending;
    }

    function showError(exception) {
        error.textContent = exception.validation || exception.message === panel.dataset.staleText ? exception.message : panel.dataset.errorText;
        error.hidden = false;
    }

    panel.querySelectorAll('[data-topic]').forEach(button => {
        button.addEventListener('click', () => {
            topic = topics[Number(button.dataset.topic)];
            answers = [];
            token = null;
            topicLabel.textContent = topic.title;
            intro.querySelector('[data-adult]').hidden = topic.guardian;
            intro.querySelector('[data-child]').hidden = !topic.guardian;
            show('profile');
        });
    });

    intro.addEventListener('submit', async event => {
        event.preventDefault();
        if (intro.getAttribute('aria-busy') === 'true') return;
        if (!topic.submit) return;
        const fields = new FormData(intro);
        busy(intro, true);
        error.hidden = true;
        try {
            if (topic.start && !token) {
                const attempt = await post(topic.start, {
                    publication: topic.publication,
                    name: fields.get('name'), phone: fields.get('phone'), consent: fields.get('consent'),
                });
                token = attempt.token;
                if (contact) contact.disabled = true;
            }
            question(0);
        } catch (exception) {
            showError(exception);
        } finally {
            busy(intro, false);
        }
    });

    form.addEventListener('change', () => {
        answers[index] = form.elements.response.value;
        next.disabled = false;
    });

    function renderResult(result) {
        results.querySelector('[data-percentage]').textContent = percentages.format(result.percentage / 100);
        results.querySelector('[data-points]').textContent = [result.obtained, result.total].map(numbers.format).join(' / ');
        results.querySelector('[data-result-range]').style.setProperty('--result-accent', result.color);
        results.querySelector('[data-result-title]').textContent = result.title;
        results.querySelector('[data-result-description]').textContent = result.description;
        results.querySelector('[data-result-recommendation]').textContent = result.recommendation;
        const cta = results.querySelector('[data-result-cta]');
        cta.hidden = !(result.cta_text && result.cta_url);
        cta.querySelector('span').textContent = result.cta_text;
        if (cta.hidden) cta.removeAttribute('href');
        else cta.href = result.cta_url;

        const review = results.querySelector('ol');
        const tips = results.querySelector('[data-result-tips]');
        results.querySelector('details').open = false;
        const listItem = text => {
            const item = document.createElement('li');
            item.textContent = text;
            return item;
        };
        review.replaceChildren(...topic.questions.map((entry, i) => {
            const answer = entry.answers.find(choice => choice.kind === answers[i]);
            return listItem(entry.text + ' — ' + answer.label);
        }));
        tips.replaceChildren(...result.tips.map(listItem));
        tips.hidden = !result.tips.length;
        results.querySelector('[data-count="yes"]').textContent = numbers.format(answers.filter(answer => answer === 'yes').length);
        results.querySelector('[data-count="no"]').textContent = numbers.format(answers.filter(answer => answer === 'no').length);
        results.querySelector('[data-back]').hidden = Boolean(topic.start);
        show('results');
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (form.getAttribute('aria-busy') === 'true' || answers[index] === undefined) return;

        if (index < topic.questions.length - 1) {
            question(index + 1);
            return;
        }
        const missing = topic.questions.findIndex((_, position) => answers[position] === undefined);
        if (missing !== -1) {
            question(missing);
            return;
        }

        busy(form, true);
        error.hidden = true;
        try {
            renderResult(await post(topic.submit, topic.start ? { answers, token } : { answers, revision: topic.revision }));
        } catch (exception) {
            showError(exception);
        } finally {
            busy(form, false);
        }
    });

    function reset() {
        intro.reset();
        if (contact) contact.disabled = false;
        choices.replaceChildren();
        results.querySelector('ol').replaceChildren();
        answers = [];
        token = null;
        topic = null;
        show('topics');
    }
    intro.querySelector('[data-back]').onclick = reset;
    form.querySelector('[data-back]').onclick = () => index ? question(index - 1) : show('profile');
    results.querySelector('[data-back]').onclick = () => question(index);
    results.querySelector('#survey-reset').onclick = reset;
    window.addEventListener('pageshow', event => { if (event.persisted) reset(); });
})();
