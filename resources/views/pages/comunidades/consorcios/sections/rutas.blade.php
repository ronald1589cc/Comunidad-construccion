@php
    $rutas = [
        [
            'num'    => '01',
            'icon'   => 'users',
            'intent' => 'buscar_socio',
            'title'  => 'Busco socio para una licitación',
            'desc'   => 'Encuentra empresas con experiencia acreditada, certificaciones, cartas fianzas, capacidad económica o presencia regional complementaria.',
            'cta'    => 'Buscar socios para consorcio',
        ],
        [
            'num'    => '02',
            'icon'   => 'user-check',
            'intent' => 'ofrecer_experiencia',
            'title'  => 'Quiero ofrecer mi experiencia como consorciado',
            'desc'   => 'Registra tu empresa para conectar con contratistas o consultoras que necesitan capacidades como las tuyas.',
            'cta'    => 'Registrar mi empresa',
        ],
        [
            'num'    => '03',
            'icon'   => 'landmark',
            'intent' => 'buscar_aliados_oxi',
            'title'  => 'Busco aliados para Obras por Impuestos',
            'desc'   => 'Conecta con empresas privadas, inversionistas, financiadores, ejecutores y aliados técnicos interesados en proyectos OxI.',
            'cta'    => 'Buscar aliados para OxI',
        ],
    ];
@endphp

<section id="rutas" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="rutas-title">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="compass" class="w-4 h-4" aria-hidden="true"></i>
                Rutas de Conexión
            </span>
            <h2 id="rutas-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                ¿Qué necesitas <span class="text-construction">encontrar?</span>
            </h2>
            <p class="text-sm md:text-base text-carbon/80 font-sans max-w-2xl mx-auto mt-3 leading-relaxed">
                Selecciona tu objetivo para conectar con los socios y oportunidades ideales.
            </p>
        </div>

        <div class="cd-viewport">
            <div class="cd-track grid grid-cols-1 lg:grid-cols-3 gap-5 lg:gap-6">
                @foreach ($rutas as $ruta)
                    <div class="consorcios-carousel-item intent-card consorcios-editorial-card relative p-5 sm:p-6 md:p-8 metric-card-interactive slide-card-left flex flex-col text-left" data-intent="{{ $ruta['intent'] }}" data-cta-location="intent_card">
                    <span class="blueprint-corner" aria-hidden="true"></span>

                    <div class="flex items-center justify-between mb-6">
                        <div class="icon-box w-12 h-12 rounded-xl bg-construction/15 border border-construction/30 flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $ruta['icon'] }}" class="w-6 h-6 text-construction" aria-hidden="true"></i>
                        </div>
                        <span class="card-num text-sm font-bold font-stats tracking-wider">{{ $ruta['num'] }}</span>
                    </div>

                    <h3 class="font-heading font-bold text-lg md:text-xl text-steel mb-3 leading-tight">
                        {{ $ruta['title'] }}
                    </h3>

                    <p class="text-sm text-carbon/80 font-sans leading-relaxed mb-6 flex-1">
                        {{ $ruta['desc'] }}
                    </p>

                    <div class="card-action pt-4 border-t border-concrete/80 mt-auto">
                        <x-button href="#solicitar-acceso" fullWidth size="md" class="gap-2">
                            <span>{{ $ruta['cta'] }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </x-button>
                    </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
