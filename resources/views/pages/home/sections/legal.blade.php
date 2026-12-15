<section id="legal" class="w-full py-20 md:py-24 px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="legal-title">
    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] gap-10 lg:gap-12 items-center">

        <!-- Encabezado + ilustración -->
        <div class="min-w-0 lg:order-2">
            <div class="text-center lg:text-left fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                    <i data-lucide="scale" class="w-4 h-4" aria-hidden="true"></i>    
                    Legal
                </span>
                <h2 id="legal-title" class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-steel font-heading tracking-tight leading-[1.08]">
                    Privacidad, <span class="block text-construction">términos y normas</span>
                </h2>
                <p class="mt-4 text-sm md:text-base text-carbon/80 font-sans leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Consulta nuestras políticas, términos de uso y normas comunitarias para entender cómo protegemos y gestionamos nuestra comunidad.
                </p>
            </div>

            <div class="legal-visual hidden lg:block mt-8 fade-up" aria-hidden="true">
                <div class="legal-image-wrap w-full max-w-md mx-auto">
                    <img
                        src="{{ asset('img/home/legal.webp') }}"
                        alt=""
                        class="clipped legal-image"
                        loading="lazy"
                    >
                    <!-- Sombra inferior (la elipse original) -->
                    <svg viewBox="0 0 520 28" xmlns="http://www.w3.org/2000/svg" focusable="false" class="legal-shadow">
                        <ellipse cx="260" cy="14" rx="190" ry="14" fill="#263D50" opacity=".18"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Fichas -->
        <div data-legal-grid class="grid grid-cols-1 gap-5 min-w-0 lg:order-1">
            <article id="privacidad" class="legal-card slide-card-left p-6 md:p-7 overflow-hidden">
                <span class="blueprint-corner" aria-hidden="true"></span>
                <div class="legal-icon">
                    <i data-lucide="lock" aria-hidden="true"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-bold text-lg md:text-xl font-heading mb-3 text-steel">Política de privacidad</h3>
                    <p class="text-sm text-carbon/80 font-sans wrap-break-word leading-relaxed">
                        Usamos los datos enviados únicamente para evaluar solicitudes, comunicarnos con los postulantes y administrar la comunidad. No vendemos información personal. Puedes solicitar acceso, rectificación o eliminación escribiendo a
                        <a class="underline text-steel hover:text-construction transition-colors break-all" href="mailto:comunidad@bancodelaconstruccion.com">comunidad@bancodelaconstruccion.com</a>.
                    </p>
                </div>
            </article>

            <article id="terminos" class="legal-card slide-card-left p-6 md:p-7 overflow-hidden">
                <span class="blueprint-corner" aria-hidden="true"></span>
                <div class="legal-icon">
                    <i data-lucide="file-text" aria-hidden="true"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-bold text-lg md:text-xl font-heading mb-3 text-steel">Términos de uso</h3>
                    <p class="text-sm text-carbon/80 font-sans leading-relaxed">
                        La comunidad facilita conexiones y oportunidades, pero no garantiza contratos, empleos, adjudicaciones ni resultados. Cada usuario debe evaluar de forma independiente a terceros antes de celebrar acuerdos.
                    </p>
                </div>
            </article>

            <article id="normas" class="legal-card slide-card-left p-6 md:p-7 overflow-hidden">
                <span class="blueprint-corner" aria-hidden="true"></span>
                <div class="legal-icon">
                    <i data-lucide="users" aria-hidden="true"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-bold text-lg md:text-xl font-heading mb-3 text-steel">Normas de la comunidad</h3>
                    <p class="text-sm text-carbon/80 font-sans leading-relaxed">
                        No se permite spam, suplantación de identidad, información engañosa, discriminación ni uso indebido de datos. Las publicaciones deben ser relevantes y respetuosas. Podemos retirar contenido o acceso ante incumplimientos.
                    </p>
                </div>
            </article>
        </div>
    </div>
</section>