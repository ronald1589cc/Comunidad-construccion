@php
    $categorias = [
        [
            'num' => '01',
            'icon' => 'box',
            'title' => 'Materiales y bienes',
            'items' => [
                'Cemento, concreto y agregados',
                'Acero y estructuras metálicas',
                'Tuberías y accesorios',
                'Material eléctrico y sanitario',
                'Acabados y revestimientos',
                'Equipos de seguridad y EPP',
                'Herramientas y suministros menores',
            ]
        ],
        [
            'num' => '02',
            'icon' => 'wrench',
            'title' => 'Servicios',
            'items' => [
                'Transporte y logística pesada',
                'Topografía y geodesia',
                'Ensayos y laboratorio de suelos',
                'Alquiler de maquinaria y equipos',
                'Mantenimiento electromecánico',
                'Servicios ambientales y seguridad',
                'Consultoría técnica y supervisión',
            ]
        ],
        [
            'num' => '03',
            'icon' => 'hard-hat',
            'title' => 'Subcontratos',
            'items' => [
                'Movimiento de tierras y excavaciones',
                'Concreto armado y estructuras',
                'Instalaciones eléctricas y sanitarias',
                'Obras viales, pavimentos y pistas',
                'Montaje de estructuras metálicas',
                'Pintura y acabados especializados',
                'Partidas técnicas complementarias',
            ]
        ],
    ];
@endphp

<section id="categorias" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="categorias-title">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="layers" class="w-4 h-4" aria-hidden="true"></i>
                Categorías de Suministro
            </span>
            <h2 id="categorias-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight mb-3">
                Categorías de <span class="text-construction">proveedores y subcontratos</span>
            </h2>
            <p class="text-sm md:text-base text-carbon/80 font-sans leading-relaxed">
                Publica o responde requerimientos relacionados con materiales, servicios, equipos, transporte y partidas especializadas de construcción.
            </p>
        </div>

        <div class="cd-viewport mb-8">
            <div class="cd-track grid grid-cols-1 lg:grid-cols-3 gap-5 lg:gap-6">
                @foreach ($categorias as $cat)
                    <div class="proveedores-carousel-item proveedores-editorial-card relative p-5 sm:p-6 md:p-8 metric-card-interactive slide-card-left flex flex-col text-left">
                        <span class="blueprint-corner" aria-hidden="true"></span>

                        <div class="flex items-center justify-between mb-5">
                            <div class="icon-box w-11 h-11 rounded-xl bg-construction/15 border border-construction/30 flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $cat['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                            </div>
                            <span class="card-num text-sm font-bold font-stats tracking-wider">{{ $cat['num'] }}</span>
                        </div>

                        <h3 class="font-heading font-bold text-lg text-steel mb-4 leading-tight">
                            {{ $cat['title'] }}
                        </h3>

                        <ul class="space-y-2 list-none p-0 m-0 flex-1 pt-4 border-t border-concrete/70">
                            @foreach ($cat['items'] as $item)
                                <li class="text-xs sm:text-sm text-carbon/80 font-sans leading-relaxed flex items-start gap-2">
                                    <span class="text-construction font-bold leading-tight select-none">•</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        <p class="text-xs text-center text-carbon/60 font-sans max-w-2xl mx-auto">
            Las categorías no representan inventario disponible. La disponibilidad depende de los miembros activos y de las respuestas recibidas.
        </p>
    </div>
</section>
