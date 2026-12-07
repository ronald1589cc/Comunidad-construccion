/**
 * ==========================================================================
 * SECTIONS / HERO.JS
 * Slider de la portada (corresponde a sections/hero.blade.php)
 * Transiciones 2D aleatorias + capas de texto animadas + Ken Burns.
 * ==========================================================================
 */

export function initHero() {
    const hero = document.getElementById('hero');
    if (!hero) return;

    const slides = [...hero.querySelectorAll('.hs-slide')];
    const stages = [...hero.querySelectorAll('.hs-stage')];
    const bgs    = [...hero.querySelectorAll('.hs-bgimg')];
    const fxBox  = hero.querySelector('.hs-fx');
    const dots   = [...hero.querySelectorAll('.hero-dot')];
    if (slides.length <= 1) return;

    const DELAY     = 5000;   // tiempo que se queda cada slide
    const TIMESHIFT = 1000;   // el texto entra 1 s antes de terminar la transición
    const OUT_TIME  = 1000;   // duración de la salida de las capas
    const reduce    = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let cur = 0, busy = false, timer = null, inView = true, lastFx = -1;

    /* ---------- Escala el escenario 1905x880 al ancho real (solo desktop) ---------- */
    let fitRaf = 0;
    function fit() {
        const w = hero.clientWidth, h = hero.clientHeight;
        const s = Math.min(w / 1905, h / 880);
        const desktop = window.innerWidth > 991;
        stages.forEach((st) => {
            st.style.transform = desktop
                ? `translate(${(w - 1905 * s) / 2}px, ${(h - 880 * s) / 2}px) scale(${s})`
                : '';
        });
    }
    new ResizeObserver(() => { cancelAnimationFrame(fitRaf); fitRaf = requestAnimationFrame(fit); }).observe(hero);
    fit();

    /* ---------- Imágenes: la 1.ª ya viene en el HTML; las demás cargan cuando el navegador está libre ---------- */
    const imgOf = (i) => bgs[i].querySelector('img');
    function ready(i) {
        const img = imgOf(i);
        if (!img.getAttribute('src') && img.dataset.src) img.src = img.dataset.src;
        const dec = (img.decode ? img.decode() : Promise.resolve()).catch(() => {});
        return Promise.race([dec, new Promise((r) => setTimeout(r, 4000))]);
    }
    const idle = window.requestIdleCallback || ((f) => setTimeout(f, 1500));
    window.addEventListener('load', () => idle(() => bgs.forEach((_, i) => { if (i) ready(i); })));

    /* ---------- Dots ---------- */
    function setDot(i) {
        dots.forEach((d, k) => {
            const on = k === i;
            d.classList.toggle('w-7', on);
            d.classList.toggle('bg-construction', on);
            d.classList.toggle('w-2', !on);
            d.classList.toggle('bg-steel/30', !on);
            d.setAttribute('aria-current', String(on));
        });
    }
    dots.forEach((d) => d.addEventListener('click', () => show(parseInt(d.dataset.slide, 10))));

    /* ---------- Motor de transiciones (una al azar en cada cambio) ---------- */
    const rnd  = (a, b) => a + Math.random() * (b - a);
    const EASE = 'cubic-bezier(.77,0,.18,1)';
    const go   = (el, kf, dur, delay = 0, easing = EASE) => el.animate(kf, { duration: dur, delay, easing, fill: 'both' });

    function tiles(to, cols, rows) {
        const W = hero.clientWidth, H = hero.clientHeight, tw = W / cols, th = H / rows;
        const img = imgOf(to);
        fxBox.style.setProperty('--img', `url("${img.currentSrc || img.src}")`);
        const out = [];
        for (let r = 0; r < rows; r++) for (let c = 0; c < cols; c++) {
            const t = document.createElement('div');
            t.className = 'hs-tile';
            t.style.cssText = `left:${c * tw}px;top:${r * th}px;width:${tw + 1}px;height:${th + 1}px`;
            const n = document.createElement('div');
            n.className = 'hs-tile-in';
            n.style.cssText = `width:${W}px;height:${H}px;left:${-c * tw}px;top:${-r * th}px`;
            if (!reduce) n.animate(kbFrames(lastKB), { duration: KB_MS, easing: 'linear', fill: 'both' });
            t.appendChild(n);
            fxBox.appendChild(t);
            out.push({ el: t, c, r });
        }
        return out;
    }

    const FX = [
        // fundido
        (to) => tiles(to, 1, 1).map((t) => go(t.el, [{ opacity: 0 }, { opacity: 1 }], 1200, 0, 'ease')),
        // deslizamiento horizontal
        (to, prev) => [
            ...tiles(to, 1, 1).map((t) => go(t.el, [{ transform: 'translateX(100%)' }, { transform: 'none' }], 1300)),
            bgs[prev].animate([{ transform: 'none' }, { transform: 'translateX(-25%)' }], { duration: 1300, easing: EASE }),
        ],
        // deslizamiento vertical
        (to, prev) => [
            ...tiles(to, 1, 1).map((t) => go(t.el, [{ transform: 'translateY(100%)' }, { transform: 'none' }], 1300)),
            bgs[prev].animate([{ transform: 'none' }, { transform: 'translateY(-25%)' }], { duration: 1300, easing: EASE }),
        ],
        // mosaico con fundido aleatorio
        (to) => tiles(to, 10, 5).map((t) => go(t.el, [{ opacity: 0 }, { opacity: 1 }], 600, rnd(0, 800), 'ease')),
        // mosaico que crece en diagonal
        (to) => tiles(to, 10, 5).map((t) => go(t.el, [{ opacity: 0, transform: 'scale(0)' }, { opacity: 1, transform: 'none' }], 600, (t.c + t.r) * 70)),
        // filas que entran alternando izquierda/derecha
        (to) => tiles(to, 1, 6).map((t) => go(t.el, [{ transform: `translateX(${t.r % 2 ? '' : '-'}100%)` }, { transform: 'none' }], 800, t.r * 110)),
        // columnas que entran alternando arriba/abajo
        (to) => tiles(to, 8, 1).map((t) => go(t.el, [{ transform: `translateY(${t.c % 2 ? '' : '-'}100%)` }, { transform: 'none' }], 800, t.c * 100)),
        // mosaico que gira
        (to) => tiles(to, 6, 3).map((t) => go(t.el, [
            { opacity: 0, transform: 'perspective(800px) rotateY(90deg)' },
            { opacity: 1, transform: 'perspective(800px) rotateY(0)' },
        ], 700, rnd(0, 700))),
    ];

    /* ---------- Capas y Ken Burns ---------- */
    const KB_MS = 9000;
    let lastKB = Math.random() < 0.5;

    const kbFrames = (zoomIn) => zoomIn
        ? [{ transform: 'scale(1)' },    { transform: 'scale(1.25)' }]
        : [{ transform: 'scale(1.25)' }, { transform: 'scale(1)' }];

    function startKB(i) {
        bgs[i].classList.remove('is-kb-in', 'is-kb-out');
        if (reduce) return;
        void bgs[i].offsetWidth;
        lastKB = Math.random() < 0.7 ? !lastKB : lastKB;   // 70 % alterna, 30 % repite
        bgs[i].classList.add(lastKB ? 'is-kb-in' : 'is-kb-out');
    }
    const outTimers = [];

    function layersIn(i) {
        clearTimeout(outTimers[i]);
        slides[i].classList.remove('is-leaving');
        void slides[i].offsetWidth;
        slides[i].classList.add('is-active');
        slides[i].removeAttribute('aria-hidden');
    }
    function layersOut(i) {
        clearTimeout(outTimers[i]);
        slides[i].classList.remove('is-active');
        slides[i].classList.add('is-leaving');
        slides[i].setAttribute('aria-hidden', 'true');
        outTimers[i] = setTimeout(() => slides[i].classList.remove('is-leaving'), OUT_TIME + 100);
    }

    function show(i) {
        i = (i + slides.length) % slides.length;
        if (busy || i === cur) return;
        busy = true;
        clearTimeout(timer);
        ready(i).then(() => run(i));
    }

    function run(i) {
        const prev = cur;
        setDot(i);
        layersOut(prev);
        startKB(i);

        let pick;
        do { pick = Math.floor(Math.random() * FX.length); } while (pick === lastFx && FX.length > 1);
        lastFx = pick;

        const anims = reduce ? FX[0](i, prev) : FX[pick](i, prev);
        const total = reduce ? 1200 : 1500;
        setTimeout(() => layersIn(i), Math.max(0, total - TIMESHIFT));

        let done = false;
        const finish = () => {
            if (done) return;
            done = true;
            bgs[prev].classList.remove('is-current', 'is-kb-in', 'is-kb-out');
            bgs[i].classList.add('is-current');
            fxBox.innerHTML = '';
            cur = i;
            busy = false;
            schedule();
        };

        Promise.all(anims.map((a) => a.finished)).catch(() => {}).then(finish);
        setTimeout(finish, total + 2500);   // red de seguridad: nunca se queda en busy
    }

    /* ---------- Autoplay: solo si se ve, la pestaña está activa y no hay "reducir movimiento" ---------- */
    function schedule() {
        clearTimeout(timer);
        if (reduce || !inView || document.hidden) return;
        timer = setTimeout(() => show(cur + 1), DELAY);
    }

    new IntersectionObserver(([e]) => {
        inView = e.isIntersecting;
        hero.classList.toggle('is-offscreen', !inView);
        if (inView && !busy) schedule(); else clearTimeout(timer);
    }).observe(hero);

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) clearTimeout(timer); else if (!busy) schedule();
    });

    /* ---------- Arranque: el HTML ya trae la 1.ª imagen y el 1.er texto visibles ---------- */
    startKB(0);
    schedule();
}