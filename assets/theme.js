// Inlined in the head so the correct theme is used on the first paint.
(() => {
    const root = document.documentElement;
    const key = 'portfolio-theme';
    const system = matchMedia('(prefers-color-scheme: dark)');
    const color = document.querySelector('meta[name="theme-color"]');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    let preference;
    let activeTransition;

    let fadeTimer;
    function reveal(toggle) {
        // Keep repeated taps responsive even during the snapshot phase.
        if (activeTransition) {
            activeTransition.skipTransition();
            activeTransition = null;
            root.classList.remove('theme-reveal');
            sync();
            return;
        }
        if (reduced.matches || !root.classList.contains('circularTheme')) {
            sync();
            return;
        }
        if (!document.startViewTransition) {
            clearTimeout(fadeTimer);
            root.classList.add('theme-fade');
            sync();
            fadeTimer = setTimeout(() => root.classList.remove('theme-fade'), 260);
            return;
        }
        const box = toggle.getBoundingClientRect();
        const x = box.left + box.width / 2;
        const y = box.top + box.height / 2;
        const radius = Math.ceil(Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y))) + 2;
        root.style.setProperty('--origin-x', x + 'px');
        root.style.setProperty('--origin-y', y + 'px');
        root.style.setProperty('--radius', radius + 'px');
        root.classList.add('theme-reveal');
        try {
            const transition = document.startViewTransition(sync);
            activeTransition = transition;
            // A hidden tab, resize or interruption can cancel the browser's snapshots.
            transition.ready.catch(() => {});
            const clear = () => {
                if (transition !== activeTransition) return;
                root.classList.remove('theme-reveal');
                activeTransition = null;
                sync();
            };
            transition.finished.then(clear, clear);
        } catch {
            root.classList.remove('theme-reveal');
            sync();
        }
    }

    reduced.addEventListener?.('change', () => {
        if (reduced.matches) activeTransition?.skipTransition();
    });

    function sync() {
        const dark = preference === 'dark' || (preference !== 'light' && system.matches);
        root.classList.toggle('dark', dark);
        color.content = dark ? '#0a0a0a' : '#ffffff';
        const input = document.getElementById('themeToggle');
        if (input) input.checked = dark;
    }

    function restore() {
        try { preference = localStorage.getItem(key); } catch { /* In-memory preference only. */ }
        sync();
    }

    restore();
    root.classList.add('js', 'theme-ready');
    if (window.HTMLDialogElement?.prototype.showModal) root.classList.add('dialogs');
    if (matchMedia('(hover: none)').matches) root.classList.add('touch');
    document.addEventListener('change', event => {
        if (event.target.id !== 'themeToggle') return;
        preference = event.target.checked ? 'dark' : 'light';
        reveal(event.target);
        try { localStorage.setItem(key, preference); } catch {}
    });
    document.addEventListener('DOMContentLoaded', () => {
        sync();
        // Keep navigation, project details and skill levels usable if main.js did not load.
        if (document.querySelector('.site-nav') && !root.classList.contains('site-ready')) root.classList.remove('js');
    });
    if (system.addEventListener) system.addEventListener('change', sync);
    else system.addListener(sync);
    window.addEventListener('storage', event => {
        if (event.key === key || event.key === null) restore();
    });
    window.addEventListener('pageshow', restore);
})();
