@php
    $pasos = [
        ['icon' => 'file-text',      'title' => 'Solicitas acceso',      'text' => 'Compartes tus datos de contacto y necesidad principal.'],
        ['icon' => 'shield-check',   'title' => 'Validamos tu perfil',   'text' => 'Revisamos tu identidad, relación con la empresa y datos básicos.'],
        ['icon' => 'send',           'title' => 'Publicas tu necesidad', 'text' => 'Indicas el tipo de proyecto, experiencia o aliado que buscas.'],
        ['icon' => 'message-square', 'title' => 'Recibes respuestas',    'text' => 'Las empresas interesadas se comunican directamente contigo.'],
        ['icon' => 'check-circle-2', 'title' => 'Evalúas y decides',     'text' => 'Cada empresa realiza su propia debida diligencia.'],
    ];
@endphp

<section id="como-funciona" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="como-funciona-title">
    <div class="max-w-6xl mx-auto">
        <!-- Fila superior: Encabezado (izquierda) + Imagen Paralelogramo (derecha) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center mb-12 md:mb-14">
            <div class="lg:col-span-6 text-center lg:text-left fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                    <i data-lucide="zap" class="w-4 h-4" aria-hidden="true"></i>
                    Cómo funciona
                </span>
                <h2 id="como-funciona-title" class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                    El proceso paso a paso para <span class="text-construction">formar consorcios</span>
                </h2>
                <p class="text-sm md:text-base text-carbon/80 font-sans leading-relaxed mt-4 max-w-lg mx-auto lg:mx-0">
                    Un flujo directo y verificado para conectar tu requerimiento con empresas compatibles sin intermediarios innecesarios.
                </p>
            </div>

            <!-- Contenedor de imagen Paralelogramo -->
            <div class="lg:col-span-6 fade-up">
                <div class="consorcios-img-slot consorcios-shape-parallelogram slide-card-left w-full h-48 sm:h-64">
                    {{-- Reemplazar por imagen propia de Consorcios - Cómo Funciona --}}
                    <img src="{{ asset('img/portada/portada-1.webp') }}" alt="Proceso paso a paso para formar consorcios" loading="lazy">
                </div>
            </div>
        </div>

        <!-- Línea de tiempo horizontal en 5 columnas para escritorio -->
        <ol role="list" data-pasos class="hidden lg:grid lg:grid-cols-5 gap-4 list-none p-0 m-0">
            @foreach ($pasos as $i => $p)
                <li class="consorcios-editorial-card relative p-6 metric-card-interactive slide-card-left flex flex-col justify-between text-left">
                    <span class="blueprint-corner" aria-hidden="true"></span>

                    <div class="flex items-center justify-between mb-5">
                        <span class="step-num shrink-0 w-10 h-10 bg-construction text-white flex items-center justify-center font-bold text-sm font-stats">
                            <span class="step-num-text">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <i data-lucide="{{ $p['icon'] }}" class="step-num-icon w-4 h-4" aria-hidden="true"></i>
                        </span>
                        <span class="text-[11px] font-stats font-bold tracking-widest uppercase text-steel/45">
                            Paso {{ $i + 1 }}
                        </span>
                    </div>

                    <div>
                        <h3 class="font-bold text-base text-steel font-heading leading-tight mb-2">
                            {{ $p['title'] }}
                        </h3>
                        <p class="text-xs sm:text-sm text-carbon/80 font-sans leading-relaxed">
                            {{ $p['text'] }}
                        </p>
                    </div>
                </li>
            @endforeach
        </ol>

        <!-- Móvil / tablet (< 1024px): pestañas de pasos + panel único con autoavance -->
        <div class="paso-m lg:hidden" data-pasos-m>
            <div class="grid grid-cols-5 gap-2 mb-4" role="tablist" aria-label="Pasos del proceso">
                @foreach ($pasos as $i => $p)
                    <button type="button"
                            role="tab"
                            id="consorcios-paso-tab-{{ $i }}"
                            aria-controls="consorcios-paso-body-{{ $i }}"
                            aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                            tabindex="{{ $i === 0 ? '0' : '-1' }}"
                            data-paso-tab
                            class="paso-tab metric-card-interactive py-3 flex flex-col items-center justify-center gap-1 text-center cursor-pointer">
                        <span class="font-stats font-bold text-sm leading-none">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[10px] font-sans uppercase tracking-wider opacity-75">Paso</span>
                    </button>
                @endforeach
            </div>

            <div class="paso-panel metric-card-interactive relative p-5 sm:p-6 text-left" data-paso-panel>
                <span class="paso-beak" aria-hidden="true"></span>

                <div class="paso-stack">
                    @foreach ($pasos as $i => $p)
                        <div id="consorcios-paso-body-{{ $i }}"
                             role="tabpanel"
                             aria-labelledby="consorcios-paso-tab-{{ $i }}"
                             data-paso-body
                             class="paso-body {{ $i === 0 ? 'is-active' : '' }}">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-construction text-white flex items-center justify-center shrink-0">
                                    <i data-lucide="{{ $p['icon'] }}" class="w-5 h-5" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <span class="block text-[11px] font-stats font-bold tracking-widest uppercase text-construction">Paso {{ $i + 1 }} de {{ count($pasos) }}</span>
                                    <h3 class="font-heading font-bold text-base sm:text-lg text-steel leading-tight">{{ $p['title'] }}</h3>
                                </div>
                            </div>
                            <p class="text-sm text-carbon/80 font-sans leading-relaxed">
                                {{ $p['text'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="paso-nav">
                    <button type="button" class="paso-nav-btn paso-nav-prev" data-paso-nav="prev">
                        <span aria-hidden="true">&larr;</span> Anterior
                    </button>
                    <button type="button" class="paso-nav-btn paso-nav-next" data-paso-nav="next">
                        Siguiente <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>

                <div class="paso-bar" aria-hidden="true"><span></span></div>
            </div>
        </div>
    </div>
</section>
