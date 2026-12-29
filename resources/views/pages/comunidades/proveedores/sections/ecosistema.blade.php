@php
    $recursos = [
        [
            'num'   => '01',
            'icon'  => 'users',
            'title' => 'Consorcios para Licitaciones y Obras por Impuestos',
            'desc'  => 'Encuentra socios estratégicos y complementa capacidades para licitar.',
            'cta'   => 'Explorar comunidad',
            'href'  => route('comunidades.consorcios'),
            'ext'   => false,
            'tid'   => 'eco-1',
        ],
        [
            'num'   => '02',
            'icon'  => 'user-check',
            'title' => 'Plantel Profesional Técnico',
            'desc'  => 'Conecta con ingenieros, arquitectos y especialistas colegiados.',
            'cta'   => 'Explorar comunidad',
            'href'  => route('comunidades.plantel-profesional'),
            'ext'   => false,
            'tid'   => 'eco-2',
        ],
        [
            'num'   => '03',
            'icon'  => 'calculator',
            'title' => 'Banco de la Construcción',
            'desc'  => 'Herramientas para presupuestos, APUs y cotizaciones rápidas.',
            'cta'   => 'Visitar plataforma',
            'href'  => '',
            'ext'   => false,
            'tid'   => 'eco-3',
        ],
    ];
@endphp

<section id="ecosistema" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="proveedores-eco-title">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="layers" class="w-4 h-4" aria-hidden="true"></i>
                Ecosistema Integrado
            </span>
            <h2 id="proveedores-eco-title" data-template-id="eco-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                Más recursos dentro de la <span class="text-construction">Comunidad de la Construcción AI</span>
            </h2>
        </div>

        <div class="cd-viewport mb-8">
            <div class="cd-track grid grid-cols-1 lg:grid-cols-3 gap-5 lg:gap-6 text-left">
                @foreach ($recursos as $rec)
                    <a href="{{ $rec['href'] }}"
                       @if ($rec['ext']) target="_blank" rel="noopener noreferrer" @endif
                       class="proveedores-carousel-item proveedores-editorial-card relative p-5 sm:p-6 md:p-8 metric-card-interactive slide-card-left flex flex-col no-underline group">
                        <span class="blueprint-corner" aria-hidden="true"></span>

                        <div class="flex items-center justify-between mb-5">
                            <div class="icon-box w-12 h-12 rounded-xl bg-construction/15 border border-construction/30 flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $rec['icon'] }}" class="w-6 h-6 text-construction" aria-hidden="true"></i>
                            </div>
                            <span class="card-num text-sm font-bold font-stats tracking-wider">{{ $rec['num'] }}</span>
                        </div>

                        <h3 data-template-id="{{ $rec['tid'] }}" class="font-heading font-bold text-lg text-steel mb-2.5 leading-tight">
                            {{ $rec['title'] }}
                        </h3>

                        <p class="text-sm text-carbon/80 font-sans leading-relaxed mb-6 flex-1">
                            {{ $rec['desc'] }}
                        </p>

                        <div class="card-action pt-4 border-t border-concrete/80 mt-auto">
                            <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-construction transition-colors">
                                {{ $rec['cta'] }} <span aria-hidden="true">&rarr;</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <p data-template-id="eco-note" class="text-xs text-center text-carbon/60 font-sans max-w-2xl mx-auto">
            Mientras la comunidad conecta empresas con proveedores, Banco de la Construcción ayuda a procesar presupuestos y organizar información para APUs y propuestas.
        </p>
    </div>
</section>
