/**
 * ==========================================================================
 * SECTIONS / FAQ.JS
 * Acordeón de preguntas frecuentes y entrada escalonada de las fichas
 * (corresponde a sections/faq.blade.php)
 * ==========================================================================
 */

// Escritorio: acordeón. Móvil/tablet (< 1024px): tarjeta paso a paso.
const desktopMq = window.matchMedia('(min-width: 1024px)');
const reduceMq = window.matchMedia('(prefers-reduced-motion: reduce)');
const AUTOPLAY_MS = 5000;

function setOpen(item, open) {
    item.classList.toggle('is-open', open);
    item.querySelector('.faq-toggle')?.setAttribute('aria-expanded', String(open));
}

export function initFaq() {
    const section = document.getElementById('faq');
    if (!section) return;

    const items = section.querySelectorAll('.faq-item');
    if (!items.length) return;

    const dots = section.querySelectorAll('[data-faq-dot]');
    let current = 0;

    // Sincroniza el estado según el breakpoint
    const render = () => {
        const mobile = !desktopMq.matches;

        items.forEach((item, i) => {
            const btn = item.querySelector('.faq-toggle');
            item.classList.toggle('is-current', mobile && i === current);

            if (mobile) {
                setOpen(item, i === current);
                btn?.setAttribute('tabindex', '-1');
            } else {
                setOpen(item, false);
                btn?.removeAttribute('tabindex');
            }
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('is-active', i === current);
            if (i === current) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
    };

    let timer;
    let inView = !('IntersectionObserver' in window);
    let holding = false;

    // Programa el siguiente avance (solo móvil/tablet y con la sección visible)
    const schedule = () => {
        clearTimeout(timer);
        if (desktopMq.matches || reduceMq.matches || !inView || holding || document.hidden) return;

        timer = setTimeout(() => {
            // No mover la tarjeta si alguien navega con teclado
            if (section.querySelector(':focus-visible')) return schedule();
            goTo(current + 1, 'next');
        }, AUTOPLAY_MS);
    };

    const goTo = (index, dir) => {
        section.dataset.faqDir = dir;
        current = (index + items.length) % items.length;
        render();
        schedule(); // reinicia el conteo también al navegar a mano
    };

    section.addEventListener('click', (e) => {
        if (desktopMq.matches) return;

        const nav = e.target.closest('[data-faq-nav]');
        if (nav) {
            const dir = nav.dataset.faqNav;
            return goTo(current + (dir === 'next' ? 1 : -1), dir);
        }

        const dot = e.target.closest('[data-faq-dot]');
        if (dot) {
            const index = Number(dot.dataset.faqDot);
            goTo(index, index > current ? 'next' : 'prev');
        }
    });

    // Pausa mientras se mantiene presionada la tarjeta
    const hold = (value) => {
        holding = value;
        schedule();
    };
    section.querySelector('.faq-col-list')?.addEventListener('pointerdown', () => hold(true));
    window.addEventListener('pointerup', () => holding && hold(false));
    window.addEventListener('pointercancel', () => holding && hold(false));

    document.addEventListener('visibilitychange', schedule);
    reduceMq.addEventListener('change', schedule);
    desktopMq.addEventListener('change', () => {
        render();
        schedule();
    });

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            inView = entry.isIntersecting;
            schedule();
        }, { threshold: 0.4 }).observe(section.querySelector('#faq-list') ?? section);
    }

    render();
    schedule();

    // Acordeón (escritorio): una abierta a la vez
    items.forEach((item) => {
        const btn = item.querySelector('.faq-toggle');
        if (!btn) return;

        btn.addEventListener('click', () => {
            if (!desktopMq.matches) return;
            const willOpen = btn.getAttribute('aria-expanded') !== 'true';
            items.forEach((other) => setOpen(other, false));
            setOpen(item, willOpen);
        });
    });

    document.addEventListener('click', (e) => {
        if (!desktopMq.matches || e.target.closest('.faq-toggle')) return;
        items.forEach((item) => setOpen(item, false));
    });

    // Entrada escalonada
    items.forEach((item, i) => item.style.setProperty('--delay', `${i * 60}ms`));

    if (!('IntersectionObserver' in window)) {
        items.forEach((i) => i.classList.add('visible'));
        return;
    }

    const list = section.querySelector('#faq-list') ?? section;

    const observer = new IntersectionObserver((entries) => {
        if (!entries.some((e) => e.isIntersecting)) return;
        items.forEach((i) => i.classList.add('visible'));
        observer.disconnect();
    }, { rootMargin: '0px 0px -15% 0px' });

    observer.observe(list);
}