/**
 * ==========================================================================
 * SECTIONS / COMO-FUNCIONA.JS
 * Lógica de pestañas interactivas (corresponde a sections/como-funciona.blade.php)
 * ==========================================================================
 */

function initPasos() {
    const section = document.getElementById('como-funciona');
    if (!section) return;

    const groups = [...section.querySelectorAll('[data-pasos], [data-pasos-m]')];
    if (!groups.length) return;

    const cards = [];
    groups.forEach((group) => {
        const items = [...group.querySelectorAll('.slide-card-left')];
        items.forEach((card, i) => card.style.setProperty('--delay', `${i * 100}ms`));
        cards.push(...items);
    });
    if (!cards.length) return;

    if (!('IntersectionObserver' in window)) {
        cards.forEach((c) => c.classList.add('visible'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        if (!entries.some((e) => e.isIntersecting)) return;
        cards.forEach((c) => c.classList.add('visible'));
        observer.disconnect();
    }, { rootMargin: '0px 0px -15% 0px' });

    groups.forEach((group) => observer.observe(group));
}

/**
 * Móvil / tablet: fila de pasos + panel único con pico y autoavance.
 */
function initPasosMovil() {
    const section = document.getElementById('como-funciona');
    const root = section?.querySelector('[data-pasos-m]');
    if (!root) return;

    const tabs   = [...root.querySelectorAll('[data-paso-tab]')];
    const bodies = [...root.querySelectorAll('[data-paso-body]')];
    const panel  = root.querySelector('[data-paso-panel]');
    const fill   = root.querySelector('.paso-bar > span');
    if (!tabs.length || tabs.length !== bodies.length || !panel || !fill) return;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let current = -1;
    const userPaused = reduceMotion;
    let inView = false;
    let pressing = false;
    let hovering = false;

    const syncPlayState = () => {
        root.classList.toggle(
            'is-paused',
            userPaused || !inView || document.hidden || pressing || hovering
        );
    };

    const restartBar = () => {
        fill.classList.remove('is-run');
        void fill.offsetWidth;
        fill.classList.add('is-run');
    };

    const placeBeak = () => {
        const tab = tabs[current];
        if (!tab) return;
        const x = tab.offsetLeft + tab.offsetWidth / 2 - panel.offsetLeft;
        root.style.setProperty('--beak-x', `${x}px`);
    };

    const go = (index, dir) => {
        const total = tabs.length;
        const next = (index + total) % total;

        if (next === current) {
            restartBar();
            return;
        }

        root.dataset.dir = dir ?? (next > current ? 'next' : 'prev');

        tabs.forEach((tab, i) => {
            const on = i === next;
            tab.classList.toggle('is-active', on);
            tab.setAttribute('aria-selected', String(on));
            tab.tabIndex = on ? 0 : -1;
        });
        bodies.forEach((body, i) => body.classList.toggle('is-active', i === next));

        current = next;
        placeBeak();
        restartBar();
    };

    tabs.forEach((tab, i) => tab.addEventListener('click', () => go(i)));

    // Botones Anterior / Siguiente
    root.querySelectorAll('[data-paso-nav]').forEach((btn) => {
        const dir = btn.dataset.pasoNav;
        btn.addEventListener('click', () => go(current + (dir === 'next' ? 1 : -1), dir));
    });

    tabs.forEach((tab, i) => {
        tab.addEventListener('keydown', (e) => {
            const keys = {
                ArrowRight: i + 1,
                ArrowLeft: i - 1,
                Home: 0,
                End: tabs.length - 1,
            };

            if (e.key in keys) {
                e.preventDefault();
                const target = (keys[e.key] + tabs.length) % tabs.length;
                go(target);
                tabs[target].focus();
            } else if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                go(i);
            }
        });
    });

    // Autoavance: al terminar la barra, siguiente paso (en bucle)
    fill.addEventListener('animationend', (e) => {
        if (e.target === fill) go(current + 1, 'next');
    });

    panel.addEventListener('pointerdown', () => { pressing = true; syncPlayState(); });
    ['pointerup', 'pointercancel'].forEach((type) =>
        document.addEventListener(type, () => {
            if (!pressing) return;
            pressing = false;
            syncPlayState();
        })
    );
    panel.addEventListener('pointerenter', (e) => {
        if (e.pointerType === 'mouse') { hovering = true; syncPlayState(); }
    });
    panel.addEventListener('pointerleave', () => { hovering = false; syncPlayState(); });

    document.addEventListener('visibilitychange', syncPlayState);

    if ('IntersectionObserver' in window) {
        new IntersectionObserver((entries) => {
            inView = entries.some((e) => e.isIntersecting);
            syncPlayState();
        }, { threshold: 0.4 }).observe(root);
    } else {
        inView = true;
    }

    if ('ResizeObserver' in window) {
        new ResizeObserver(placeBeak).observe(root);
    } else {
        window.addEventListener('resize', placeBeak);
    }

    go(0, 'next');
    syncPlayState();
    requestAnimationFrame(() => requestAnimationFrame(() => root.classList.add('is-ready')));
}

/**
 * El :hover de las fichas (resultados.css)
 */
function disableStickyHover() {
    const guard = ':hover:where(:not(#como-funciona [data-pasos-m] *))';

    const walk = (rules) => {
        for (const rule of rules) {
            const selector = rule.selectorText;
            if (selector?.includes('.metric-card-interactive') && selector.includes(':hover')) {
                rule.selectorText = selector.replaceAll(':hover', guard);
            }
            if (rule.cssRules?.length) walk(rule.cssRules);
        }
    };

    for (const sheet of document.styleSheets) {
        try {
            walk(sheet.cssRules);
        } catch (error) {
            console.warn('Cómo funciona: no se pudo leer una hoja de estilos', sheet.href, error);
        }
    }
}

export function initComoFunciona() {
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const tabGroup = btn.closest('.tabs-container') || btn.parentElement.parentElement;
            const targetTab = btn.getAttribute('data-tab');

            tabGroup.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('border-construction', 'text-construction', 'font-semibold', 'active');
                b.classList.add('border-transparent', 'text-steel');
            });

            btn.classList.add('border-construction', 'text-construction', 'font-semibold', 'active');
            btn.classList.remove('border-transparent', 'text-steel');

            tabGroup.querySelectorAll('.tab-panel').forEach(panel => {
                if (panel.getAttribute('data-panel') === targetTab) {
                    panel.classList.remove('hidden');
                } else {
                    panel.classList.add('hidden');
                }
            });
        });
    });

    disableStickyHover();
    initPasos();
    initPasosMovil();
}