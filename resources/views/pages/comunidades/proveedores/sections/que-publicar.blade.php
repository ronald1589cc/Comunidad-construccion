@php
    $publicaciones = [
        ['icon' => 'box',         'text' => 'Solicitudes de cotización para materiales'],
        ['icon' => 'map-pin',     'text' => 'Búsqueda de proveedores regionales'],
        ['icon' => 'truck',       'text' => 'Alquiler de maquinaria y equipos'],
        ['icon' => 'wrench',      'text' => 'Servicios especializados'],
        ['icon' => 'hard-hat',    'text' => 'Subcontratistas por partida'],
        ['icon' => 'file-text',   'text' => 'Cotizaciones para presupuestos y licitaciones'],
        ['icon' => 'navigation',  'text' => 'Transporte, logística e instalación'],
        ['icon' => 'building-2',  'text' => 'Proveedores para ejecución de obra'],
    ];
@endphp

<section id="que-publicar" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="que-publicar-title">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="megaphone" class="w-4 h-4" aria-hidden="true"></i>
                Publicaciones
            </span>
            <h2 id="que-publicar-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                Qué puedes publicar o encontrar <span class="text-construction">dentro de la comunidad</span>
            </h2>
            <p class="text-sm md:text-base text-carbon/80 font-sans max-w-2xl mx-auto mt-3 leading-relaxed">
                Publica requerimientos concretos o identifica oportunidades relacionadas con abastecimiento, cotizaciones y ejecución de proyectos de construcción.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 sm:gap-4 mb-6">
            @foreach ($publicaciones as $pub)
                <div class="relative px-3.5 py-4 metric-card-interactive slide-card-left flex flex-col items-center justify-center text-center min-h-28">
                    <span class="blueprint-corner" aria-hidden="true"></span>

                    <div class="icon-box w-9 h-9 rounded-lg bg-construction/10 border border-construction/30 flex items-center justify-center mb-2.5 shrink-0">
                        <i data-lucide="{{ $pub['icon'] }}" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                    </div>

                    <span class="text-xs sm:text-sm font-medium text-steel font-sans leading-snug">
                        {{ $pub['text'] }}
                    </span>
                </div>
            @endforeach
        </div>

        <p class="text-xs text-center text-carbon/60 font-sans max-w-2xl mx-auto">
            Sujeto a disponibilidad, interés y evaluación independiente de los miembros.
        </p>
    </div>
</section>
