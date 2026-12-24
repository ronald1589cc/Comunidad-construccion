/**
 * ==========================================================================
 * SECTIONS / SEGURIDAD.JS
 * Entrada deslizante escalonada de las fichas de Seguridad y selector móvil
 * de pilares (corresponde a sections/seguridad.blade.php)
 * ==========================================================================
 */

/**
 * Entrada escalonada. Cada grupo (grid de escritorio y bloque móvil) tiene su
 * propio retardo, así el bloque móvil no hereda el retardo del grid oculto.
 */
function initFichas() {
    const section = document.getElementById('seguridad');
    if (!section) return;

    const groups = [...section.querySelectorAll('[data-seguridad-grid], [data-pilares-m]')];
    if (!groups.length) return;

    const cards = [];
    groups.forEach((group) => {
        const items = [...group.querySelectorAll('.slide-card-left')];
        // Escalonado corto: son 6 fichas pequeñas
        items.forEach((card, i) => card.style.setProperty('--delay', `${i * 80}ms`));
        cards.push(...items);
    });
    if (!cards.length) return;

    if (!('IntersectionObserver' in window)) {
        cards.forEach((c) => c.classList.add('visible'));
        return;
    }

    // Un grupo con display:none nunca intersecta; basta con que lo haga el visible.
    const observer = new IntersectionObserver((entries) => {
        if (!entries.some((e) => e.isIntersecting)) return;
        cards.forEach((c) => c.classList.add('visible'));
        observer.disconnect();
    }, { rootMargin: '0px 0px -15% 0px' });

    groups.forEach((group) => observer.observe(group));
}

/**
 * Móvil / tablet: fila de íconos + panel único con pico y autoavance.
 * - Tocar un pilar lo activa (reemplaza al hover, que en táctil se queda pegado).
 * - El autoavance pasa al siguiente pilar al terminar la barra de progreso.
 * - Se pausa: al mantener pulsado / pasar el cursor por el panel, con la
 *   pestaña en segundo plano o con la sección fuera de pantalla.
 * - Con "reducir movimiento" no hay autoavance.
 */
function initPilaresMovil() {
    const section = document.getElementById('seguridad');
    const root = section?.querySelector('[data-pilares-m]');
    if (!root) return;

    const tabs   = [...root.querySelectorAll('[data-pilar-tab]')];
    const bodies = [...root.querySelectorAll('[data-pilar-body]')];
    const panel  = root.querySelector('[data-pilar-panel]');
    const fill   = root.querySelector('.pilar-bar > span');
    if (!tabs.length || tabs.length !== bodies.length || !panel || !fill) return;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let current = -1;
    const userPaused = reduceMotion; // sin autoavance si el usuario pidió menos movimiento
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
        void fill.offsetWidth; // reinicia la animación
        fill.classList.add('is-run');
    };

    // Centra el pico bajo el pilar activo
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

    // Toque / clic
    tabs.forEach((tab, i) => tab.addEventListener('click', () => go(i)));

    // Teclado (patrón de pestañas): flechas, Inicio, Fin, Enter y Espacio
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

    // Autoavance: al terminar la barra, siguiente pilar (en bucle)
    fill.addEventListener('animationend', (e) => {
        if (e.target === fill) go(current + 1, 'next');
    });

    // Mantener pulsado el panel (táctil) o pasar el cursor (ratón) pausa el avance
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

    // Solo avanza mientras la sección está a la vista
    if ('IntersectionObserver' in window) {
        new IntersectionObserver((entries) => {
            inView = entries.some((e) => e.isIntersecting);
            syncPlayState();
        }, { threshold: 0.4 }).observe(root);
    } else {
        inView = true;
    }

    // Reposiciona el pico si cambia el ancho
    if ('ResizeObserver' in window) {
        new ResizeObserver(placeBeak).observe(root);
    } else {
        window.addEventListener('resize', placeBeak);
    }

    go(0, 'next');
    syncPlayState();
    requestAnimationFrame(() => requestAnimationFrame(() => root.classList.add('is-ready')));
}

export function initSeguridad() {
    initFichas();
    initPilaresMovil();
}