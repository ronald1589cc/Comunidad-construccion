@php
    $pilares = [
        ['icon' => 'shield-check', 'text' => 'Identidad del representante revisada'],
        ['icon' => 'user',         'text' => 'Relación verificada con la empresa'],
        ['icon' => 'building',     'text' => 'Información empresarial y RUC básica'],
        ['icon' => 'eye',          'text' => 'Moderación activa permanente'],
        ['icon' => 'book-open',    'text' => 'Normas estrictas de convivencia y respeto'],
        ['icon' => 'flag',         'text' => 'Mecanismo de reporte contra spam'],
    ];
@endphp

<section id="seguridad" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="seguridad-title">
    <div class="max-w-6xl mx-auto relative z-10">
        <!-- Bloque superior: Texto (izquierda) + Hexágono técnico (derecha) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-8 lg:gap-10 mb-10 md:mb-12">
            <div class="lg:col-span-7 text-center lg:text-left fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                    <i data-lucide="lock" class="w-4 h-4" aria-hidden="true"></i>
                    Seguridad Comercial
                </span>
                <h2 id="seguridad-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold mb-5 text-steel font-heading tracking-tight leading-tight max-w-2xl mx-auto lg:mx-0">
                    Identidad revisada. <span class="text-construction">Evaluación comercial a cargo de las partes.</span>
                </h2>
                <p class="text-sm md:text-base max-w-2xl text-carbon/80 font-sans leading-relaxed mx-auto lg:mx-0">
                    Revisamos la identidad, relación empresarial e información básica del solicitante. Esta revisión no constituye una auditoría técnica, financiera, tributaria, legal, comercial o reputacional.
                </p>
            </div>

            <div class="lg:col-span-5 fade-up">
                <div class="proveedores-shape-hexagon-wrap max-w-md mx-auto">
                    <div class="proveedores-img-slot proveedores-shape-hexagon slide-card-left w-full h-48 sm:h-60 lg:h-64">
                        <img src="{{ asset('img/home/seguridad.webp') }}" alt="Seguridad comercial en Proveedores" loading="lazy">
                    </div>
                </div>
            </div>
        </div>

        <!-- 6 pilares de seguridad (escritorio) -->
        <ul role="list" class="hidden lg:grid lg:grid-cols-3 gap-4 list-none p-0 m-0 mb-8">
            @foreach ($pilares as $p)
                <li class="relative py-4 pl-4 pr-6 metric-card-interactive slide-card-left flex items-center gap-3.5 text-left">
                    <span class="blueprint-corner" aria-hidden="true"></span>

                    <div class="icon-box w-10 h-10 rounded-full bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $p['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                    </div>

                    <span class="text-sm font-medium text-steel font-sans leading-snug">
                        {{ $p['text'] }}
                    </span>
                </li>
            @endforeach
        </ul>

        <!-- 6 pilares de seguridad (móvil / tablet < 1024px) -->
        <div class="pilar-m lg:hidden mb-8" data-pilares-m>
            <div class="grid grid-cols-6 gap-1.5 sm:gap-2.5 mb-4" role="tablist" aria-label="Pilares de seguridad comercial">
                @foreach ($pilares as $i => $p)
                    <button type="button"
                            role="tab"
                            id="prov-pilar-tab-{{ $i }}"
                            aria-controls="prov-pilar-body-{{ $i }}"
                            aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                            tabindex="{{ $i === 0 ? '0' : '-1' }}"
                            aria-label="{{ $p['text'] }}"
                            data-pilar-tab
                            class="pilar-tab metric-card-interactive py-2.5 flex items-center justify-center cursor-pointer {{ $i === 0 ? 'is-active' : '' }}">
                        <div class="icon-box w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-construction/10 border border-construction/30 flex items-center justify-center">
                            <i data-lucide="{{ $p['icon'] }}" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                        </div>
                    </button>
                @endforeach
            </div>

            <div class="pilar-panel metric-card-interactive relative p-5 text-left" data-pilar-panel>
                <span class="pilar-beak" aria-hidden="true"></span>

                <div class="pilar-stack">
                    @foreach ($pilares as $i => $p)
                        <div id="prov-pilar-body-{{ $i }}"
                             role="tabpanel"
                             aria-labelledby="prov-pilar-tab-{{ $i }}"
                             data-pilar-body
                             class="pilar-body {{ $i === 0 ? 'is-active' : '' }}">
                            <span class="block text-[11px] font-stats font-bold tracking-widest uppercase text-construction mb-1">
                                Pilar {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <p class="text-sm sm:text-base font-semibold text-steel font-heading leading-snug">
                                {{ $p['text'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="pilar-bar" aria-hidden="true"><span></span></div>
            </div>
        </div>

        <p class="text-xs text-center text-carbon/60 font-sans max-w-3xl mx-auto leading-relaxed">
            Antes de comprar, vender, contratar, otorgar crédito o realizar pagos, cada empresa debe verificar directamente RUC, experiencia, capacidad, referencias, garantías y condiciones comerciales. Los datos y cotizaciones recibidos deben utilizarse únicamente para el requerimiento comunicado.
        </p>
    </div>
</section>
