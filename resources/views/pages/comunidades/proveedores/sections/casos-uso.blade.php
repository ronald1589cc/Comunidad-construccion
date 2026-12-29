@php
    $casos = [
        [
            'num'   => '01',
            'icon'  => 'calculator',
            'title' => 'Empresa que necesita cotizar y programar compra para una obra',
            'desc'  => 'Una contratista prepara una propuesta y necesita cotizar para una futura compra con el proveedor que cotiza.',
        ],
        [
            'num'   => '02',
            'icon'  => 'zap',
            'title' => 'Constructora que necesita comprar hoy',
            'desc'  => 'Una empresa requiere comprar o contratar materiales o servicios hoy mismo para atender una urgencia en obra.',
        ],
        [
            'num'   => '03',
            'icon'  => 'trending-up',
            'title' => 'Proveedor que busca oportunidades comerciales',
            'desc'  => 'Un proveedor registra su empresa para responder a requerimientos relacionados con sus productos, servicios o cobertura geográfica.',
        ],
    ];
@endphp

<section id="casos-uso" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="casos-uso-title">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="git-branch" class="w-4 h-4" aria-hidden="true"></i>
                Casos de Uso
            </span>
            <h2 id="casos-uso-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight mb-3">
                Ejemplos de conexiones <span class="text-construction">que pueden generarse</span>
            </h2>
            <p class="text-sm md:text-base text-carbon/80 font-sans leading-relaxed">
                Estos son escenarios ilustrativos de cómo empresas y proveedores pueden usar la comunidad.
            </p>
        </div>

        <div class="cd-viewport mb-8">
            <div class="cd-track grid grid-cols-1 lg:grid-cols-3 gap-5 lg:gap-6">
                @foreach ($casos as $caso)
                    <div class="proveedores-carousel-item proveedores-editorial-card relative p-5 sm:p-6 md:p-8 metric-card-interactive slide-card-left flex flex-col text-left">
                        <span class="blueprint-corner" aria-hidden="true"></span>

                        <div class="flex items-center justify-between mb-5">
                            <span class="card-num text-xl font-bold font-stats tracking-wider">{{ $caso['num'] }}</span>
                            <div class="icon-box w-10 h-10 rounded-lg bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $caso['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                            </div>
                        </div>

                        <h3 class="font-heading font-bold text-lg text-steel mb-3 leading-tight">
                            {{ $caso['title'] }}
                        </h3>

                        <p class="text-sm text-carbon/80 font-sans leading-relaxed flex-1">
                            {{ $caso['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <p class="text-xs text-center text-carbon/60 font-sans max-w-2xl mx-auto">
            Los ejemplos son ilustrativos. Cada compra, venta, cotización o contratación depende de la evaluación independiente entre las partes.
        </p>
    </div>
</section>
