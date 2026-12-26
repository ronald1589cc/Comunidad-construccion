@php
    $recursos = [
        [
            'num'   => '01',
            'icon'  => 'users',
            'title' => 'Consorcios para Licitaciones & OxI',
            'desc'  => 'Encuentra socios estratégicos verificados para licitar y ejecutar obras.',
            'cta'   => 'Explorar comunidad',
            'href'  => route('comunidades.consorcios'),
            'ext'   => false,
        ],
        [
            'num'   => '02',
            'icon'  => 'truck',
            'title' => 'Proveedores: Materiales y Servicios',
            'desc'  => 'Conecta con proveedores de materiales, maquinaria y servicios del sector.',
            'cta'   => 'Explorar comunidad',
            'href'  => route('comunidades.proveedores'),
            'ext'   => false,
        ],
        [
            'num'   => '03',
            'icon'  => 'calculator',
            'title' => 'Banco de la Construcción',
            'desc'  => 'Prepara presupuestos, APUs y cotizaciones de forma más rápida.',
            'cta'   => 'Visitar plataforma',
            'href'  => 'https://bancodelaconstruccion.com/',
            'ext'   => true,
        ],
    ];
@endphp

<section id="ecosistema" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="ecosistema-title">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="layers" class="w-4 h-4" aria-hidden="true"></i>
                Ecosistema Integrado
            </span>
            <h2 id="ecosistema-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                Más recursos dentro de <span class="text-construction">Comunidad de la Construcción AI</span>
            </h2>
        </div>

        <div class="cd-viewport">
            <div class="cd-track grid grid-cols-1 lg:grid-cols-3 gap-5 lg:gap-6 text-left">
                @foreach ($recursos as $rec)
                    <a href="{{ $rec['href'] }}"
                       @if ($rec['ext']) target="_blank" rel="noopener noreferrer" @endif
                       class="plantel-carousel-item plantel-editorial-card relative p-5 sm:p-6 md:p-8 metric-card-interactive slide-card-left flex flex-col no-underline group">
                        <span class="blueprint-corner" aria-hidden="true"></span>

                        <div class="flex items-center justify-between mb-5">
                            <div class="icon-box w-12 h-12 rounded-xl bg-construction/15 border border-construction/30 flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $rec['icon'] }}" class="w-6 h-6 text-construction" aria-hidden="true"></i>
                            </div>
                            <span class="card-num text-sm font-bold font-stats tracking-wider">{{ $rec['num'] }}</span>
                        </div>

                        <h3 class="font-heading font-bold text-lg text-steel mb-2.5 leading-tight">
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
    </div>
</section>
