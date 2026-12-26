/**
 * ==========================================================================
 * PAGES / COMUNIDADES / PLANTEL / PLANTEL.JS
 * Lógica interactiva, contadores, pestañas y carruseles para Plantel Técnico
 * ==========================================================================
 */

export function initPlantel() {
    const root = document.querySelector('.plantel-page');
    if (!root) return;

    // 1. Selección de ruta e indicador en #solicitar-acceso
    const intentCards = root.querySelectorAll('#rutas .intent-card');
    const display = root.querySelector('#intent-selected-display');
    if (intentCards.length && display) {
        intentCards.forEach((card) => {
            card.addEventListener('click', () => {
                const title = card.querySelector('h3')?.textContent?.trim();
                if (title) {
                    display.textContent = `Perfil seleccionado: "${title}"`;
                    display.classList.remove('hidden');
                }
            });
        });
    }

    // 2. Contadores animados en #metricas
    const metricSection = root.querySelector('#metricas');
    if (metricSection) {
        const counters = [...metricSection.querySelectorAll('[data-count]')];
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const fmt = new Intl.NumberFormat('en-US');

        const renderVal = (el, val) => {
            el.textContent = `${el.dataset.prefix ?? ''}${fmt.format(val)}${el.dataset.suffix ?? ''}`;
        };

        const animateVal = (el) => {
            const target = parseFloat(el.dataset.count);
            const start = performance.now();
            const duration = 1400;

            const tick = (now) => {
                const p = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                renderVal(el, Math.round(target * eased));
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        };

        if (counters.length && 'IntersectionObserver' in window && !reduceMotion) {
            counters.forEach((el) => renderVal(el, 0));
            const obs = new IntersectionObserver((entries) => {
                if (!entries.some((e) => e.isIntersecting)) return;
                counters.forEach((el, i) => setTimeout(() => animateVal(el), i * 100));
                obs.disconnect();
            }, { rootMargin: '0px 0px -15% 0px' });
            obs.observe(metricSection.querySelector('[data-resultados-grid]') ?? metricSection);
        }
    }

    // 3. Pestañas Empresas / Profesionales + pasos móviles en #como-funciona
    const comoSection = root.querySelector('#como-funciona');
    if (comoSection) {
        const tabBtns = [...comoSection.querySelectorAll('[data-tab]')];
        const panels = [...comoSection.querySelectorAll('[data-panel]')];
        const mobileControllers = [...comoSection.querySelectorAll('[data-plantel-pasos-m]')]
            .map((mRoot) => initPlantelPasosMovil(mRoot))
            .filter(Boolean);

        tabBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.tab;
                tabBtns.forEach((b) => b.classList.toggle('active', b === btn));
                panels.forEach((panel) => {
                    const show = panel.dataset.panel === target;
                    panel.classList.toggle('hidden', !show);
                    if (show) {
                        panel.querySelectorAll('.slide-card-left').forEach((el) => el.classList.add('visible'));
                    }
                });
                requestAnimationFrame(() => mobileControllers.forEach((ctrl) => ctrl.refresh()));
            });
        });
    }

    // 4. Carrusel automático móvil (< 1024px) para #rutas y #ecosistema
    ['#rutas', '#ecosistema'].forEach((selector) => {
        const section = root.querySelector(selector);
        if (section) initPlantelCarousel(section);
    });
}

function initPlantelPasosMovil(root) {
    const tabs = [...root.querySelectorAll('[data-paso-tab]')];
    const bodies = [...root.querySelectorAll('[data-paso-body]')];
    const panel = root.querySelector('[data-paso-panel]');
    const fill = root.querySelector('.paso-bar > span');
    if (!tabs.length || tabs.length !== bodies.length || !panel || !fill) return null;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let current = 0;
    let inView = !('IntersectionObserver' in window);
    let pressing = false;
    let hovering = false;

    const syncPlayState = () => {
        root.classList.toggle(
            'is-paused',
            reduceMotion || !inView || document.hidden || pressing || hovering || root.closest('.hidden') !== null
        );
    };

    const restartBar = () => {
        fill.classList.remove('is-run');
        void fill.offsetWidth;
        fill.classList.add('is-run');
    };

    const placeBeak = () => {
        const tab = tabs[current];
        if (!tab || tab.offsetParent === null) return;
        const x = tab.offsetLeft + tab.offsetWidth / 2 - panel.offsetLeft;
        root.style.setProperty('--beak-x', `${x}px`);
    };

    const go = (index, dir) => {
        const total = tabs.length;
        const next = (index + total) % total;
        root.dataset.dir = dir ?? (next >= current ? 'next' : 'prev');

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
    root.querySelectorAll('[data-paso-nav]').forEach((btn) => {
        const dir = btn.dataset.pasoNav;
        btn.addEventListener('click', () => go(current + (dir === 'next' ? 1 : -1), dir));
    });

    fill.addEventListener('animationend', () => {
        if (!reduceMotion && inView && !document.hidden && root.closest('.hidden') === null) {
            go(current + 1, 'next');
        }
    });

    panel.addEventListener('pointerdown', () => { pressing = true; syncPlayState(); });
    window.addEventListener('pointerup', () => { if (pressing) { pressing = false; syncPlayState(); } });
    panel.addEventListener('mouseenter', () => { hovering = true; syncPlayState(); });
    panel.addEventListener('mouseleave', () => { hovering = false; syncPlayState(); });
    document.addEventListener('visibilitychange', syncPlayState);
    window.addEventListener('resize', placeBeak);

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            inView = entry.isIntersecting;
            syncPlayState();
            if (inView) placeBeak();
        }, { threshold: 0.25 }).observe(root);
    }

    requestAnimationFrame(() => {
        placeBeak();
        root.classList.add('is-ready');
        syncPlayState();
        restartBar();
    });

    return {
        refresh() {
            placeBeak();
            syncPlayState();
            restartBar();
        },
    };
}

function initPlantelCarousel(section) {
    const viewport = section.querySelector('.cd-viewport');
    const track = section.querySelector('.cd-track');
    const cards = [...section.querySelectorAll('.plantel-carousel-item, .plantel-banner')];
    if (!viewport || !track || cards.length < 2) return;

    const mobile = window.matchMedia('(max-width: 1023.98px)');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    const total = cards.length;
    const DELAY = 4500;

    let active = 0;
    let timer = null;
    let onScreen = !('IntersectionObserver' in window);
    let startX = null;
    let swiped = false;

    const controls = document.createElement('div');
    controls.className = 'cd-controls';
    const makeButton = (label, className, onClick) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = className;
        button.setAttribute('aria-label', label);
        button.addEventListener('click', onClick);
        controls.append(button);
        return button;
    };

    makeButton('Tarjeta anterior', 'cd-arrow cd-arrow--prev', () => go(active - 1));
    const dots = cards.map((_, i) => makeButton(`Ir a la tarjeta ${i + 1}`, 'cd-dot', () => go(i)));
    makeButton('Tarjeta siguiente', 'cd-arrow cd-arrow--next', () => go(active + 1));

    const render = () => {
        const on = mobile.matches;
        cards.forEach((card, i) => {
            const offset = (i - active + total) % total;
            card.classList.toggle('is-active', on && offset === 0);
            card.classList.toggle('is-next', on && offset === 1);
            card.classList.toggle('is-prev', on && total > 2 && offset === total - 1);
            const hidden = on && offset !== 0;
            if (hidden) card.setAttribute('aria-hidden', 'true');
            else card.removeAttribute('aria-hidden');
            card.querySelectorAll('a, button').forEach((el) => {
                if (hidden) el.tabIndex = -1;
                else el.removeAttribute('tabindex');
            });
        });
        dots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === active)));
    };

    const schedule = () => {
        clearTimeout(timer);
        const busy = reduced.matches || !onScreen || document.hidden || startX !== null
            || section.querySelector(':focus-visible') !== null;
        if (!mobile.matches || busy) return;
        timer = setTimeout(() => go(active + 1), DELAY);
    };

    const go = (index) => {
        active = (index + total) % total;
        render();
        schedule();
    };

    const setup = () => {
        viewport.classList.toggle('is-carousel', mobile.matches);
        if (mobile.matches) viewport.after(controls);
        else controls.remove();
        render();
        schedule();
    };

    viewport.addEventListener('pointerdown', (e) => {
        if (!mobile.matches) return;
        startX = e.clientX;
        swiped = false;
        clearTimeout(timer);
    });

    const release = (e) => {
        if (startX === null) return;
        const distance = e.type === 'pointerup' ? e.clientX - startX : 0;
        startX = null;
        if (Math.abs(distance) > 40) {
            swiped = true;
            go(active + (distance < 0 ? 1 : -1));
        } else {
            schedule();
        }
    };

    window.addEventListener('pointerup', release);
    window.addEventListener('pointercancel', release);

    viewport.addEventListener('click', (e) => {
        const index = cards.indexOf(e.target.closest('.plantel-carousel-item, .plantel-banner'));
        const behind = mobile.matches && index >= 0 && index !== active;
        if (swiped || behind) e.preventDefault();
        if (!swiped && behind) go(index);
        swiped = false;
    }, true);

    viewport.addEventListener('dragstart', (e) => {
        if (mobile.matches) e.preventDefault();
    });

    section.addEventListener('focusin', schedule);
    section.addEventListener('focusout', () => setTimeout(schedule));
    document.addEventListener('visibilitychange', schedule);
    reduced.addEventListener('change', schedule);

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            onScreen = entry.isIntersecting;
            schedule();
        }, { threshold: 0.35 }).observe(viewport);
    }

    mobile.addEventListener('change', setup);
    setup();
}
