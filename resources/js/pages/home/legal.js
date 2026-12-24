/**
 * ==========================================================================
 * SECTIONS / LEGAL.JS
 * Entrada deslizante escalonada de las fichas legales
 * y pestañas en pantallas menores a 1024px
 * (corresponde a sections/legal.blade.php)
 * ==========================================================================
 */

export function initLegal() {
    const section = document.getElementById('legal');
    if (!section) return;

    const cards = section.querySelectorAll('.slide-card-left');
    if (!cards.length) return;

    initLegalTabs(section, [...cards]);
    section.querySelectorAll('.legal-card, .legal-card a').forEach(addTap);

    cards.forEach((card, i) => card.style.setProperty('--delay', `${i * 100}ms`));

    if (!('IntersectionObserver' in window)) {
        cards.forEach((c) => c.classList.add('visible'));
        return;
    }

    const grid = section.querySelector('[data-legal-grid]') ?? section;

    const observer = new IntersectionObserver((entries) => {
        if (!entries.some((e) => e.isIntersecting)) return;
        cards.forEach((c) => c.classList.add('visible'));
        observer.disconnect();
    }, { rootMargin: '0px 0px -15% 0px' });

    observer.observe(grid);
}

/* Animación al tocar (reemplaza al hover en pantallas táctiles) */
function addTap(el) {
    let timer;
    const release = (ms) => {
        timer = setTimeout(() => el.classList.remove('is-tap'), ms);
    };

    el.addEventListener('pointerdown', (e) => {
        if (e.pointerType === 'mouse') return;
        clearTimeout(timer);
        el.classList.add('is-tap');
    });
    el.addEventListener('pointerup', () => release(600));
    el.addEventListener('pointercancel', () => release(0)); // el usuario está haciendo scroll
}

function initLegalTabs(section, cards) {
    const grid = section.querySelector('[data-legal-grid]');
    if (!grid) return;

    const mobile = window.matchMedia('(max-width: 1023.98px)');
    const list = document.createElement('div');
    list.className = 'legal-tabs';
    list.setAttribute('role', 'tablist');
    list.setAttribute('aria-label', 'Información legal');

    let active = 0;

    const select = (index) => {
        active = index;
        cards.forEach((card, i) => {
            const selected = i === index;
            card.classList.toggle('is-active', selected);
            tabs[i].setAttribute('aria-selected', String(selected));
            tabs[i].tabIndex = selected ? 0 : -1;
        });
    };

    const tabs = cards.map((card, i) => {
        const tab = document.createElement('button');
        tab.type = 'button';
        tab.className = 'legal-tab';
        tab.id = `${card.id}-tab`;
        tab.setAttribute('role', 'tab');
        tab.setAttribute('aria-controls', card.id);
        // Reutiliza el ícono de la ficha (Lucide puede haberlo convertido ya en SVG)
        const icon = card.querySelector('.legal-icon > *')?.cloneNode(true);
        if (icon) tab.append(icon);
        tab.append(card.dataset.tab);
        tab.addEventListener('click', () => select(i));
        addTap(tab);
        list.append(tab);
        return tab;
    });

    // Flechas, Inicio y Fin para navegar con teclado
    list.addEventListener('keydown', (e) => {
        const last = cards.length - 1;
        const next = {
            ArrowRight: active === last ? 0 : active + 1,
            ArrowLeft: active === 0 ? last : active - 1,
            Home: 0,
            End: last,
        }[e.key];
        if (next === undefined) return;
        e.preventDefault();
        select(next);
        tabs[next].focus();
    });

    // Activa la pestaña indicada por #privacidad, #terminos o #normas
    const openFromHash = (hash) => {
        const index = cards.findIndex((c) => `#${c.id}` === hash);
        if (index >= 0) select(index);
    };

    const sync = () => {
        grid.classList.toggle('is-tabs', mobile.matches);
        if (mobile.matches) grid.prepend(list);
        else list.remove();

        cards.forEach((card, i) => {
            if (mobile.matches) {
                card.setAttribute('role', 'tabpanel');
                card.setAttribute('aria-labelledby', tabs[i].id);
            } else {
                card.removeAttribute('role');
                card.removeAttribute('aria-labelledby');
            }
        });
    };

    window.addEventListener('hashchange', () => openFromHash(window.location.hash));
    // Cubre un segundo clic en el mismo enlace (no dispara hashchange)
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href*="#"]');
        if (link && link.pathname === window.location.pathname) openFromHash(link.hash);
    });
    mobile.addEventListener('change', sync);

    select(0);
    openFromHash(window.location.hash);
    sync();
}