@php
    $publicaciones = [
        ['icon' => 'search',      'text' => 'Búsqueda de socio para licitación pública'],
        ['icon' => 'building-2',  'text' => 'Empresas con experiencia específica'],
        ['icon' => 'file-search', 'text' => 'Consultoras para expedientes, supervisión o estudios'],
        ['icon' => 'hard-hat',    'text' => 'Ejecutores para Obras por Impuestos'],
        ['icon' => 'coins',       'text' => 'Empresas financiadoras o inversionistas'],
        ['icon' => 'user',        'text' => 'Profesionales clave para plantel técnico'],
        ['icon' => 'truck',       'text' => 'Proveedores y subcontratistas'],
        ['icon' => 'handshake',   'text' => 'Alianzas para proyectos públicos, privados u OxI'],
    ];

    $modalidades = [
        ['num' => '01', 'title' => 'Licitación Pública (SEACE)', 'desc' => 'Consorcios para obras, consultorías y supervisión estatal.'],
        ['num' => '02', 'title' => 'Proyectos Privados', 'desc' => 'Asociaciones para infraestructura minera, industrial e inmobiliaria.'],
        ['num' => '03', 'title' => 'Obras por Impuestos (OxI)', 'desc' => 'Articulación entre financiadores, ejecutores y consultoras.'],
    ];
@endphp

<section id="publicar" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="publicar-title">
    <div class="max-w-6xl mx-auto">
        <!-- Pastilla superior -->
        <div class="text-center lg:text-left mb-5 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white shadow-2xs">
                <i data-lucide="megaphone" class="w-4 h-4" aria-hidden="true"></i>
                Oportunidades
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.85fr)_minmax(0,1fr)] gap-8 lg:gap-10 items-stretch">
            <!-- Columna izquierda: Título, párrafo, 8 tarjetas y párrafo final (misma altura que aside) -->
            <div class="flex flex-col justify-between text-center lg:text-left h-full">
                <div class="mb-6 fade-up">
                    <h2 id="publicar-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight max-w-2xl mx-auto lg:mx-0">
                        Qué puedes publicar o encontrar <span class="text-construction">dentro de la comunidad</span>
                    </h2>
                    <p class="text-sm text-carbon/80 font-sans max-w-xl mx-auto lg:mx-0 mt-3 leading-relaxed">
                        Publica necesidades concretas o identifica oportunidades relacionadas con licitaciones, consorcios, Obras por Impuestos y ejecución de proyectos.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 mb-5">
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

                <p class="text-xs text-carbon/60 font-sans">
                    Sujeto a disponibilidad, interés y evaluación independiente de los miembros.
                </p>
            </div>

            <!-- Columna derecha: Panel lateral Modalidades de Alianza (misma altura) -->
            <aside class="consorcios-alliance-panel slide-card-left p-5 sm:p-7 md:p-8 text-white text-left h-full flex flex-col justify-between">
                <span class="blueprint-corner" aria-hidden="true"></span>

                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-9 h-9 rounded-lg bg-construction/20 border border-construction/40 flex items-center justify-center shrink-0">
                            <i data-lucide="layers" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                        </span>
                        <p class="font-heading font-bold text-base text-white">Modalidades de Alianza</p>
                    </div>

                    <ol class="space-y-4 list-none p-0 m-0 mb-6">
                        @foreach ($modalidades as $mod)
                            <li class="flex items-start gap-3.5 pb-4 border-b border-white/10 last:border-b-0 last:pb-0">
                                <span class="font-stats font-bold text-sm text-construction shrink-0 mt-0.5">{{ $mod['num'] }}</span>
                                <div>
                                    <p class="text-sm font-bold text-white leading-tight">{{ $mod['title'] }}</p>
                                    <p class="text-xs text-white/70 mt-1 leading-relaxed">{{ $mod['desc'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <a href="#solicitar-acceso" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-construction hover:text-white transition-colors">
                    Publicar necesidad en Consorcios &rarr;
                </a>
            </aside>
        </div>
    </div>
</section>
