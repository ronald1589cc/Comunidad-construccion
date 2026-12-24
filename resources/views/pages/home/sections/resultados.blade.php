@php
    $metrics = [
        ['value' => 55,   'prefix' => 'US$', 'suffix' => 'M+', 'label' => 'Licitaciones ganadas en nuestra comunidad.',            'short' => 'Licitaciones ganadas.'],
        ['value' => 2500, 'prefix' => '',    'suffix' => '+',  'label' => 'Miembros verificados.',                                'short' => 'Miembros verificados.'],
        ['value' => 1000, 'prefix' => '',    'suffix' => '+',  'label' => 'Oportunidades comerciales compartidas.',               'short' => 'Oportunidades comerciales.'],
        ['value' => 100,  'prefix' => '',    'suffix' => '+',  'label' => 'Profesionales conectados con oportunidades laborales.', 'short' => 'Profesionales conectados.'],
    ];

    $foto = asset('img/home/resultados.webp');
@endphp
<section id="resultados" class="w-full py-12 md:py-24 px-5 md:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="resultados-title">
    <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
        <defs>
            <clipPath id="res-clip" clipPathUnits="objectBoundingBox">
                <path d="M0.0000 0.2083 Q0.0000 0.1833 0.0076 0.1656 L0.0715 0.0177 Q0.0791 0.0000 0.0899 0.0000 L0.9892 0.0000 Q1.0000 0.0000 1.0000 0.0250 L1.0000 0.9750 Q1.0000 1.0000 0.9892 1.0000 L0.3708 1.0000 Q0.3600 1.0000 0.3600 0.9750 L0.3600 0.7750 Q0.3600 0.7500 0.3492 0.7500 L0.0108 0.7500 Q0.0000 0.7500 0.0000 0.7250 Z"/>
            </clipPath>
        </defs>
    </svg>    
    <div class="max-w-6xl mx-auto">
        
        <!-- Bloque superior: pastilla + título (izquierda) e imagen (derecha) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-9 lg:gap-10 items-center">

            <div class="res-intro slide-card-left lg:col-span-6 text-center lg:text-left">
                <!-- Pastilla Resultados -->
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-4 md:mb-6 shadow-2xs">
                    <i data-lucide="chart-no-axes-combined" class="w-4 h-4" aria-hidden="true"></i>
                    Resultados
                </span>

                <!-- Título principal -->
                <h2 id="resultados-title" class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                    Una red que genera acceso, conexiones y <span class="text-construction">resultados reales.</span>
                </h2>
            </div>

            <div class="res-visual-wrap slide-card-left lg:col-span-6">
                <div class="res-visual">
                    <img src="{{ $foto }}" alt="Apretón de manos entre profesionales" class="res-visual-photo" loading="lazy">
                </div>

                <!-- Ficha flotante -->
                <div class="res-float" aria-hidden="true">
                    <svg viewBox="0 0 48 48" width="40" height="40" fill="none">
                        <g fill="currentColor">
                            <rect x="5" y="30" width="7" height="12" rx="1.5"/>
                            <rect x="15" y="25" width="7" height="17" rx="1.5"/>
                            <rect x="25" y="19" width="7" height="23" rx="1.5"/>
                            <rect x="35" y="13" width="7" height="29" rx="1.5"/>
                        </g>
                        <path d="M6 21 17 13l8 4 16-11M33 6h8v8" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Métricas en fila con divisores y barra inferior -->
        <ul role="list" data-resultados-grid
            class="res-stats grid grid-cols-2 lg:grid-cols-4 gap-y-6 md:gap-y-10 list-none p-0 m-0 mt-10 md:mt-16 pt-6 md:pt-10">
            @foreach ($metrics as $m)
                <li class="@container res-stat slide-card-left flex flex-col text-left px-4 lg:px-8">
                    <p class="metric-value font-extrabold text-steel font-heading tracking-tight tabular-nums mb-2 md:mb-3"
                       data-count="{{ $m['value'] }}"
                       data-prefix="{{ $m['prefix'] }}"
                       data-suffix="{{ $m['suffix'] }}"
                       aria-label="{{ $m['prefix'] }}{{ number_format($m['value']) }}{{ $m['suffix'] }}">
                        {{ $m['prefix'] }}{{ number_format($m['value']) }}{{ $m['suffix'] }}
                    </p>
                    <p class="text-xs sm:text-sm text-carbon/80 font-sans leading-relaxed font-medium mb-3 md:mb-5">
                        <span class="md:hidden">{{ $m['short'] }}</span>
                        <span class="hidden md:inline">{{ $m['label'] }}</span>
                    </p>
                    <span class="res-bar" aria-hidden="true"></span>
                </li>
            @endforeach
        </ul>

        <!-- Nota al pie (oculta en móvil) -->
        <p class="hidden md:block text-xs mt-8 md:mt-12 max-w-2xl mx-auto text-center text-carbon/60 font-sans leading-relaxed">
            Las métricas corresponden a resultados y actividad reportados dentro de las comunidades. La comunidad facilita conexiones, pero no garantiza adjudicaciones, contratos o empleos.
        </p>
    </div>
</section>