'use strict';

(() => {
    const root = document.documentElement;
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const form = document.querySelector('.project-tools');
    const query = form.querySelector('#project-query');
    const searchButton = form.querySelector('.search-go');
    const clear = form.querySelector('.clear-query');
    const buttons = [...form.querySelectorAll('.filters button')];
    const results = document.getElementById('results');
    const empty = document.getElementById('empty');
    const count = document.getElementById('count');
    // Index the original markup once, before main.js moves details into dialogs.
    const projects = [...results.querySelectorAll('article')].map(row => {
        const fields = row.querySelectorAll('h2, .year, .description p, .description .stack li, .project-info p, .feature-list li');
        const text = Array.from(fields, field => field.textContent).join(' ').toLowerCase();
        return {row, text, status: row.dataset.status};
    });
    let status = form.querySelector('[aria-pressed="true"]').value;
    // Animate only newly visible rows, in small batches as they enter the viewport.
    // The default state is readable even when animation APIs are unavailable.
    const stagger = () => !reduced.matches && root.classList.contains('staggerProjects');
    const arrivals = new Map();
    function settle(row) {
        const animation = arrivals.get(row);
        if (animation) {
            arrivals.delete(row);
            animation.cancel();
        }
    }
    for (const type of ['pointerdown', 'focusin']) {
        results.addEventListener(type, event => settle(event.target.closest('article')));
    }
    reduced.addEventListener?.('change', () => {
        if (reduced.matches) arrivals.forEach((_, row) => settle(row));
    });
    const observer = stagger() && window.IntersectionObserver && Element.prototype.animate
        ? new IntersectionObserver(entries => {
            let order = 0;
            for (const entry of entries) {
                const row = entry.target;
                if (!entry.isIntersecting || row.hidden) continue;
                observer.unobserve(row);
                if (!stagger()) continue;
                settle(row);
                const animation = row.animate([
                    {opacity: .35, transform: 'translateY(6px)'},
                    {opacity: 1, transform: 'none'}
                ], {
                    duration: 300, delay: Math.min(order++, 5) * 45,
                    easing: 'cubic-bezier(.2,.75,.25,1)', fill: 'backwards'
                });
                arrivals.set(row, animation);
                animation.onfinish = () => {
                    if (arrivals.get(row) === animation) arrivals.delete(row);
                };
            }
        }, {rootMargin: '0px 0px 32px'}) : null;
    projects.forEach(({row}) => { if (!row.hidden) observer?.observe(row); });

    function render() {
        const terms = (query?.value || '').toLowerCase().split(/\s+/).filter(Boolean);
        let matches = 0;
        for (const project of projects) {
            const visible = (status === 'all' || project.status === status)
                && terms.every(term => project.text.includes(term));
            if (visible) matches++;
            if (visible === project.row.hidden) {
                project.row.hidden = !visible;
                if (visible) observer?.observe(project.row);
                else {
                    observer?.unobserve(project.row);
                    settle(project.row);
                }
            }
        }
        for (const button of buttons) {
            button.setAttribute('aria-pressed', String(button.value === status));
        }
        if (searchButton) searchButton.value = status;
        if (clear) clear.hidden = !query.value;
        results.hidden = matches === 0;
        empty.hidden = matches > 0;
        const total = projects.length;
        const summary = (matches === total ? '' : matches + ' of ') +
            (total === 1 ? '1 project' : total + ' projects');
        if (count.textContent !== summary) count.textContent = summary;
    }

    // Keep the URL shareable without creating a history entry per keystroke.
    function update(push = false) {
        render();
        const url = new URL(location.href);
        const value = query?.value.trim() || '';
        if (value) url.searchParams.set('q', value);
        else url.searchParams.delete('q');
        if (status !== 'all') url.searchParams.set('status', status);
        else url.searchParams.delete('status');
        if (url.href === location.href) return;
        try {
            if (push) history.pushState(null, '', url);
            else history.replaceState(null, '', url);
        } catch { /* Filtering still works if the browser limits history updates. */ }
    }

    function clearQuery() {
        query.value = '';
        update();
        query.focus();
    }
    query?.addEventListener('input', () => update());
    query?.addEventListener('keydown', event => {
        // Some browsers handle Escape on search inputs, others leave the filter active.
        if (event.key !== 'Escape' || event.isComposing || !query.value) return;
        event.preventDefault();
        clearQuery();
    });
    clear?.addEventListener('click', clearQuery);
    form.addEventListener('submit', event => {
        event.preventDefault();
        if (buttons.includes(event.submitter)) {
            status = event.submitter.value;
            update(true);
        } else {
            update();
            if (root.classList.contains('touch')) query?.blur();
        }
    });
    buttons.forEach((button, i) => {
        button.addEventListener('keydown', event => {
            const moves = {ArrowLeft: i - 1, ArrowRight: i + 1, Home: 0, End: buttons.length - 1};
            if (!Object.hasOwn(moves, event.key)) return;
            event.preventDefault();
            buttons[(moves[event.key] + buttons.length) % buttons.length].focus();
        });
    });
    empty.querySelector('form')?.addEventListener('submit', event => {
        event.preventDefault();
        status = 'all';
        if (query) query.value = '';
        update(true);
        buttons[0].focus();
    });
    function restore() {
        // History navigation can change the result set underneath an open dialog.
        // Close it before the previous card is hidden or moves to a different row.
        document.querySelector('.project-panel[open]')?.close();
        const params = new URL(location.href).searchParams;
        const value = params.get('status');
        status = buttons.some(button => button.value === value) ? value : 'all';
        const text = params.get('q') || '';
        if (query) query.value = [...text].length <= query.maxLength ? text : '';
        render();
    }
    window.addEventListener('popstate', restore);
    window.addEventListener('pageshow', event => { if (event.persisted) restore(); });
    render();
})();
