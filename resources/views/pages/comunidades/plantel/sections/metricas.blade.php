@php
    $metrics = [
        ['value' => 1000, 'prefix' => '', 'suffix' => '+', 'display' => '1K+',   'label' => 'Oportunidades laborales compartidas', 'tid' => 'metric-1'],
        ['value' => 100,  'prefix' => '', 'suffix' => '+', 'display' => '100+',  'label' => 'Profesionales conectados con oportunidades', 'tid' => 'metric-2'],
        ['value' => 2500, 'prefix' => '', 'suffix' => '+', 'display' => '2.5K+', 'label' => 'Miembros con identidad y perfil validados', 'tid' => 'metric-3'],
    ];
@endphp

<section id="metricas" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="plantel-metrics-title">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-10 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="chart-no-axes-combined" class="w-4 h-4" aria-hidden="true"></i>
                Actividad
            </span>
            <h2 id="plantel-metrics-title" data-template-id="metrics-title" class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-steel font-heading tracking-tight leading-tight max-w-3xl mx-auto">
                Actividad reportada en el <span class="text-construction">ecosistema técnico.</span>
            </h2>
            <p data-template-id="metrics-subtitle" class="text-sm md:text-base text-carbon/80 font-sans max-w-2xl mx-auto mt-3 leading-relaxed">
                Números reales de una comunidad activa de profesionales y empresas conectadas.
            </p>
        </div>

        <!-- Layout propio de Plantel: Octágono visual + Matriz limpia de 3 métricas -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-5 fade-up">
                <div class="plantel-img-slot plantel-shape-octagon slide-card-left w-full max-w-md mx-auto h-52 sm:h-72 lg:h-[310px]">
                    <img src="{{ asset('img/home/resultados.webp') }}" alt="Profesionales y empresas coordinando equipos técnicos" loading="lazy">
                </div>
            </div>

            <div class="lg:col-span-7">
                <ul role="list" data-resultados-grid class="plantel-stats grid grid-cols-1 sm:grid-cols-3 list-none p-0 m-0">
                    @foreach ($metrics as $m)
                        <li class="@container plantel-stat slide-card-left flex flex-col text-left py-4 sm:py-5 px-2 sm:px-5">
                            <p class="metric-value font-extrabold text-steel font-heading tracking-tight tabular-nums mb-1.5"
                               data-count="{{ $m['value'] }}"
                               data-prefix="{{ $m['prefix'] }}"
                               data-suffix="{{ $m['suffix'] }}"
                               aria-label="{{ $m['display'] }}">
                                {{ $m['display'] }}
                            </p>
                            <p data-template-id="{{ $m['tid'] }}" class="text-xs sm:text-sm text-carbon/80 font-sans leading-snug font-medium mb-3">
                                {{ $m['label'] }}
                            </p>
                            <span class="plantel-bar" aria-hidden="true"></span>
                        </li>
                    @endforeach
                </ul>

                <p class="text-xs text-carbon/60 font-sans leading-relaxed mt-5 text-center lg:text-left">
                    La disponibilidad de perfiles y oportunidades depende de la actividad de los miembros verificados dentro de la red.
                </p>
            </div>
        </div>
    </div>
</section>
