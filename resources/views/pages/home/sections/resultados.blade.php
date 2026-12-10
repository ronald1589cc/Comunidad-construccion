@php
    $metrics = [
        ['value' => 55,   'prefix' => 'US$', 'suffix' => 'M+', 'label' => 'Licitaciones ganadas en nuestra comunidad.'],
        ['value' => 2500, 'prefix' => '',    'suffix' => '+',  'label' => 'Miembros verificados.'],
        ['value' => 1000, 'prefix' => '',    'suffix' => '+',  'label' => 'Oportunidades comerciales compartidas.'],
        ['value' => 100,  'prefix' => '',    'suffix' => '+',  'label' => 'Profesionales conectados con oportunidades laborales.'],
    ];

    $foto = asset('img/home/resultados.webp');
@endphp
<section id="resultados" class="w-full py-20 md:py-24 px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="resultados-title">
    <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
        <defs>
            <clipPath id="res-clip" clipPathUnits="objectBoundingBox">
                <path d="M0.0000 0.1579 Q0.0000 0.1400 0.0105 0.1295 L0.1295 0.0105 Q0.1400 0.0000 0.1530 0.0000 L0.9870 0.0000 Q1.0000 0.0000 1.0000 0.0179 L1.0000 0.9821 Q1.0000 1.0000 0.9870 1.0000 L0.3930 1.0000 Q0.3800 1.0000 0.3800 0.9821 L0.3800 0.8179 Q0.3800 0.8000 0.3670 0.8000 L0.0130 0.8000 Q0.0000 0.8000 0.0000 0.7821 Z"/>
            </clipPath>
        </defs>
    </svg>    
    <div class="max-w-6xl mx-auto">
        
        <!-- Bloque superior: pastilla + título (izquierda) e imagen (derecha) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">

            <div class="res-intro slide-card-left lg:col-span-7 text-center lg:text-left">
                <!-- Pastilla Resultados -->
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-6 shadow-2xs">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true">
                        <rect x="3" y="13" width="4" height="8" rx="1"/>
                        <rect x="10" y="8" width="4" height="13" rx="1"/>
                        <rect x="17" y="3" width="4" height="18" rx="1"/>
                    </svg>
                    Resultados
                </span>

                <!-- Título principal -->
                <h2 id="resultados-title" class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                    Una red que genera acceso, conexiones y <span class="text-construction">resultados reales.</span>
                </h2>
            </div>

            <div class="res-visual-wrap slide-card-left lg:col-span-5">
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
            class="res-stats grid grid-cols-2 lg:grid-cols-4 gap-y-10 list-none p-0 m-0 mt-14 md:mt-16 pt-10">
            @foreach ($metrics as $m)
                <li class="@container res-stat slide-card-left flex flex-col text-left px-4 lg:px-8">
                    <p class="metric-value font-extrabold text-steel font-heading tracking-tight tabular-nums mb-2 md:mb-3"
                       data-count="{{ $m['value'] }}"
                       data-prefix="{{ $m['prefix'] }}"
                       data-suffix="{{ $m['suffix'] }}"
                       aria-label="{{ $m['prefix'] }}{{ number_format($m['value']) }}{{ $m['suffix'] }}">
                        {{ $m['prefix'] }}{{ number_format($m['value']) }}{{ $m['suffix'] }}
                    </p>
                    <p class="text-xs sm:text-sm text-carbon/80 font-sans leading-relaxed font-medium mb-5">
                        {{ $m['label'] }}
                    </p>
                    <span class="res-bar" aria-hidden="true"></span>
                </li>
            @endforeach
        </ul>

        <!-- Nota al pie -->
        <p class="text-xs mt-12 max-w-2xl mx-auto text-center text-carbon/60 font-sans leading-relaxed">
            Las métricas corresponden a resultados y actividad reportados dentro de las comunidades. La comunidad facilita conexiones, pero no garantiza adjudicaciones, contratos o empleos.
        </p>
    </div>
</section>