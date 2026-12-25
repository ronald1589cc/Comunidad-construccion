<section id="cta-final" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="consorcios-cierre-title">
    <!-- Encabezado general (único) -->
    <div class="text-center mb-8 md:mb-12 fade-up">
        <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
            <i data-lucide="user-plus" class="w-4 h-4" aria-hidden="true"></i>
            Acceso &amp; Soluciones
        </span>
        <h2 id="consorcios-cierre-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight">
            Consorcios &amp; OxI - <span class="text-construction">Solicitar acceso</span>
        </h2>
        <p class="mt-4 text-sm md:text-base text-carbon/80 font-sans leading-relaxed max-w-3xl mx-auto text-center">
            Conecta con socios verificados para competir en licitaciones públicas, privadas y Obras por Impuestos, con respaldo de herramientas complementarias.
        </p>
    </div>

    <div class="max-w-6xl mx-auto cd-viewport">
        <div class="cd-track flex flex-col gap-6">

        <!-- Banner 1: Solicitar Acceso (oscuro, imagen derecha en Trapecio Diagonal) -->
        <div id="solicitar-acceso" class="consorcios-access-card consorcios-banner slide-card-left">
            <span class="blueprint-corner" aria-hidden="true"></span>

            <div class="consorcios-banner-body">
                <div class="consorcios-banner-icon" aria-hidden="true">
                    <i data-lucide="user-plus" class="w-7 h-7"></i>
                </div>

                <div class="consorcios-banner-content">
                    <h2 id="solicitar-acceso-title" class="text-lg sm:text-xl md:text-2xl font-extrabold mb-3 text-white font-heading tracking-tight leading-tight max-w-md">
                        Solicita acceso a la comunidad de <span class="text-construction">Consorcios</span>
                    </h2>

                    <p class="text-xs md:text-sm mb-5 max-w-md text-white/80 font-sans leading-relaxed">
                        Revisaremos tu identidad y perfil empresarial antes de otorgar acceso.
                    </p>

                    <p id="intent-selected-display" class="text-xs md:text-sm text-construction font-semibold mb-4 hidden"></p>

                    <x-button href="https://wa.link/swivav" target="_blank" rel="noopener noreferrer" size="md" data-template-id="form-cta" data-cta-location="form">
                        Acceder gratis
                    </x-button>
                </div>
            </div>

            <div class="consorcios-banner-media consorcios-img-slot consorcios-shape-trapezoid" aria-hidden="true">
                {{-- Reemplazar por imagen propia de Consorcios - Solicitar Acceso --}}
                <img src="{{ asset('img/home/comunidad-ia-2.webp') }}" alt="Solicita acceso a la comunidad de Consorcios" loading="lazy">
            </div>
        </div>

        <!-- Banner 2: CTA Final (claro, invertido, imagen izquierda en Esquina Biselada) -->
        <div class="consorcios-final-card consorcios-banner consorcios-banner--reverse slide-card-left">
            <span class="blueprint-corner" aria-hidden="true"></span>

            <div class="consorcios-banner-media consorcios-img-slot consorcios-shape-bevel" aria-hidden="true">
                {{-- Reemplazar por imagen propia de Consorcios - CTA Final --}}
                <img src="{{ asset('img/home/comunidad-ia-3.webp') }}" alt="Licitaciones públicas, privadas y proyectos OxI" loading="lazy">
            </div>

            <div class="consorcios-banner-body">
                <div class="consorcios-banner-icon" aria-hidden="true">
                    <i data-lucide="briefcase" class="w-7 h-7"></i>
                </div>

                <div class="consorcios-banner-content">
                    <h2 id="consorcios-final-cta-title" data-template-id="final-cta-title" class="text-lg sm:text-xl md:text-2xl font-extrabold mb-3 text-steel font-heading tracking-tight leading-tight max-w-xl">
                        Tu próxima licitación puede requerir la <span class="text-construction">capacidad de más de una empresa.</span>
                    </h2>

                    <p data-template-id="final-cta-desc" class="text-xs md:text-sm mb-5 max-w-xl text-carbon/80 font-sans leading-relaxed">
                        Solicita acceso a una red verificada para encontrar aliados, evaluar consorcios y competir mejor en licitaciones públicas, privadas y proyectos OxI.
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <x-button href="https://wa.link/swivav" target="_blank" rel="noopener noreferrer" size="md" data-template-id="final-cta-btn" data-cta-location="final">
                            Acceder gratis
                        </x-button>

                        <p data-template-id="final-cta-micro" class="text-xs text-carbon/60 font-sans">
                            Acceso sujeto a validación de identidad y perfil empresarial.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Banner 3: Banco de la Construcción (claro, imagen derecha en Arco Lateral) -->
        <div id="banco" class="consorcios-banco-card consorcios-banner slide-card-left">
            <span class="blueprint-corner" aria-hidden="true"></span>

            <div class="consorcios-banner-body">
                <div class="consorcios-banner-icon" aria-hidden="true">
                    <i data-lucide="calculator" class="w-7 h-7"></i>
                </div>

                <div class="consorcios-banner-content">
                    <h2 id="bank-title" data-template-id="bank-title" class="font-heading text-lg sm:text-xl md:text-2xl font-extrabold text-steel mb-3 leading-tight">
                        Solución complementaria: <span class="text-construction">Banco de la Construcción</span>
                    </h2>

                    <p data-template-id="bank-desc" class="text-xs md:text-sm text-carbon/80 font-sans leading-relaxed mb-6 max-w-xl">
                        Además de conectar con aliados, estamos desarrollando herramientas para ayudar a empresas a preparar presupuestos, APUs y cotizaciones de forma más rápida y económica.
                    </p>

                    <x-button href="https://bancodelaconstruccion.com/" target="_blank" rel="noopener noreferrer" variant="secondary" size="md" data-template-id="bank-cta" id="bank-cta-link">
                        Conocer Banco de la Construcción &rarr;
                    </x-button>
                </div>
            </div>

            <div class="consorcios-banner-media consorcios-img-slot consorcios-shape-semicircle" aria-hidden="true">
                {{-- Reemplazar por imagen propia de Consorcios - Banco de la Construcción --}}
                <img src="{{ asset('img/home/comunidad-ia-1.webp') }}" alt="Banco de la Construcción" loading="lazy">
            </div>
        </div>

        </div>
    </div>
</section>
