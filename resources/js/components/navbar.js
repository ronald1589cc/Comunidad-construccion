/**
 * ==========================================================================
 * COMPONENTS / NAVBAR.JS
 * Lógica y configuración del Navbar (corresponde a components/navbar.blade.php)
 * ==========================================================================
 */

export function initNavbar() {
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const navbar = document.querySelector('.nav-fixed');

    // 1. Cerrar menú móvil
    function resetMobileCommunities() {
        const toggle = document.getElementById('mobile-communities-toggle');
        const submenu = document.getElementById('mobile-communities-submenu');
        if (!toggle || !submenu) return;
        submenu.classList.add('hidden');
        const icon = toggle.querySelector('svg, i');
        if (icon) icon.style.transform = '';
    }
    function closeMobileMenu() {
        if (mobileMenu && mobileMenuBtn) {
            mobileMenu.classList.add('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', 'false');
            resetMobileCommunities(); // <- NUEVO
            if (navbar && window.scrollY <= 20) {
                navbar.classList.remove('nav-scrolled');
            }
        }
    }
    window.closeMobileMenu = closeMobileMenu;

    // 2. Alternar menú móvil
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
            if (isHidden) resetMobileCommunities(); // <- NUEVO
            if (navbar) {
                if (!isHidden) {
                    navbar.classList.add('nav-scrolled');
                } else if (window.scrollY <= 20) {
                    navbar.classList.remove('nav-scrolled');
                }
            }
        });
    }

    // 3. Submenú móvil de comunidades
    const mobileCommunitiesToggle = document.getElementById('mobile-communities-toggle');
    const mobileCommunitiesSubmenu = document.getElementById('mobile-communities-submenu');
    if (mobileCommunitiesToggle && mobileCommunitiesSubmenu) {
        mobileCommunitiesToggle.addEventListener('click', () => {
            const isHidden = mobileCommunitiesSubmenu.classList.toggle('hidden');
            const icon = mobileCommunitiesToggle.querySelector('svg, i');
            if (icon) {
                icon.style.transform = isHidden ? '' : 'rotate(180deg)';
            }
        });
    }

    // 4. Selector de comunidades en navbar (clic / tap)
    const communityDropdownBtn = document.getElementById('community-dropdown-btn') || document.querySelector('.community-dropdown-trigger');
    const communityDropdownMenu = document.getElementById('community-dropdown-menu') || document.querySelector('.community-dropdown-content');

    if (communityDropdownBtn && communityDropdownMenu) {
        communityDropdownBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = communityDropdownMenu.classList.toggle('hidden');
            communityDropdownBtn.setAttribute('aria-expanded', String(!isHidden));
        });

        document.addEventListener('click', (e) => {
            if (!communityDropdownBtn.contains(e.target) && !communityDropdownMenu.contains(e.target)) {
                communityDropdownMenu.classList.add('hidden');
                communityDropdownBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // 5. Cerrar menú móvil al hacer clic en enlaces
    if (mobileMenu) {
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });
    }

    // 5. Scroll: navbar transparente en la portada, fondo blanco al scrollear
    function handleNavbarScroll() {
        if (!navbar) return;
        const isMenuOpen = mobileMenu && !mobileMenu.classList.contains('hidden');
        if (window.scrollY > 20 || isMenuOpen) {
            navbar.classList.add('nav-scrolled');
        } else {
            navbar.classList.remove('nav-scrolled');
        }
    }

    let ticking = false;
    window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            handleNavbarScroll();
            ticking = false;
        });
    }, { passive: true });

    // Cerrar menú móvil al hacer clic fuera de él
    document.addEventListener('click', (e) => {
        if (!mobileMenu || !mobileMenuBtn) return;
        if (mobileMenu.classList.contains('hidden')) return;
        if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
            closeMobileMenu();
        }
    });

    // Cerrar con Escape y al pasar a escritorio
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeMobileMenu();
    });
    window.matchMedia('(min-width: 1080px)').addEventListener('change', (e) => {
        if (e.matches) closeMobileMenu();
    });

    // Logo: si ya estás en el inicio, sube suave sin recargar la página
    const logoLink = document.querySelector('.nav-logo')?.closest('a');
    if (logoLink) {
        logoLink.addEventListener('click', (e) => {
            const url = new URL(logoLink.href, window.location.origin);
            if (url.pathname === window.location.pathname) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                history.replaceState(null, '', url.pathname + url.search); // quita #hash si lo había
                closeMobileMenu();
            }
        });
    }

    handleNavbarScroll(); // Comprobar estado inicial
}
