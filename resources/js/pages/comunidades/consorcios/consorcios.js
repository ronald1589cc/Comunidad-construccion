/**
 * ==========================================================================
 * PAGES / COMUNIDADES / CONSORCIOS / CONSORCIOS.JS
 * Lógica interactiva y contadores animados para la comunidad de Consorcios
 * ==========================================================================
 */

export function initConsorcios() {
    const root = document.querySelector('.consorcios-page');
    if (!root) return;

    // 1. Selección de ruta e indicador en #solicitar-acceso
    const intentCards = root.querySelectorAll('#rutas .intent-card');
    const display = root.querySelector('#intent-selected-display');
    if (intentCards.length && display) {
        intentCards.forEach(card => {
            card.addEventListener('click', () => {
                const title = card.querySelector('h3')?.textContent?.trim();
                if (title) {
                    display.textContent = `Interés seleccionado: "${title}"`;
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

    // 3. Carrusel automático móvil (< 1024px) para Rutas, Audiencia (#para-quien) y Casos
    ['#rutas', '#para-quien', '#casos'].forEach((selector) => {
        const section = root.querySelector(selector);
        if (section) initConsorciosCarousel(section);
    });
}

function initConsorciosCarousel(section) {
    const viewport = section.querySelector('.cd-viewport');
    const track = section.querySelector('.cd-track');
    const cards = [...section.querySelectorAll('.consorcios-carousel-item')];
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
            card.classList.toggle('is-prev', on && offset === total - 1);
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
        const index = cards.indexOf(e.target.closest('.consorcios-carousel-item'));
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
