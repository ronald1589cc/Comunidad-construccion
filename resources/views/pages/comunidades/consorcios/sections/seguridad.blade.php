@php
    $seguridad_items = [
        ['icon' => 'shield-check', 'text' => 'Identidad del representante revisada'],
        ['icon' => 'building',     'text' => 'Relación con la empresa'],
        ['icon' => 'file-text',    'text' => 'Información empresarial básica'],
        ['icon' => 'eye',          'text' => 'Moderación activa de la comunidad'],
    ];
@endphp

<section id="seguridad" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="seguridad-title">
    <div class="max-w-6xl mx-auto relative z-10">
        <!-- Bloque superior invertido respecto a Home: Texto (izquierda) + Hexágono técnico (derecha) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10 mb-12">
            <div class="lg:col-span-7 text-center lg:text-left fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                    <i data-lucide="lock" class="w-4 h-4" aria-hidden="true"></i>
                    Seguridad &amp; Confianza
                </span>
                <h2 id="seguridad-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold mb-5 text-steel font-heading tracking-tight leading-tight max-w-2xl mx-auto lg:mx-0">
                    Verificación inicial. <span class="text-construction">Evaluación independiente.</span>
                </h2>
                <p class="text-sm md:text-base max-w-2xl text-carbon/80 font-sans leading-relaxed mx-auto lg:mx-0">
                    Revisamos la identidad, relación empresarial y datos básicos del solicitante. Esta revisión no constituye una auditoría técnica, financiera, tributaria, legal, comercial ni reputacional.
                </p>
            </div>

            <!-- Contenedor de imagen Hexágono -->
            <div class="lg:col-span-5 fade-up">
                <div class="consorcios-shape-hexagon-wrap max-w-md mx-auto">
                    <div class="consorcios-img-slot consorcios-shape-hexagon slide-card-left w-full h-48 sm:h-60 lg:h-64">
                        {{-- Reemplazar por imagen propia de Consorcios - Seguridad --}}
                        <img src="{{ asset('img/home/seguridad.webp') }}" alt="Seguridad y confianza en Consorcios" loading="lazy">
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 pilares de seguridad (escritorio) -->
        <ul role="list" class="hidden lg:grid lg:grid-cols-4 gap-4 list-none p-0 m-0 mb-8">
            @foreach ($seguridad_items as $item)
                <li class="relative py-4 pl-4 pr-6 metric-card-interactive slide-card-left flex items-center gap-3.5 text-left">
                    <span class="blueprint-corner" aria-hidden="true"></span>

                    <div class="icon-box w-10 h-10 rounded-full bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                    </div>

                    <span class="text-sm font-medium text-steel font-sans leading-snug">
                        {{ $item['text'] }}
                    </span>
                </li>
            @endforeach
        </ul>

        <!-- 4 pilares de seguridad (móvil / tablet < 1024px) -->
        <div class="pilar-m lg:hidden mb-8" data-pilares-m>
            <div class="grid grid-cols-4 gap-2.5 mb-4" role="tablist" aria-label="Pilares de seguridad y verificación">
                @foreach ($seguridad_items as $i => $item)
                    <button type="button"
                            role="tab"
                            id="consorcios-pilar-tab-{{ $i }}"
                            aria-controls="consorcios-pilar-body-{{ $i }}"
                            aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                            tabindex="{{ $i === 0 ? '0' : '-1' }}"
                            aria-label="{{ $item['text'] }}"
                            data-pilar-tab
                            class="pilar-tab metric-card-interactive py-3 flex items-center justify-center cursor-pointer">
                        <div class="icon-box w-9 h-9 rounded-full bg-construction/10 border border-construction/30 flex items-center justify-center">
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                        </div>
                    </button>
                @endforeach
            </div>

            <div class="pilar-panel metric-card-interactive relative p-5 text-left" data-pilar-panel>
                <span class="pilar-beak" aria-hidden="true"></span>

                <div class="pilar-stack">
                    @foreach ($seguridad_items as $i => $item)
                        <div id="consorcios-pilar-body-{{ $i }}"
                             role="tabpanel"
                             aria-labelledby="consorcios-pilar-tab-{{ $i }}"
                             data-pilar-body
                             class="pilar-body {{ $i === 0 ? 'is-active' : '' }}">
                            <span class="block text-[11px] font-stats font-bold tracking-widest uppercase text-construction mb-1">
                                Pilar {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <p class="text-sm sm:text-base font-semibold text-steel font-heading leading-snug">
                                {{ $item['text'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="pilar-bar" aria-hidden="true"><span></span></div>
            </div>
        </div>

        <!-- Nota final -->
        <p class="text-xs text-center text-carbon/60 font-sans max-w-2xl mx-auto">
            Antes de formar un consorcio, establecer una relación comercial o realizar una inversión, cada empresa debe efectuar su propia debida diligencia y contar con asesoría especializada.
        </p>
    </div>
</section>
