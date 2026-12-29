<!-- 1. HERO -->
<header class="proveedores-hero relative w-full pt-24 sm:pt-32 lg:pt-36 pb-12 sm:pb-16 lg:pb-24 px-4 sm:px-6 overflow-hidden border-b border-concrete">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none select-none" aria-hidden="true">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('img/portada/portada-4.webp') }}');"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/95 via-white/88 to-white"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/85 to-white/75"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <!-- Columna izquierda: Titular y CTAs -->
        <div class="lg:col-span-7 text-center lg:text-left fade-up visible">
            <span data-template-id="hero-badge" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-construction/40 bg-white/95 backdrop-blur-sm text-construction text-xs font-semibold uppercase tracking-wider mb-6 font-sans shadow-xs">
                <i data-lucide="shield-check" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                COMUNIDAD B2B DE COMPRAS Y ABASTECIMIENTO PARA CONSTRUCCIÓN
            </span>

            <h1 data-template-id="hero-title" class="font-heading text-2xl sm:text-3xl md:text-4xl lg:text-[2.75rem] font-extrabold leading-[1.14] tracking-tight mb-6 text-steel">
                Conecta empresas constructoras y consultoras con <span class="text-construction">proveedores y subcontratistas verificados.</span>
            </h1>

            <p data-template-id="hero-subtitle" class="text-base sm:text-lg max-w-2xl mx-auto lg:mx-0 leading-relaxed mb-8 text-carbon/85 font-sans font-medium">
                Comunidad que reúne contratistas, consultoras, proveedores y subcontratistas para publicar requerimientos, cotizar materiales y servicios, y explorar oportunidades comerciales del sector.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 mb-4">
                <x-button href="https://chat.whatsapp.com/EVJFNZq7CCyDy49xfEOVyS" target="_blank" rel="noopener noreferrer" size="xl" data-template-id="hero-cta-primary" class="w-full sm:w-auto">
                    Acceder gratis
                </x-button>
                <x-button href="#intent-selector" variant="secondary" size="xl" data-template-id="hero-cta-secondary" class="w-full sm:w-auto bg-white/85 backdrop-blur-sm">
                    Explorar comunidad
                </x-button>
            </div>

            <p data-template-id="hero-microcopy" class="text-xs mt-3 text-carbon/70 font-sans font-medium">
                Acceso gratuito · Comunidad B2B especializada · Sujeto a validación empresarial
            </p>
            <p data-template-id="hero-legal-note" class="text-xs mt-1.5 max-w-2xl mx-auto lg:mx-0 text-carbon/60 font-sans">
                La comunidad facilita conexiones. No garantiza cotizaciones, compras, ventas, crédito, contratos ni adjudicaciones.
            </p>
        </div>

        <!-- Columna derecha: Ficha arquitectónica de abastecimiento -->
        <div class="lg:col-span-5 fade-up visible">
            <div class="proveedores-hero-card p-5 sm:p-7 md:p-8 text-left text-white">
                <span class="blueprint-corner" aria-hidden="true"></span>

                <div class="flex items-center justify-between gap-3 pb-5 mb-5 border-b border-white/15">
                    <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-construction font-stats">
                        <span class="w-2 h-2 rounded-full bg-construction animate-pulse" aria-hidden="true"></span>
                        Proveedores &amp; Subcontratos
                    </span>
                    <span class="text-xs text-white/60 font-mono">PERÚ · RED B2B</span>
                </div>

                <p class="font-heading font-bold text-lg text-white mb-5 leading-snug">
                    Cotiza y abastece tus obras con aliados verificados:
                </p>

                <ul class="space-y-4 list-none p-0 m-0 mb-6">
                    <li class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-construction/20 border border-construction/40 flex items-center justify-center shrink-0">
                            <i data-lucide="box" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white leading-tight">Materiales y Suministros</p>
                            <p class="text-xs text-white/70 mt-0.5">Cemento, acero, tuberías, acabados, EPP y equipos de obra.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-construction/20 border border-construction/40 flex items-center justify-center shrink-0">
                            <i data-lucide="truck" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white leading-tight">Maquinaria y Logística</p>
                            <p class="text-xs text-white/70 mt-0.5">Alquiler de equipos, transporte pesado y cobertura regional.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-construction/20 border border-construction/40 flex items-center justify-center shrink-0">
                            <i data-lucide="hard-hat" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white leading-tight">Subcontratos Especializados</p>
                            <p class="text-xs text-white/70 mt-0.5">Partidas técnicas, movimiento de tierras e instalaciones.</p>
                        </div>
                    </li>
                </ul>

                <div class="pt-4 border-t border-white/15 flex flex-wrap items-center justify-between gap-2 text-xs text-white/75">
                    <span><strong class="font-stats text-base text-construction">US$55M+</strong> en adjudicaciones</span>
                    <span><strong class="font-stats text-base text-construction">2,500+</strong> miembros</span>
                </div>
            </div>
        </div>
    </div>
</header>
