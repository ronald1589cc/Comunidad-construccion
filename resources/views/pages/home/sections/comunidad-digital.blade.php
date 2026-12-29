<section id="cta-final" class="w-full py-20 md:py-28 px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="comunidad-digital-title">
    <div class="text-center mb-6 md:mb-10 fade-up">
        <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
            <i data-lucide="sparkles" class="w-4 h-4" aria-hidden="true"></i>     
            IA - Comunidad
        </span>
        <h2 id="comunidad-digital-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight">
            IA en desarrollo - <span class="text-construction">Solicitar acceso</span>
        </h2>
        <p class="hidden lg:block mt-4 text-sm md:text-base text-carbon/80 font-sans leading-relaxed max-w-4xl mx-auto text-center">
            Conectamos empresas y profesionales de arquitectura, ingeniería y construcción en una comunidad inteligente, segura y orientada a generar oportunidades y grandes proyectos.
        </p>
    </div>

    <div class="cd-viewport">
    <div class="cd-track max-w-6xl mx-auto flex flex-col gap-6">

        <!-- Banner 1 -->
        <div id="ia" class="ia-card banner-card slide-card-left">
            <span class="blueprint-corner" aria-hidden="true"></span>

            <div class="banner-body">
                <div class="banner-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="4" width="16" height="16" rx="2"/>
                        <rect x="9" y="9" width="6" height="6"/>
                        <path d="M9 2v2M15 2v2M9 20v2M15 20v2M2 9h2M2 15h2M20 9h2M20 15h2"/>
                    </svg>
                </div>

                <div class="banner-content">
                    <h2 id="ia-title" class="text-lg sm:text-xl md:text-2xl font-extrabold mb-3 text-steel font-heading tracking-tight leading-tight">
                        Construyendo una comunidad <span class="text-construction">más inteligente</span>
                    </h2>

                    <p class="text-xs md:text-sm max-w-xl text-carbon/80 font-sans leading-relaxed">
                        Estamos desarrollando herramientas de datos e inteligencia artificial para mejorar el análisis de oportunidades, la organización de información y la conexión entre miembros compatibles.
                    </p>
                </div>
            </div>

            <div class="banner-media banner-media--right" aria-hidden="true">
                <img src="{{ asset('img/home/comunidad-ia-1.webp') }}" alt="" loading="lazy" onerror="this.style.display='none'">
            </div>
        </div>

        <!-- Banner 2 -->
        <div id="solicitar-acceso" class="access-card banner-card banner-card--reverse slide-card-left">
            <span class="blueprint-corner" aria-hidden="true"></span>

            <div class="banner-media banner-media--left" aria-hidden="true">
                <img src="{{ asset('img/home/comunidad-ia-2.webp') }}" alt="" loading="lazy" onerror="this.style.display='none'">
            </div>

            <div class="banner-body">
                <div class="banner-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>

                <div class="banner-content">
                    <h2 id="solicitar-acceso-title" class="text-lg sm:text-xl md:text-2xl font-extrabold mb-3 text-white font-heading tracking-tight leading-tight max-w-md">
                        Solicita tu acceso a la <span class="text-construction">comunidad adecuada</span>
                    </h2>

                    <p class="text-xs md:text-sm mb-6 max-w-md text-white/80 font-sans leading-relaxed">
                        Revisaremos tu identidad y relación profesional o empresarial antes de otorgar acceso.
                    </p>

                    <x-button href="https://chat.whatsapp.com/EVJFNZq7CCyDy49xfEOVyS" target="_blank" rel="noopener noreferrer" size="md">
                        Acceder gratis
                    </x-button>
                </div>
            </div>
        </div>

        <!-- Banner 3 -->
        <div class="cta-card banner-card slide-card-left">
            <span class="blueprint-corner" aria-hidden="true"></span>

            <div class="banner-body">
                <div class="banner-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                    </svg>
                </div>

                <div class="banner-content">
                    <h2 id="cta-final-title" class="text-lg sm:text-xl md:text-2xl font-extrabold font-heading mb-3 text-steel tracking-tight leading-tight">
                        Buenas conexiones para <span class="text-construction">grandes proyectos</span>
                    </h2>
                    <p class="text-xs md:text-sm mb-6 text-carbon/80 font-sans leading-relaxed max-w-xl">
                        Accede a una red verificada de empresas y profesionales en arquitectura, ingeniería y construcción
                    </p>

                    <x-button href="https://chat.whatsapp.com/EVJFNZq7CCyDy49xfEOVyS" target="_blank" rel="noopener noreferrer" size="md">
                        Acceder gratis
                    </x-button>
                </div>
            </div>

            <div class="banner-media banner-media--right" aria-hidden="true">
                <img src="{{ asset('img/home/comunidad-ia-3.webp') }}" alt="" loading="lazy" onerror="this.style.display='none'">
            </div>
        </div>
    </div>
    </div>
</section>