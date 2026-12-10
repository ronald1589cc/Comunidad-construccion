/**
 * ==========================================================================
 * SECTIONS / RESULTADOS.JS
 * Entrada deslizante del bloque superior (texto + visual) y de la fila de
 * métricas, con contadores animados
 * (corresponde a sections/resultados.blade.php)
 * ==========================================================================
 */

const DURATION = 1600;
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

// Muestra un grupo de elementos cuando su disparador entra en pantalla
function revealOnView(elements, trigger, onShow) {
    const observer = new IntersectionObserver((entries) => {
        if (!entries.some((e) => e.isIntersecting)) return;

        elements.forEach((el) => el.classList.add('visible'));
        onShow?.();
        observer.disconnect();
    }, { rootMargin: '0px 0px -15% 0px' });

    observer.observe(trigger);
}

export function initResultados() {
    const section = document.getElementById('resultados');
    if (!section) return;

    const top = section.querySelectorAll('.res-intro, .res-visual-wrap');
    const stats = section.querySelectorAll('.res-stat');
    const cards = section.querySelectorAll('.slide-card-left');
    if (!cards.length) return;

    const counters = section.querySelectorAll('[data-count]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const canObserve = 'IntersectionObserver' in window;

    // Escalonado de entrada por bloque
    top.forEach((el, i) => el.style.setProperty('--delay', `${i * 120}ms`));
    stats.forEach((el, i) => el.style.setProperty('--delay', `${i * 120}ms`));

    // Sin observer: mostrar todo con las cifras finales
    if (!canObserve) {
        cards.forEach((c) => c.classList.add('visible'));
        return;
    }

    // Las fichas aún son invisibles: arrancamos los contadores en 0
    if (!reduceMotion) counters.forEach((el) => render(el, 0));

    // Bloque superior: entra en cuanto la sección aparece
    const topTrigger = section.querySelector('.res-intro');
    if (top.length && topTrigger) revealOnView(top, topTrigger);

    // Fila de métricas: entra con sus contadores
    const grid = section.querySelector('[data-resultados-grid]') ?? section;
    revealOnView(stats, grid, () => {
        if (!reduceMotion) {
            counters.forEach((el, i) => setTimeout(() => animateCount(el), i * 120 + 200));
        } else {
            counters.forEach((el) => render(el, parseFloat(el.dataset.count)));
        }
    });
}