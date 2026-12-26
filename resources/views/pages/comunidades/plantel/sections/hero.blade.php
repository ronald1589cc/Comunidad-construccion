<!-- 1. HERO -->
<header class="plantel-hero relative w-full pt-24 sm:pt-32 lg:pt-36 pb-12 sm:pb-16 lg:pb-24 px-4 sm:px-6 overflow-hidden border-b border-concrete">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none select-none" aria-hidden="true">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('img/portada/portada-3.webp') }}');"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/95 via-white/88 to-white"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/85 to-white/75"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <!-- Columna izquierda: Titular y CTAs -->
        <div class="lg:col-span-7 text-center lg:text-left fade-up visible">
            <span data-template-id="hero-badge" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-construction/40 bg-white/95 backdrop-blur-sm text-construction text-xs font-semibold uppercase tracking-wider mb-6 font-sans shadow-xs">
                <i data-lucide="shield-check" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                COMUNIDAD VERIFICADA DE PROFESIONALES EN INGENIERÍA Y CONSTRUCCIÓN
            </span>

            <h1 data-template-id="hero-title" class="font-heading text-2xl sm:text-3xl md:text-4xl lg:text-[2.75rem] font-extrabold leading-[1.14] tracking-tight mb-6 text-steel">
                Conecta al instante empresas con profesionales titulados y verificados para <span class="text-construction">licitaciones, proyectos y obras.</span>
            </h1>

            <p data-template-id="hero-subtitle" class="text-base sm:text-lg max-w-2xl mx-auto lg:mx-0 leading-relaxed mb-8 text-carbon/85 font-sans font-medium">
                Comunidad que reúne constructoras, consultoras, reclutadores, ingenieros, arquitectos y profesionales titulados y colegiados para publicar requerimientos, completar equipos técnicos y acceder a oportunidades del sector.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 mb-4">
                <x-button href="https://wa.link/swivav" target="_blank" rel="noopener noreferrer" size="xl" data-template-id="hero-cta" data-cta-location="hero" class="w-full sm:w-auto">
                    Acceder gratis
                </x-button>
                <x-button href="https://chat.whatsapp.com/Chr0sJktKB35GyQPsgHxEf" target="_blank" rel="noopener noreferrer" variant="secondary" size="xl" data-template-id="hero-cta-secondary" data-cta-location="hero_secondary" class="w-full sm:w-auto bg-white/85 backdrop-blur-sm">
                    Explorar Comunidad
                </x-button>
            </div>

            <p data-template-id="hero-prof-line" class="text-xs sm:text-sm mt-3 text-carbon/80 font-sans">
                ¿Eres profesional? Registra tu experiencia para acceder a oportunidades profesionales y laborales.
            </p>
            <p data-template-id="hero-microcopy" class="text-xs mt-2 text-carbon/70 font-sans font-medium">
                Acceso gratuito · Sujeto a validación de identidad y perfil.
            </p>
        </div>

        <!-- Columna derecha: Ficha arquitectónica de perfiles -->
        <div class="lg:col-span-5 fade-up visible">
            <div class="plantel-hero-card p-5 sm:p-7 md:p-8 text-left text-white">
                <span class="blueprint-corner" aria-hidden="true"></span>

                <div class="flex items-center justify-between gap-3 pb-5 mb-5 border-b border-white/15">
                    <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-construction font-stats">
                        <span class="w-2 h-2 rounded-full bg-construction animate-pulse" aria-hidden="true"></span>
                        Plantel Técnico
                    </span>
                    <span class="text-xs text-white/60 font-mono">PERÚ · RED ACTIVA</span>
                </div>

                <p class="font-heading font-bold text-lg text-white mb-5 leading-snug">
                    Conecta talento técnico verificado según tu requerimiento:
                </p>

                <ul class="space-y-4 list-none p-0 m-0 mb-6">
                    <li class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-construction/20 border border-construction/40 flex items-center justify-center shrink-0">
                            <i data-lucide="hard-hat" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white leading-tight">Ingenieros y Arquitectos</p>
                            <p class="text-xs text-white/70 mt-0.5">Titulados, colegiados y con experiencia acreditada en obra.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-construction/20 border border-construction/40 flex items-center justify-center shrink-0">
                            <i data-lucide="building-2" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white leading-tight">Constructoras y Consultoras</p>
                            <p class="text-xs text-white/70 mt-0.5">Completa planteles técnicos para licitaciones y proyectos privados.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-construction/20 border border-construction/40 flex items-center justify-center shrink-0">
                            <i data-lucide="briefcase" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white leading-tight">Especialistas por Rubro</p>
                            <p class="text-xs text-white/70 mt-0.5">Residencia, supervisión, costos, SSOMA, calidad y gestión.</p>
                        </div>
                    </li>
                </ul>

                <div class="pt-4 border-t border-white/15 flex flex-wrap items-center justify-between gap-2 text-xs text-white/75">
                    <span><strong class="font-stats text-base text-construction">1,000+</strong> oportunidades</span>
                    <span><strong class="font-stats text-base text-construction">2,500+</strong> miembros</span>
                </div>
            </div>
        </div>
    </div>
</header>
