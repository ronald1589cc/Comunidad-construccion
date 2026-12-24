/**
 * ==========================================================================
 * SECTIONS / ECOSISTEMA.JS
 * Entrada deslizante escalonada de las fichas del Ecosistema
 * y pestañas Soluciones | Flujo en móvil y tablet
 * (corresponde a sections/ecosistema.blade.php)
 * ==========================================================================
 */

export function initEcosistema() {
    const section = document.getElementById('ecosistema');
    if (!section) return;

    const cards = section.querySelectorAll('.slide-card-left');
    if (!cards.length) return;

    initTabs(section, cards);
    initTouchHover(section);

    // Móvil/tablet: sin entrada individual; la entrada es por bloque (ecosistema.css)
    if (window.matchMedia('(max-width: 1023.98px)').matches) {
        cards.forEach((c) => c.classList.remove('slide-card-left'));
    }

    // Escalonado corto: son 8 fichas pequeñas más el flujo
    cards.forEach((card, i) => card.style.setProperty('--delay', `${i * 60}ms`));

    if (!('IntersectionObserver' in window)) {
        cards.forEach((c) => c.classList.add('visible'));
        section.classList.add('eco-in');
        return;
    }

    const grid = section.querySelector('[data-ecosistema-grid]') ?? section;

    const observer = new IntersectionObserver((entries) => {
        if (!entries.some((e) => e.isIntersecting)) return;
        cards.forEach((c) => c.classList.add('visible'));
        section.classList.add('eco-in');
        observer.disconnect();
    }, { rootMargin: '0px 0px -15% 0px' });

    observer.observe(grid);
}

/**
 * Pestañas (< 1024px): muestra un solo bloque a la vez.
 */
function initTabs(section, cards) {
    const tabs = [...section.querySelectorAll('[data-eco-tab]')];
    const panels = [...section.querySelectorAll('[data-eco-panel]')];
    if (!tabs.length || !panels.length) return;

    const mobile = window.matchMedia('(max-width: 1023.98px)');

    // Los roles de panel solo tienen sentido cuando las pestañas se ven
    const syncRoles = () => {
        panels.forEach((panel) => {
            if (mobile.matches) {
                panel.setAttribute('role', 'tabpanel');
                panel.setAttribute('aria-labelledby', `eco-tab-${panel.dataset.ecoPanel}`);
            } else {
                panel.removeAttribute('role');
                panel.removeAttribute('aria-labelledby');
            }
        });
    };

    const select = (tab) => {
        tabs.forEach((t) => {
            const active = t === tab;
            t.setAttribute('aria-selected', String(active));
            t.tabIndex = active ? 0 : -1;
        });
        panels.forEach((p) => p.classList.toggle('is-active', p.dataset.ecoPanel === tab.dataset.ecoTab));

        // Evita un panel vacío si se toca la pestaña antes de la animación de entrada
        cards.forEach((c) => c.classList.add('visible'));
        section.classList.add('eco-in');
    };

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => select(tab));
        tab.addEventListener('keydown', (e) => {
            const next = {
                ArrowRight: (i + 1) % tabs.length,
                ArrowLeft: (i - 1 + tabs.length) % tabs.length,
                Home: 0,
                End: tabs.length - 1,
            }[e.key];
            if (next === undefined) return;
            e.preventDefault();
            select(tabs[next]);
            tabs[next].focus();
        });
    });

    section.classList.add('has-tabs');
    syncRoles();
    mobile.addEventListener('change', syncRoles);
}

/**
 * Móvil y tablet: el mismo hover de escritorio, activado al tocar.
 * Copia cada regla :hover del CSS a una clase .is-hover.
 */
function initTouchHover(section) {
    const mobile = window.matchMedia('(max-width: 1023.98px)');
    const HOLD_MS = 900;
    const targets = '[data-ecosistema-grid] > li, .flow-step';
    let timer;

    cloneHoverRules();

    const clear = () => {
        clearTimeout(timer);
        section.querySelectorAll('.is-hover').forEach((el) => el.classList.remove('is-hover'));
    };

    // .eco-touch desactiva el :hover nativo, que en táctil se queda pegado
    const sync = () => {
        section.classList.toggle('eco-touch', mobile.matches);
        clear();
    };

    section.addEventListener('click', (e) => {
        const item = e.target.closest(targets);
        if (!mobile.matches || !item) return;

        clear();
        item.style.setProperty('--delay', '0ms');
        item.classList.add('is-hover');
        timer = setTimeout(clear, HOLD_MS);
    });

    mobile.addEventListener('change', sync);
    sync();
}

function cloneHoverRules() {
    const affects = /\.(metric-card-interactive|flow-step|icon-box)/;
    const nativeHover = ':hover:where(:not(#ecosistema.eco-touch *))';

    const walk = (parent) => {
        // De atrás hacia adelante: insertar no altera los índices pendientes
        for (let i = parent.cssRules.length - 1; i >= 0; i--) {
            const rule = parent.cssRules[i];
            if (rule.cssRules?.length) walk(rule);

            const selector = rule.selectorText;
            if (!selector?.includes(':hover') || !affects.test(selector)) continue;

            const clone = rule.cssText.replaceAll(':hover', '.is-hover');
            rule.selectorText = selector.replaceAll(':hover', nativeHover);

            // Si la regla vive en @media (hover: hover), la copia va fuera
            let host = parent;
            let index = i;
            while (host.media && /hover/.test(host.media.mediaText)) {
                const outer = host.parentRule ?? host.parentStyleSheet;
                index = [...outer.cssRules].indexOf(host);
                host = outer;
            }
            host.insertRule(clone, index + 1);
        }
    };

    for (const sheet of document.styleSheets) {
        try {
            walk(sheet);
        } catch (error) {
            console.warn('Ecosistema: no se pudo leer una hoja de estilos', sheet.href, error);
        }
    }
}