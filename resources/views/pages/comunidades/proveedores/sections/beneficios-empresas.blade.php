@php
    $rubros = [
        ['icon' => 'box',          'text' => 'Materiales y suministros'],
        ['icon' => 'wrench',       'text' => 'Servicios especializados'],
        ['icon' => 'truck',        'text' => 'Alquiler de equipos'],
        ['icon' => 'map-pin',      'text' => 'Transporte y logística'],
        ['icon' => 'hard-hat',     'text' => 'Subcontratistas'],
        ['icon' => 'map',          'text' => 'Proveedores regionales'],
        ['icon' => 'file-text',    'text' => 'Cotizaciones para presupuestos'],
        ['icon' => 'check-square', 'text' => 'Recursos para proyectos'],
    ];
@endphp

<section id="beneficios-empresas" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="beneficios-empresas-title">
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center mb-10 md:mb-12">
            <div class="lg:col-span-7 text-center lg:text-left fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                    <i data-lucide="building-2" class="w-4 h-4" aria-hidden="true"></i>
                    Para Empresas
                </span>
                <h2 id="beneficios-empresas-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight mb-4">
                    Conseguir cotizaciones inmediatas puede definir la <span class="text-construction">viabilidad de una propuesta o proyecto.</span>
                </h2>
                <p class="text-sm md:text-base text-carbon/80 font-sans leading-relaxed mb-6 max-w-2xl mx-auto lg:mx-0">
                    Contratistas y consultoras necesitan comparar alternativas antes de cerrar un presupuesto, presentar una licitación o ejecutar una obra.
                </p>

                <blockquote class="proveedores-quote p-5 md:p-6 text-left">
                    <p class="text-sm md:text-base font-semibold text-steel font-heading leading-relaxed">
                        La comunidad permite publicar una necesidad específica y recibir respuestas directas de proveedores interesados.
                    </p>
                </blockquote>
            </div>

            <div class="lg:col-span-5 fade-up">
                <div class="proveedores-img-slot proveedores-shape-arch slide-card-left w-full max-w-sm mx-auto h-52 sm:h-64 md:h-72">
                    <img src="{{ asset('img/home/comunidades-3.webp') }}" alt="Empresas solicitando cotizaciones para obra" loading="lazy">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 sm:gap-4 mb-6 text-left">
            @foreach ($rubros as $r)
                <div class="relative p-4 sm:p-5 metric-card-interactive slide-card-left flex items-center gap-3">
                    <span class="blueprint-corner" aria-hidden="true"></span>

                    <div class="icon-box w-10 h-10 rounded-lg bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $r['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                    </div>

                    <span class="text-xs sm:text-sm font-medium text-steel font-sans leading-snug">
                        {{ $r['text'] }}
                    </span>
                </div>
            @endforeach
        </div>

        <p class="text-xs text-center text-carbon/60 font-sans max-w-2xl mx-auto">
            La disponibilidad depende de los miembros activos y de las respuestas recibidas.
        </p>
    </div>
</section>
