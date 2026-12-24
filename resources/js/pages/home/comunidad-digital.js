/**
 * ==========================================================================
 * SECTIONS / ECOSISTEMA-DIGITAL.JS
 * Entrada deslizante de la sección unificada (IA + Solicitar Acceso + CTA Final)
 * (corresponde a sections/ecosistema-digital.blade.php)
 * ==========================================================================
 */

export function initCtaFinal() {
    const section = document.getElementById('cta-final');
    if (!section) return;

    const cards = section.querySelectorAll('.slide-card-left');
    if (!cards.length) return;

    initCarousel(section, [...cards]);
    initTap(cards);

    cards.forEach((card, i) => card.style.setProperty('--delay', `${(i % 2) * 120}ms`));

    if (!('IntersectionObserver' in window)) {
        cards.forEach((card) => card.classList.add('visible'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -15% 0px' });

    cards.forEach((card) => observer.observe(card));
}

/* Animación al tocar (reemplaza al hover en pantallas táctiles) */
function initTap(cards) {
    cards.forEach((card) => {
        let timer;
        const release = (ms) => {
            timer = setTimeout(() => card.classList.remove('is-tap'), ms);
        };

        card.addEventListener('pointerdown', (e) => {
            if (e.pointerType === 'mouse') return;
            clearTimeout(timer);
            card.classList.add('is-tap');
        });
        card.addEventListener('pointerup', () => release(600));
        card.addEventListener('pointercancel', () => release(0)); // el usuario está haciendo scroll
    });
}

/* Carrusel automático infinito en capas (solo < 1024px) */
function initCarousel(section, cards) {
    const viewport = section.querySelector('.cd-viewport');
    const track = section.querySelector('.cd-track');
    if (!viewport || !track || cards.length < 2) return;

    const mobile = window.matchMedia('(max-width: 1023.98px)');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    const total = cards.length;
    const DELAY = 4500;

    let active = 0;
    let timer = null;
    let onScreen = false;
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
            card.querySelectorAll('a').forEach((link) => {
                if (hidden) link.tabIndex = -1;
                else link.removeAttribute('tabindex');
            });
        });
        dots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === active)));
    };

    const schedule = () => {
        clearTimeout(timer);
        // El foco por teclado detiene el avance; un toque en las flechas, no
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

    const openFromHash = (hash) => {
        const index = cards.findIndex((card) => card.id && `#${card.id}` === hash);
        if (index >= 0 && mobile.matches) go(index);
    };

    const setup = () => {
        viewport.classList.toggle('is-carousel', mobile.matches);
        if (mobile.matches) viewport.after(controls);
        else controls.remove();
        render();
        openFromHash(window.location.hash);
        schedule();
    };

    // Deslizar con el dedo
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

    // Tocar una tarjeta de atrás la trae al frente, sin abrir su enlace
    viewport.addEventListener('click', (e) => {
        const index = cards.indexOf(e.target.closest('.banner-card'));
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
    window.addEventListener('hashchange', () => openFromHash(window.location.hash));

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            onScreen = entry.isIntersecting;
            schedule();
        }, { threshold: 0.35 }).observe(viewport);
    } else {
        onScreen = true;
    }

    mobile.addEventListener('change', setup);
    setup();
}