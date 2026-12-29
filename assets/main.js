'use strict';

(() => {
    const root = document.documentElement;
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');

    const motion = name => !reduced.matches && root.classList.contains(name);

    const main = document.querySelector('main');
    if (main && root.classList.contains('pageTransitions') && main.animate) {
        let leaving;
        // Never hold a link, a form submit or a history navigation open for an effect.
        window.navigation?.addEventListener('navigate', event => {
            const url = new URL(event.destination.url);
            if (!motion('pageTransitions') || event.destination.sameDocument || event.downloadRequest != null ||
                url.origin !== location.origin || url.pathname === location.pathname) return;
            leaving?.cancel();
            leaving = main.animate([{opacity: 1}, {opacity: .88}], {duration: 150, easing: 'ease-out', fill: 'forwards'});
            const outgoing = leaving;
            event.signal.addEventListener('abort', () => outgoing.cancel(), {once: true});
            // Restore the page if a network error or download kept the document open.
            setTimeout(() => outgoing.cancel(), 650);
        });
        window.addEventListener('pageshow', event => {
            leaving?.cancel();
            if (event.persisted && motion('pageTransitions')) {
                main.animate([{opacity: .75}, {opacity: 1}], {duration: 210, easing: 'ease-out'});
            }
        });
    }

    // Escape and outside activation dismiss the compact menu without trapping focus.
    root.classList.add('site-ready');
    const menu = document.querySelector('.menu-toggle');
    if (menu) {
        const links = document.getElementById('page-links');
        const expanded = () => menu.getAttribute('aria-expanded') === 'true';
        function closeMenu() {
            if (expanded()) menu.setAttribute('aria-expanded', 'false');
        }
        menu.addEventListener('click', () => {
            if (expanded()) return closeMenu();
            menu.setAttribute('aria-expanded', 'true');
            links.scrollTop = 0;
        });
        for (const type of ['pointerdown', 'focusin']) {
            document.addEventListener(type, event => {
                if (expanded() && !menu.contains(event.target) && !links.contains(event.target)) closeMenu();
            });
        }
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape' || !expanded()) return;
            closeMenu();
            menu.focus({preventScroll: true});
        });
        links.addEventListener('click', closeMenu);
        // Mobile browser chrome can resize the viewport while scrolling a short menu.
        let menuWidth = innerWidth;
        window.addEventListener('resize', () => {
            if (menuWidth !== innerWidth) closeMenu();
            menuWidth = innerWidth;
        });
        window.addEventListener('pageshow', closeMenu);
        menu.hidden = false;
    }

    // Keep existing bookmarks to the old homepage fragment useful.
    const workLink = document.querySelector('.work-link');
    if (workLink) {
        const followBookmark = () => {
            if (location.hash === '#experience') location.replace(workLink.href);
        };
        followBookmark();
        window.addEventListener('hashchange', followBookmark);
    }
    const header = document.querySelector('.site-header');
    const progress = document.querySelector('.scroll-progress');
    const backTop = document.querySelector('.back-top');
    if (header) {
        let frame;
        function paint() {
            frame = 0;
            const range = root.scrollHeight - innerHeight;
            const y = window.scrollY;
            header.classList.toggle('scrolled', y > 8);
            const atTop = y <= Math.min(240, range / 2);
            if (backTop && backTop.hidden !== atTop) backTop.hidden = atTop;
            if (progress) {
                if (progress.hidden !== (range <= 1)) progress.hidden = range <= 1;
                const fraction = range > 1 ? Math.max(0, Math.min(1, y / range)) : 0;
                progress.style.transform = 'scaleX(' + fraction + ')';
            }
        }
        function schedule() {
            if (!frame) frame = requestAnimationFrame(paint);
        }
        for (const type of ['pageshow', 'resize', 'scroll']) {
            window.addEventListener(type, schedule, {passive: true});
        }
        if ('ResizeObserver' in window) new ResizeObserver(schedule).observe(document.body);
        paint();
    }
    backTop?.addEventListener('click', () => {
        window.scrollTo({top: 0, behavior: reduced.matches || root.classList.contains('motion-off') ? 'auto' : 'smooth'});
        document.querySelector('.back-home, #about-section')?.focus({preventScroll: true});
    });

    // Some touch browsers keep :hover after a tap. Clear feedback on release,
    // cancellation, navigation and when switching between mouse and touch.
    let pressed;
    function release() {
        if (pressed) pressed.classList.remove('pressed');
        pressed = null;
    }
    document.addEventListener('pointerdown', event => {
        release();
        const touch = event.pointerType === 'touch';
        root.classList.toggle('touch', touch);
        if (!touch) return;
        pressed = event.target.closest('a, button');
        if (pressed) pressed.classList.add('pressed');
    }, {passive: true});
    document.addEventListener('pointerover', event => {
        if (event.pointerType === 'mouse') root.classList.remove('touch');
    });
    for (const type of ['pointerup', 'pointercancel', 'pagehide', 'blur']) {
        window.addEventListener(type, release);
    }

    if (root.classList.contains('animate-skills') && window.IntersectionObserver && !reduced.matches) {
        const observer = new IntersectionObserver(entries => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
        document.querySelectorAll('.skill').forEach(card => observer.observe(card));
        reduced.addEventListener?.('change', () => {
            if (!reduced.matches) return;
            observer.disconnect();
            root.classList.remove('animate-skills');
        }, {once: true});
    } else {
        root.classList.remove('animate-skills');
    }

    const copy = document.querySelector('.copy-email');
    if (copy) {
        const message = document.getElementById('copy-status');
        const manual = document.querySelector('.manual-copy');
        const address = manual.querySelector('input');
        const label = copy.querySelector('span');
        let timer;
        copy.hidden = false;

        function resetCopy() {
            copy.classList.remove('copied');
            label.textContent = 'Copy';
            message.textContent = '';
        }
        copy.addEventListener('click', async () => {
            if (copy.hasAttribute('aria-busy')) return;
            copy.setAttribute('aria-busy', 'true');
            clearTimeout(timer);
            try {
                await navigator.clipboard.writeText(address.value);
                manual.hidden = true;
                copy.classList.add('copied');
                label.textContent = 'Copied';
                message.textContent = 'Email address copied to clipboard.';
                timer = setTimeout(resetCopy, 2200);
            } catch {
                resetCopy();
                manual.hidden = false;
                message.textContent = 'Copy manually. The email address is selected.';
                address.focus();
                address.select();
                address.setSelectionRange(0, address.value.length);
            } finally {
                copy.removeAttribute('aria-busy');
            }
        });
        address.addEventListener('click', () => address.select());
        window.addEventListener('pagehide', () => {
            manual.hidden = true;
            clearTimeout(timer);
            resetCopy();
        });
    }

    for (const trigger of document.querySelectorAll('[data-dialog]')) {
        const dialog = document.getElementById(trigger.dataset.dialog);
        if (!dialog || typeof dialog.showModal !== 'function') continue;
        const fallback = trigger.closest('article')?.querySelector('.inline-info');
        if (fallback) {
            dialog.append(fallback.querySelector('.project-info'));
            fallback.remove();
        }
        // A direct Experience link works without JS. When supported, promote it
        // to a native modal so Escape, focus containment and backdrop clicks work.
        let direct = dialog.id === 'experience' && dialog.open;
        if (direct) dialog.removeAttribute('open');
        trigger.hidden = false;
        trigger.setAttribute('aria-controls', dialog.id);
        trigger.setAttribute('aria-haspopup', 'dialog');
        trigger.setAttribute('aria-expanded', 'false');
        function openDialog() {
            if (dialog.open) return;
            dialog.showModal();
            dialog.scrollTop = 0;
            trigger.setAttribute('aria-expanded', 'true');
        }
        trigger.addEventListener('click', event => {
            if (trigger.href && (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey)) return;
            event.preventDefault();
            openDialog();
        });

        let timer;
        function finish() {
            clearTimeout(timer);
            dialog.classList.remove('closing');
            if (dialog.open) dialog.close();
        }
        function dismiss(event) {
            event.preventDefault();
            if (!motion('popupMotion')) return finish();
            if (dialog.classList.contains('closing')) return;
            dialog.classList.add('closing');
            timer = setTimeout(finish, 220);
        }
        dialog.addEventListener('animationend', event => {
            if (event.target === dialog && event.animationName === 'popup-out') finish();
        });
        if (direct) {
            dialog.querySelector('.close-button').addEventListener('click', dismiss);
            openDialog();
        }
        dialog.addEventListener('cancel', dismiss);
        dialog.addEventListener('submit', dismiss);
        dialog.addEventListener('close', () => {
            if (dialog.open) return;
            clearTimeout(timer);
            dialog.classList.remove('closing');
            trigger.setAttribute('aria-expanded', 'false');
            if (direct) {
                direct = false;
                const url = new URL(location.href);
                url.searchParams.delete('experience');
                if (url.hash === '#experience') url.hash = '';
                try { history.replaceState(history.state, '', url); } catch { /* Navigation is still available. */ }
                // A direct URL has no invoking control. The CV button may be below the fold.
                main.focus({preventScroll: true});
                return;
            }
            const target = trigger.getClientRects().length
                ? trigger
                : document.querySelector('.filters [aria-pressed="true"]');
            target?.focus({preventScroll: true});
        });
        dialog.addEventListener('click', event => {
            if (event.target !== dialog) return;
            const rect = dialog.getBoundingClientRect();
            if (event.clientX < rect.left || event.clientX > rect.right ||
                event.clientY < rect.top || event.clientY > rect.bottom) dismiss(event);
        });
    }
})();
