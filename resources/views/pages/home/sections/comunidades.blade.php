<section id="comunidades" class="w-full py-12 md:py-24 px-5 md:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="comunidades-title">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] gap-8 lg:gap-14 items-center">

        <!-- Encabezado (a la derecha en escritorio) -->
        <div class="text-center lg:order-2 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-4 md:mb-5 shadow-2xs">
                <i data-lucide="users" class="w-4 h-4" aria-hidden="true"></i>
                Comunidades
            </span>
            <h2 id="comunidades-title" class="text-2xl sm:text-4xl md:text-5xl font-extrabold mb-3 md:mb-5 text-steel font-heading tracking-tight leading-[1.1]">
                <span class="block">Un ecosistema.</span>
                <span class="block text-construction">Tres comunidades</span>
                <span class="block">especializadas.</span>
            </h2>
            <p class="hidden md:block text-sm md:text-base text-carbon/80 font-sans max-w-md mx-auto leading-relaxed">
                Selecciona la comunidad que corresponde a tu necesidad o perfil profesional. Conecta directamente con constructoras, consultoras, especialistas técnicos y proveedores verificados en todo el Perú.
            </p>
        </div>

        <div class="min-w-0 lg:order-1">
            <!-- Fichas reversibles (a la izquierda en escritorio) -->
            <div id="comunidades-grid" data-resultados-grid class="grid sm:grid-cols-3 gap-5 pt-2">

                <!-- Comunidad 1 -->
                <div class="com-card slide-card-left">
                    <div class="com-inner">
                        <!-- Frente -->
                        <div class="com-face com-front metric-card-interactive relative p-6 flex flex-col items-center justify-center text-center">
                            <span class="blueprint-corner" aria-hidden="true"></span>
                            <span class="com-line" aria-hidden="true"></span>

                            <div class="icon-box com-icon mb-5">
                                <i data-lucide="users" class="w-7 h-7"></i>
                            </div>
                            <a href="{{ route('comunidades.consorcios') }}">
                                <h3 class="font-bold text-lg text-steel mb-5 font-heading leading-snug">
                                    Consorcios para Licitaciones &amp; Obras por Impuestos
                                </h3>
                            </a>
                            <p class="com-stat text-sm font-semibold whitespace-pre-line leading-relaxed">
                                <span class="font-stats font-bold text-lg mr-1.5 tabular-nums" data-count="55" data-prefix="US$" data-suffix="M+">US$55M+</span> en licitaciones ganadas por empresas miembros
                            </p>
                        </div>

                        <!-- Reverso -->
                        <div class="com-face com-back metric-card-interactive relative p-6 flex flex-col text-center">
                            <span class="blueprint-corner" aria-hidden="true"></span>
                            <span class="com-line" aria-hidden="true"></span>

                            <div class="com-bg" aria-hidden="true">
                                <img src="{{ asset('img/home/comunidades-1.webp') }}" alt="" loading="lazy" decoding="async">
                            </div>

                            <p class="text-sm mb-6 flex-1 flex items-center text-carbon/80 font-sans leading-relaxed">
                                Encuentra contratistas ejecutores, consultoras, inversionistas y socios estratégicos para formar consorcios y participar en licitaciones públicas, privadas y proyectos de OxI.
                            </p>
                            <div class="card-action mt-auto">
                                <x-button href="https://chat.whatsapp.com/EVJFNZq7CCyDy49xfEOVyS" target="_blank" rel="noopener noreferrer" fullWidth>
                                    Solicitar acceso a Consorcios
                                </x-button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Comunidad 2 -->
                <div class="com-card slide-card-left">
                    <div class="com-inner">
                        <!-- Frente -->
                        <div class="com-face com-front metric-card-interactive relative p-6 flex flex-col items-center justify-center text-center">
                            <span class="blueprint-corner" aria-hidden="true"></span>
                            <span class="com-line" aria-hidden="true"></span>

                            <div class="icon-box com-icon mb-5">
                                <i data-lucide="user-check" class="w-7 h-7"></i>
                            </div>
                            <a href="{{ route('comunidades.plantel-profesional') }}">
                                <h3 class="font-bold text-lg text-steel mb-5 font-heading leading-snug">
                                    Plantel Profesional Técnico
                                </h3>
                            </a>
                            <p class="com-stat text-xs font-semibold whitespace-pre-line leading-relaxed font-sans flex flex-col">
                                <span><span class="font-stats font-bold text-sm tabular-nums" data-count="1200" data-suffix="+">1,200+</span> miembros</span>
                                <span><span class="font-stats font-bold text-sm tabular-nums" data-count="1000" data-suffix="+">1,000+</span> oportunidades</span>
                                <span><span class="font-stats font-bold text-sm tabular-nums" data-count="100" data-suffix="+">100+</span> profesionales conectados</span>
                            </p>
                        </div>

                        <!-- Reverso -->
                        <div class="com-face com-back metric-card-interactive relative p-6 flex flex-col text-center">
                            <span class="blueprint-corner" aria-hidden="true"></span>
                            <span class="com-line" aria-hidden="true"></span>

                            <div class="com-bg" aria-hidden="true">
                                <img src="{{ asset('img/home/comunidades-2.webp') }}" alt="" loading="lazy" decoding="async">
                            </div>

                            <p class="text-sm mb-6 flex-1 flex items-center text-carbon/80 font-sans leading-relaxed">
                                Conecta contratistas, reclutadores, ingenieros, arquitectos y especialistas (titulados y colegiados) para completar planteles técnicos y acceder a oportunidades laborales.
                            </p>
                            <div class="card-action mt-auto">
                                <x-button href="https://chat.whatsapp.com/EVJFNZq7CCyDy49xfEOVyS" target="_blank" rel="noopener noreferrer" fullWidth>
                                    Solicitar acceso a Plantel Profesional
                                </x-button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Comunidad 3 -->
                <div class="com-card slide-card-left">
                    <div class="com-inner">
                        <!-- Frente -->
                        <div class="com-face com-front metric-card-interactive relative p-6 flex flex-col items-center justify-center text-center">
                            <span class="blueprint-corner" aria-hidden="true"></span>
                            <span class="com-line" aria-hidden="true"></span>

                            <div class="icon-box com-icon mb-5">
                                <i data-lucide="package" class="w-7 h-7"></i>
                            </div>
                            <a href="{{ route('comunidades.proveedores') }}">
                                <h3 class="font-bold text-lg text-steel mb-5 font-heading leading-snug">
                                    Proveedores: Materiales, Bienes, Servicios y Subcontratos
                                </h3>
                            </a>
                            <span class="com-badge inline-block px-3 py-1 rounded-full border text-xs font-semibold uppercase tracking-wider font-sans">
                                Comunidad en expansión
                            </span>
                        </div>

                        <!-- Reverso -->
                        <div class="com-face com-back metric-card-interactive relative p-6 flex flex-col text-center">
                            <span class="blueprint-corner" aria-hidden="true"></span>
                            <span class="com-line" aria-hidden="true"></span>

                            <div class="com-bg" aria-hidden="true">
                                <img src="{{ asset('img/home/comunidades-3.webp') }}" alt="" loading="lazy" decoding="async">
                            </div>

                            <p class="text-sm mb-6 flex-1 flex items-center text-carbon/80 font-sans leading-relaxed">
                                Conecta contratistas con proveedores de materiales y subcontratistas al instante para cotizar, abastecer y ejecutar proyectos de ingeniería y construcción.
                            </p>
                            <div class="card-action mt-auto">
                                <x-button href="https://chat.whatsapp.com/EVJFNZq7CCyDy49xfEOVyS" target="_blank" rel="noopener noreferrer" fullWidth>
                                    Solicitar acceso a Proveedores
                                </x-button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Flechas y puntos del slider (solo móvil) -->
            <div class="com-nav sm:hidden">
                <button type="button" class="com-arrow" data-com-prev aria-label="Comunidad anterior" aria-controls="comunidades-grid">
                    <i data-lucide="chevron-left" class="w-5 h-5" aria-hidden="true"></i>
                </button>

                <div class="com-dots" role="group" aria-label="Seleccionar comunidad">
                    <button type="button" data-com-dot aria-label="Ver Consorcios para Licitaciones"></button>
                    <button type="button" data-com-dot aria-label="Ver Plantel Profesional Técnico"></button>
                    <button type="button" data-com-dot aria-label="Ver Proveedores"></button>
                </div>

                <button type="button" class="com-arrow" data-com-next aria-label="Comunidad siguiente" aria-controls="comunidades-grid">
                    <i data-lucide="chevron-right" class="w-5 h-5" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
</section>