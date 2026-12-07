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
