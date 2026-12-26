@php
    $necesidades = [
        ['icon' => 'graduation-cap', 'text' => 'Profesionales titulados con colegiatura y habilitación vigente'],
        ['icon' => 'award',          'text' => 'Experiencia general y específica en proyectos similares'],
        ['icon' => 'briefcase',      'text' => 'Disponibilidad inmediata y ubicación regional requerida'],
        ['icon' => 'map-pin',        'text' => 'Especialistas para ejecución, supervisión o consultoría'],
    ];

    $especialidades = [
        'Ingeniería civil y estructuras',
        'Arquitectura',
        'Residencia y supervisión',
        'Costos, presupuestos y programación',
        'Seguridad, salud y medio ambiente',
        'Calidad',
        'Obras viales',
        'Saneamiento e hidráulica',
        'Electricidad y mecánica',
        'Geotecnia',
        'Gestión de proyectos',
    ];
@endphp

<section id="empresas" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="empresas-title">
    <div class="max-w-6xl mx-auto">
        <!-- Cabecera + Contenedor Arco Arquitectónico -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center mb-10 md:mb-12">
            <div class="lg:col-span-7 text-center lg:text-left fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                    <i data-lucide="building-2" class="w-4 h-4" aria-hidden="true"></i>
                    Para Empresas
                </span>
                <h2 id="empresas-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight mb-6">
                    Completar un plantel profesional técnico puede definir si una empresa <span class="text-construction">participa o no en una licitación.</span>
                </h2>

                <blockquote class="plantel-quote p-5 md:p-6 text-left">
                    <p class="text-sm md:text-base font-semibold text-steel font-heading leading-relaxed">
                        La comunidad permite publicar un requerimiento y recibir respuestas directas de profesionales interesados.
                    </p>
                </blockquote>
            </div>

            <div class="lg:col-span-5 fade-up">
                <div class="plantel-img-slot plantel-shape-arch slide-card-left w-full max-w-sm mx-auto h-52 sm:h-64 md:h-72">
                    <img src="{{ asset('img/home/comunidades-2.webp') }}" alt="Empresas seleccionando plantel técnico" loading="lazy">
                </div>
            </div>
        </div>

        <!-- 4 Requerimientos Clave -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-10 text-left">
            @foreach ($necesidades as $n)
                <div class="relative p-5 metric-card-interactive slide-card-left flex items-start gap-4">
                    <span class="blueprint-corner" aria-hidden="true"></span>

                    <div class="icon-box w-10 h-10 rounded-lg bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $n['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                    </div>

                    <span class="text-sm font-medium text-steel font-sans leading-snug">
                        {{ $n['text'] }}
                    </span>
                </div>
            @endforeach
        </div>

        <!-- Áreas y especialidades -->
        <div class="max-w-4xl mx-auto text-center fade-up">
            <h3 class="font-heading font-bold text-lg text-steel mb-4">
                Áreas y especialidades
            </h3>
            <div class="flex flex-wrap justify-center gap-2 mb-4">
                @foreach ($especialidades as $esp)
                    <span class="spec-badge px-3.5 py-1.5 border border-concrete bg-white text-xs font-medium text-carbon/85 rounded-full shadow-2xs">
                        {{ $esp }}
                    </span>
                @endforeach
            </div>
            <p class="text-xs text-carbon/60 font-sans">
                La disponibilidad de perfiles depende de los miembros activos y de las respuestas recibidas.
            </p>
        </div>
    </div>
</section>
