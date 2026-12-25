@php
    $metrics = [
        ['value' => 55,   'prefix' => 'US$', 'suffix' => 'M+', 'label' => 'En adjudicaciones reportadas por empresas miembros'],
        ['value' => 2500, 'prefix' => '',    'suffix' => '+',  'label' => 'Miembros verificados en el ecosistema'],
        ['value' => 1000, 'prefix' => '',    'suffix' => '+',  'label' => 'Oportunidades compartidas en el ecosistema'],
        ['value' => 100,  'prefix' => '',    'suffix' => '+',  'label' => 'Empresas y profesionales conectados'],
    ];
@endphp

<section id="metricas" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="metricas-title">
    <div class="max-w-6xl mx-auto">
        <!-- Encabezado centrado superior -->
        <div class="text-center mb-12 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="chart-no-axes-combined" class="w-4 h-4" aria-hidden="true"></i>
                Resultados
            </span>
            <h2 id="metricas-title" class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-steel font-heading tracking-tight leading-tight max-w-3xl mx-auto">
                Una red con actividad real en el <span class="text-construction">sector construcción.</span>
            </h2>
        </div>

        <!-- Layout propio de Consorcios: Octágono visual a la izquierda + Matriz 2x2 de métricas a la derecha -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <!-- Columna izquierda: Contenedor de imagen Octágono -->
            <div class="lg:col-span-5 fade-up">
                <div class="consorcios-img-slot consorcios-shape-octagon slide-card-left w-full max-w-md mx-auto h-52 sm:h-72 lg:h-[330px]">
                    {{-- Reemplazar por imagen propia de Consorcios - Métricas --}}
                    <img src="{{ asset('img/home/resultados.webp') }}" alt="Empresas evaluando alianzas para consorcios de construcción" loading="lazy">
                </div>
            </div>

            <!-- Columna derecha: Matriz 2x2 de métricas sin bordes rectangulares -->
            <div class="lg:col-span-7">
                <ul role="list" data-resultados-grid class="consorcios-stats grid grid-cols-2 list-none p-0 m-0">
                    @foreach ($metrics as $m)
                        <li class="@container consorcios-stat slide-card-left flex flex-col text-left py-3.5 sm:py-5 px-3 sm:px-6">
                            <p class="metric-value font-extrabold text-steel font-heading tracking-tight tabular-nums mb-1.5"
                               data-count="{{ $m['value'] }}"
                               data-prefix="{{ $m['prefix'] }}"
                               data-suffix="{{ $m['suffix'] }}"
                               aria-label="{{ $m['prefix'] }}{{ number_format($m['value']) }}{{ $m['suffix'] }}">
                                {{ $m['prefix'] }}{{ number_format($m['value']) }}{{ $m['suffix'] }}
                            </p>
                            <p class="text-xs sm:text-sm text-carbon/80 font-sans leading-snug font-medium mb-3">
                                {{ $m['label'] }}
                            </p>
                            <span class="consorcios-bar" aria-hidden="true"></span>
                        </li>
                    @endforeach
                </ul>

                <p class="text-xs text-carbon/60 font-sans leading-relaxed mt-5 text-center lg:text-left">
                    Las métricas corresponden a resultados y actividad reportados dentro del ecosistema. La comunidad facilita conexiones, pero no garantiza adjudicaciones, asociaciones, inversiones, financiamiento ni contratos.
                </p>
            </div>
        </div>
    </div>
</section>
