@php
    $beneficios = [
        ['icon' => 'file-search', 'text' => 'Accede a requerimientos del sector construcción.'],
        ['icon' => 'send',        'text' => 'Responde a solicitudes relacionadas con tu oferta.'],
        ['icon' => 'users',       'text' => 'Conecta con contratistas y consultoras.'],
        ['icon' => 'map-pin',     'text' => 'Presenta tu cobertura, especialidad y capacidad.'],
        ['icon' => 'calculator',  'text' => 'Participa en cotizaciones para licitaciones, presupuestos y proyectos.'],
        ['icon' => 'handshake',   'text' => 'Genera relaciones comerciales directas.'],
    ];
@endphp

<section id="beneficios-proveedores" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="beneficios-proveedores-title">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="truck" class="w-4 h-4" aria-hidden="true"></i>
                Para Proveedores
            </span>
            <h2 id="beneficios-proveedores-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                Convierte tus productos y servicios en <span class="text-construction">nuevas oportunidades comerciales.</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4 mb-8 text-left">
            @foreach ($beneficios as $b)
                <div class="relative p-4 sm:p-5 metric-card-interactive slide-card-left flex items-start gap-3.5">
                    <span class="blueprint-corner" aria-hidden="true"></span>

                    <div class="icon-box w-10 h-10 rounded-lg bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $b['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                    </div>

                    <span class="text-sm font-medium text-steel font-sans leading-snug">
                        {{ $b['text'] }}
                    </span>
                </div>
            @endforeach
        </div>

        <p class="text-xs text-center text-carbon/60 font-sans max-w-2xl mx-auto">
            Una solicitud de cotización no constituye una orden de compra ni garantiza una futura contratación.
        </p>
    </div>
</section>
