/**
 * ==========================================================================
 * SECTIONS / COMUNIDADES.JS
 * Entrada de las fichas, giro táctil, slider apilado (móvil) y contadores
 * animados de Comunidades (corresponde a sections/comunidades.blade.php)
 * ==========================================================================
 */

const DURATION = 1600;
const AUTOPLAY_MS = 4500;
const SWIPE_MIN = 40;
const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);
const fmt = new Intl.NumberFormat('en-US');

function render(el, value) {
    el.textContent = `${el.dataset.prefix ?? ''}${fmt.format(value)}${el.dataset.suffix ?? ''}`;
}

function animateCount(el) {
    const target = parseFloat(el.dataset.count);
    const start = performance.now();

    const tick = (now) => {
        const p = Math.min((now - start) / DURATION, 1);
        render(el, Math.round(target * easeOutCubic(p)));
        if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
}

/**
 * Giro por toque + slider apilado en móvil.
 */
function initInteractions(section, cards) {
    const track = section.querySelector('#comunidades-grid');
    const dots = [...section.querySelectorAll('[data-com-dot]')];
    const list = [...cards];
    const n = list.length;

    const mqStack = window.matchMedia('(max-width: 639px)');
    const mqTouch = window.matchMedia('(hover: none)');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let current = 0;
    let timer = null;
    let inView = false;

    const stackMode = () => mqStack.matches;
    const anyFlipped = () => list.some((c) => c.classList.contains('is-flipped'));
    const unflipAll = (except) => list.forEach((c) => {
        if (c !== except) c.classList.remove('is-flipped');
    });

    // Posición de cada ficha respecto a la principal (0 = frente)
    function paint() {
        list.forEach((card, i) => {
            const pos = (i - current + n) % n;
            card.dataset.pos = pos;
            card.classList.toggle('is-active', pos === 0);
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('is-active', i === current);
            dot.setAttribute('aria-current', String(i === current));
        });
    }

    function stop() {
        clearTimeout(timer);
        timer = null;
    }

    function start() {
        stop();
        if (!stackMode() || reduceMotion || !inView || document.hidden || anyFlipped()) return;
        timer = setTimeout(() => goTo(current + 1), AUTOPLAY_MS);
    }

    function goTo(i) {
        current = ((i % n) + n) % n;
        unflipAll();
        paint();
        start();
    }

    list.forEach((card, i) => {
        card.addEventListener('click', (e) => {
            if (e.target.closest('.com-back .card-action a')) return;

            if (stackMode() && !card.classList.contains('is-active')) {
                e.preventDefault();
                goTo(i);
                return;
            }

            if (!stackMode() && !mqTouch.matches) return;
            e.preventDefault();
            unflipAll(card);
            card.classList.toggle('is-flipped');
            start();
        });
    });

    document.addEventListener('click', (e) => {
        if (e.target.closest('.com-card')) return;
        if (!anyFlipped()) return;
        unflipAll();
        start();
    });

    if (!track) return;

    track.setAttribute('data-stack', '');
    paint();

    dots.forEach((dot, i) => dot.addEventListener('click', () => goTo(i)));

    section.querySelector('[data-com-prev]')?.addEventListener('click', () => goTo(current - 1));
    section.querySelector('[data-com-next]')?.addEventListener('click', () => goTo(current + 1));

    // Deslizar (táctil o mouse)
    let x0 = null;
    let y0 = 0;
    let swiped = false;

    track.addEventListener('pointerdown', (e) => {
        x0 = e.clientX;
        y0 = e.clientY;
        swiped = false;
        stop();
    });

    track.addEventListener('pointerup', (e) => {
        if (x0 === null) return;
        const dx = e.clientX - x0;
        const dy = e.clientY - y0;
        x0 = null;

        if (stackMode() && Math.abs(dx) > SWIPE_MIN && Math.abs(dx) > Math.abs(dy)) {
            swiped = true;
            goTo(dx < 0 ? current + 1 : current - 1);
        } else {
            start();
        }
    });

    track.addEventListener('pointercancel', () => {
        x0 = null;
        start();
    });

    track.addEventListener('click', (e) => {
        if (!swiped) return;
        e.stopPropagation();
        e.preventDefault();
        swiped = false;
    }, true);

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            inView = entry.isIntersecting;
            start();
        }, { threshold: 0.35 }).observe(track);
    }

    document.addEventListener('visibilitychange', start);
    mqStack.addEventListener('change', () => {
        unflipAll();
        paint();
        start();
    });
}

export function initComunidades() {
    const section = document.getElementById('comunidades');
    if (!section) return;

    const cards = section.querySelectorAll('.slide-card-left');
    if (!cards.length) return;

    initInteractions(section, cards);

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    cards.forEach((card, i) => card.style.setProperty('--delay', `${i * 120}ms`));

    if (!('IntersectionObserver' in window)) {
        cards.forEach((c) => c.classList.add('visible'));
        return;
    }

    const cardCounters = [...cards].map((card) => [...card.querySelectorAll('[data-count]')]);
    if (!reduceMotion) cardCounters.flat().forEach((el) => render(el, 0));

    const grid = section.querySelector('[data-resultados-grid]') ?? section;

    const observer = new IntersectionObserver((entries) => {
        if (!entries.some((e) => e.isIntersecting)) return;

        cards.forEach((c) => c.classList.add('visible'));

        cardCounters.forEach((counters, cardIndex) => {
            counters.forEach((el) => {
                if (reduceMotion) {
                    render(el, parseFloat(el.dataset.count));
                } else {
                    setTimeout(() => animateCount(el), cardIndex * 120 + 200);
                }
            });
        });

        observer.disconnect();
    }, { rootMargin: '0px 0px -15% 0px' });

    observer.observe(grid);
}