/**
 * ==========================================================================
 * SECTIONS / CONTACTO.JS
 * Entrada deslizante escalonada de las fichas de Contacto
 * (corresponde a sections/contacto.blade.php)
 * ==========================================================================
 */

function initSlider(section) {
    const track = section.querySelector('[data-contacto-grid]');
    const dots = [...section.querySelectorAll('[data-contacto-dot]')];
    if (!track || !dots.length) return;

    const cards = [...track.children];
    const total = cards.length;
    const mobile = window.matchMedia('(max-width: 767px)');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let index = 0;
    let inView = !('IntersectionObserver' in window);
    let touching = false;
    let focused = false;
    let timer;
    let settleTimer;

    cards.forEach((card, i) => { card.dataset.slide = i; });

    // Copia de una ficha para los extremos del carrusel (decorativa, no enfocable).
    const clone = (card) => {
        const copy = card.cloneNode(true);
        copy.classList.remove('slide-card-left');
        copy.dataset.clone = '';
        copy.setAttribute('aria-hidden', 'true');
        copy.inert = true;
        return copy;
    };

    // Posición en el riel: 0 = copia de la última, 1..total = reales, total + 1 = copia de la primera.
    const position = () => Math.round(track.scrollLeft / track.clientWidth);
    const scrollToPosition = (pos, behavior) => track.scrollTo({ left: pos * track.clientWidth, behavior });

    // Avanza cada 5 s; se detiene al tocar, al enfocar con teclado o fuera de vista.
    const restart = () => {
        clearTimeout(timer);
        if (!mobile.matches || reducedMotion || !inView || touching || focused || !track.clientWidth) return;
        timer = setTimeout(() => step(1), 5000);
    };

    // La ficha visible se anima (salto del icono).
    const mark = () => {
        dots.forEach((d, i) => d.setAttribute('aria-current', String(i === index)));
        [...track.children].forEach((c) => c.classList.toggle('is-active', inView && Number(c.dataset.slide) === index));
    };

    // Si quedó sobre una copia, salta sin animación a la ficha real equivalente.
    const normalize = () => {
        if (!mobile.matches || !track.clientWidth) return;
        const pos = position();
        if (pos <= 0) scrollToPosition(total, 'instant');
        else if (pos >= total + 1) scrollToPosition(1, 'instant');
    };

    const step = (direction) => {
        if (!mobile.matches || !track.clientWidth) return;
        normalize();
        scrollToPosition(position() + direction, 'smooth');
        restart();
    };

    const goTo = (i) => {
        if (!mobile.matches || !track.clientWidth) return;
        scrollToPosition(i + 1, 'smooth');
        restart();
    };

    // Las copias solo existen en móvil.
    const setup = () => {
        track.querySelectorAll('[data-clone]').forEach((c) => c.remove());
        if (mobile.matches) {
            track.prepend(clone(cards[total - 1]));
            track.append(clone(cards[0]));
            scrollToPosition(index + 1, 'instant');
        }
        mark();
        restart();
    };

    // Mantiene los puntos al día, también al deslizar con el dedo.
    track.addEventListener('scroll', () => {
        if (!mobile.matches || !track.clientWidth) return;

        clearTimeout(settleTimer);
        settleTimer = setTimeout(() => { if (!touching) normalize(); }, 120);

        const current = (position() - 1 + total) % total;
        if (current === index) return;
        index = current;
        mark();
        restart();
    }, { passive: true });

    section.querySelector('[data-contacto-prev]')?.addEventListener('click', () => step(-1));
    section.querySelector('[data-contacto-next]')?.addEventListener('click', () => step(1));
    dots.forEach((d, i) => d.addEventListener('click', () => goTo(i)));

    track.addEventListener('touchstart', () => { normalize(); touching = true; restart(); }, { passive: true });
    const release = () => {
        touching = false;
        clearTimeout(settleTimer);
        settleTimer = setTimeout(normalize, 120);
        restart();
    };
    track.addEventListener('touchend', release);
    track.addEventListener('touchcancel', release);

    // Solo el foco por teclado detiene el avance.
    track.addEventListener('focusin', (e) => { focused = e.target.matches(':focus-visible'); restart(); });
    track.addEventListener('focusout', () => { focused = false; restart(); });

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => { inView = entry.isIntersecting; mark(); restart(); }, { threshold: 0.5 })
            .observe(track);
    }

    // Reubica la ficha actual si cambia el ancho (por ejemplo, al girar el celular).
    if ('ResizeObserver' in window) {
        new ResizeObserver(() => {
            if (mobile.matches && track.clientWidth) scrollToPosition(index + 1, 'instant');
        }).observe(track);
    }

    mobile.addEventListener('change', setup);
    setup();
}

export function initContacto() {
    const section = document.getElementById('contacto');
    if (!section) return;

    initSlider(section);

    const cards = section.querySelectorAll('.slide-card-left');
    if (!cards.length) return;

    cards.forEach((card, i) => card.style.setProperty('--delay', `${i * 100}ms`));

    if (!('IntersectionObserver' in window)) {
        cards.forEach((c) => c.classList.add('visible'));
        return;
    }

    const grid = section.querySelector('[data-contacto-grid]') ?? section;

    const observer = new IntersectionObserver((entries) => {
        if (!entries.some((e) => e.isIntersecting)) return;
        cards.forEach((c) => c.classList.add('visible'));
        observer.disconnect();
    }, { rootMargin: '0px 0px -15% 0px' });

    observer.observe(grid);
}