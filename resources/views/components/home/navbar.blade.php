<nav class="nav-fixed border-b border-transparent" aria-label="Navegación principal">
    <div class="max-w-6xl lg:max-w-[1400px] mx-auto flex items-center justify-between px-4 lg:px-8 py-3 gap-2 lg:gap-10 font-sans">
        <a href="{{ route('home') }}" class="shrink-0 flex items-center">
            <img class="nav-logo shrink-0" width="160" height="80" loading="eager" fetchpriority="high" alt="Logo de Comunidad de la Construcción AI" src="{{ asset('img/logo.webp') }}">
        </a>
        
        <div class="hidden min-[1080px]:flex items-center gap-6 lg:gap-8 text-base lg:text-[15px] font-medium">
            <div class="relative group">
                <button class="text-steel hover:text-construction transition flex items-center gap-1 cursor-pointer font-medium" aria-haspopup="true" aria-expanded="false">
                    Comunidades 
                    <i data-lucide="chevron-down" class="w-4 h-4 text-construction"></i>
                </button>
                <div class="absolute left-0 mt-0 w-64 bg-white border border-concrete rounded-lg shadow-xl opacity-0 invisible -translate-y-1 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 group-focus-within:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 transition-all duration-200 z-50">
                    <a href="{{ route('comunidades.consorcios') }}" class="block px-4 py-3 text-sm text-steel hover:text-construction hover:bg-concrete/50 transition first:rounded-t-lg">
                        Consorcios para Licitaciones
                    </a>
                    <a href="{{ route('comunidades.plantel-profesional') }}" class="block px-4 py-3 text-sm text-steel hover:text-construction hover:bg-concrete/50 transition">
                        Plantel Profesional Técnico
                    </a>
                    <a href="{{ route('comunidades.proveedores') }}" class="block px-4 py-3 text-sm text-steel hover:text-construction hover:bg-concrete/50 transition last:rounded-b-lg">
                        Proveedores: Materiales, Bienes, Servicios y Subcontratos
                    </a>
                </div>
            </div>
            <a href="{{ request()->routeIs('home') ? '#resultados' : route('home') . '#resultados' }}" class="nav-link text-steel hover:text-construction transition">Resultados</a>
            <a href="{{ request()->routeIs('home') ? '#como-funciona' : route('home') . '#como-funciona' }}" class="nav-link text-steel hover:text-construction transition">Cómo funciona</a>
            <a href="{{ request()->routeIs('home') ? '#seguridad' : route('home') . '#seguridad' }}" class="nav-link text-steel hover:text-construction transition">Seguridad</a>
            <a href="{{ request()->routeIs('home') ? '#faq' : route('home') . '#faq' }}" class="nav-link text-steel hover:text-construction transition">FAQ</a>
            <a href="{{ request()->routeIs('home') ? '#contacto' : route('home') . '#contacto' }}" class="nav-link text-steel hover:text-construction transition">Contacto</a>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            <x-button href="https://chat.whatsapp.com/EVJFNZq7CCyDy49xfEOVyS" target="_blank" rel="noopener noreferrer" size="sm" class="group inline-flex items-center gap-1.5 min-[1280px]:gap-2 px-3 py-1.5 text-xs min-[1080px]:px-3.5 min-[1280px]:px-5 min-[1280px]:text-sm shrink-0">
                <svg viewBox="0 0 512 512" aria-hidden="true" focusable="false" class="w-4 h-4 sm:w-5 sm:h-5 min-[1280px]:w-6 min-[1280px]:h-6 shrink-0">
                    <path class="transition-colors group-hover:fill-[#4CAF50] group-hover:stroke-transparent" fill="#fff" stroke="#25D366" stroke-width="40" stroke-linejoin="round" d="M90 375A205 205 0 1 1 145 427L62 450Z"/>
                    <path class="transition-colors group-hover:fill-white" fill="#25D366" transform="translate(112 96) scale(12)" d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                </svg>
                <span class="hidden min-[1080px]:inline">Únete a nuestra comunidad</span>
                <span class="min-[1080px]:hidden">Únete</span>
            </x-button>

            <x-button id="mobile-menu-btn" variant="ghost" size="none" class="min-[1080px]:hidden p-2 text-steel hover:text-construction shrink-0" aria-label="Abrir menú de navegación" aria-expanded="false" aria-controls="mobile-menu">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </x-button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="min-[1080px]:hidden hidden border-t border-concrete bg-white shadow-xl font-sans max-h-[calc(100dvh-4.5rem)] overflow-y-auto">
        <div class="px-4 py-4 space-y-3">
            
            <div class="relative">
                <button type="button" id="mobile-communities-toggle" class="w-full text-left text-sm text-steel hover:text-construction transition py-2 flex items-center justify-between cursor-pointer">
                    Comunidades 
                    <i data-lucide="chevron-down" class="w-4 h-4 text-construction transition-transform duration-300"></i>
                </button>
                <div id="mobile-communities-submenu" class="hidden pl-4 space-y-2 mt-2 border-l border-concrete">
                    <a href="{{ route('comunidades.consorcios') }}" class="block w-full text-left text-sm text-steel hover:text-construction transition py-2">
                        Consorcios para Licitaciones
                    </a>
                    <a href="{{ route('comunidades.plantel-profesional') }}" class="block w-full text-left text-sm text-steel hover:text-construction transition py-2">
                        Plantel Profesional Técnico
                    </a>
                    <a href="{{ route('comunidades.proveedores') }}" class="block w-full text-left text-sm text-steel hover:text-construction transition py-2">
                        Proveedores: Materiales, Bienes, Servicios y Subcontratos
                    </a>
                </div>
            </div>
            
            <a href="{{ request()->routeIs('home') ? '#resultados' : route('home') . '#resultados' }}" class="block w-full text-left text-sm text-steel hover:text-construction transition py-2">Resultados</a>
            <a href="{{ request()->routeIs('home') ? '#como-funciona' : route('home') . '#como-funciona' }}" class="block w-full text-left text-sm text-steel hover:text-construction transition py-2">Cómo funciona</a>
            <a href="{{ request()->routeIs('home') ? '#seguridad' : route('home') . '#seguridad' }}" class="block w-full text-left text-sm text-steel hover:text-construction transition py-2">Seguridad</a>
            <a href="{{ request()->routeIs('home') ? '#faq' : route('home') . '#faq' }}" class="block w-full text-left text-sm text-steel hover:text-construction transition py-2">FAQ</a>
            <a href="{{ request()->routeIs('home') ? '#contacto' : route('home') . '#contacto' }}" class="block w-full text-left text-sm text-steel hover:text-construction transition py-2">Contacto</a>
        </div>
    </div>
</nav>