@php
    $puntos = [
        'Material, servicio o subcontrato requerido',
        'Especificaciones principales',
        'Unidad y cantidad requerida',
        'Alcance del servicio',
        'Ubicación del proyecto',
        'Estado del proyecto: licitación, presupuesto, adjudicado o ejecución',
        'Fecha límite para cotizar',
        'Fecha requerida de entrega o ejecución',
        'Necesidad de transporte, instalación o garantía',
        'Condiciones comerciales relevantes',
        'Canal de contacto directo',
    ];
@endphp

<section id="estandar" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="estandar-title">
    <div class="max-w-5xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="clipboard-check" class="w-4 h-4" aria-hidden="true"></i>
                Estándar de Publicación
            </span>
            <h2 id="estandar-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight mb-3">
                Requerimientos claros generan <span class="text-construction">mejores respuestas.</span>
            </h2>
            <p class="text-sm md:text-base text-carbon/80 font-sans leading-relaxed">
                Para asegurar cotizaciones precisas y oportunas, incluye los datos clave de tu necesidad.
            </p>
        </div>

        <div class="relative p-5 sm:p-7 md:p-10 metric-card-interactive slide-card-left mb-6 text-left">
            <span class="blueprint-corner" aria-hidden="true"></span>

            <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 list-none p-0 m-0">
                @foreach ($puntos as $pt)
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 text-construction shrink-0 mt-0.5" aria-hidden="true"></i>
                        <span class="text-xs sm:text-sm text-carbon/85 font-sans leading-relaxed">
                            {{ $pt }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>

        <p class="text-xs text-center text-carbon/60 font-sans max-w-2xl mx-auto leading-relaxed">
            Los requerimientos incompletos, engañosos o sin relación con construcción pueden ser observados o retirados por la moderación.
        </p>
    </div>
</section>
