/**
  * ==========================================================================
 * FOOTER.JS - Desplegables y animación táctil del footer (móvil)
 * ==========================================================================
 */

export function initFooter() {
    const footers = document.querySelectorAll('.footer-hero');
    if (!footers.length) return;

    // En iPhone, permite que el toque fuera del footer también cierre
    if (window.matchMedia('(hover: none)').matches) {
        document.body.style.cursor ||= 'pointer';
    }

    footers.forEach((footer) => {
        initDesplegables(footer);
        initToque(footer);
    });
}

function initDesplegables(footer) {
    const botones = footer.querySelectorAll('.footer-toggle');
    if (!botones.length) return;

    footer.classList.add('is-js'); // sin JavaScript, las listas quedan visibles

    const abrir = (boton, abierto) => {
        boton.parentElement.classList.toggle('is-open', abierto);
        boton.setAttribute('aria-expanded', abierto);
    };

    // Un clic en cualquier parte cierra los demás; en un título, además alterna el suyo
    document.addEventListener('click', (e) => {
        botones.forEach((boton) => {
            const columna = boton.parentElement;
            const esEste = boton.contains(e.target);
            const enSuPanel = columna.contains(e.target) && !esEste;

            if (!enSuPanel) abrir(boton, esEste && !columna.classList.contains('is-open'));
        });
    });
}

// Animación al tocar (reemplaza al hover en pantallas táctiles)
function initToque(footer) {
    footer.querySelectorAll('.footer-link, .footer-social').forEach((el) => {
        let espera;
        const soltar = (ms) => {
            espera = setTimeout(() => el.classList.remove('is-tap'), ms);
        };

        el.addEventListener('pointerdown', (e) => {
            if (e.pointerType === 'mouse') return;
            clearTimeout(espera);
            el.classList.add('is-tap');
        });
        el.addEventListener('pointerup', () => soltar(300));
        el.addEventListener('pointercancel', () => soltar(0)); // el usuario está haciendo scroll
    });
}