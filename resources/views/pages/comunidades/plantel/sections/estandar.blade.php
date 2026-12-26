@php
    $requisitos = [
        ['icon' => 'briefcase',      'text' => 'Tipo de oportunidad'],
        ['icon' => 'graduation-cap', 'text' => 'Profesión requerida'],
        ['icon' => 'building-2',     'text' => 'Tipo de proyecto'],
        ['icon' => 'map-pin',        'text' => 'Ubicación'],
        ['icon' => 'award',          'text' => 'Experiencia solicitada'],
        ['icon' => 'calendar',       'text' => 'Fecha límite'],
    ];
@endphp

<section id="estandar" class="w-full py-14 sm:py-16 md:py-20 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="standard-title">
    <div class="max-w-5xl mx-auto text-center">
        <div class="mb-10 md:mb-12 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="clipboard-check" class="w-4 h-4" aria-hidden="true"></i>
                Estándar de Publicación
            </span>
            <h2 id="standard-title" data-template-id="standard-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight max-w-2xl mx-auto">
                Toda publicación empresarial debe incluir <span class="text-construction">información clara</span>
            </h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-8">
            @foreach ($requisitos as $req)
                <div class="relative px-3.5 py-4 metric-card-interactive slide-card-left flex flex-col items-center justify-center text-center min-h-24">
                    <span class="blueprint-corner" aria-hidden="true"></span>
                    <div class="icon-box w-9 h-9 rounded-lg bg-construction/10 border border-construction/30 flex items-center justify-center mb-2.5 shrink-0">
                        <i data-lucide="{{ $req['icon'] }}" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                    </div>
                    <span class="text-xs sm:text-sm font-medium text-steel font-sans leading-snug">
                        {{ $req['text'] }}
                    </span>
                </div>
            @endforeach
        </div>

        <p data-template-id="standard-note" class="text-xs text-center text-carbon/60 font-sans max-w-2xl mx-auto leading-relaxed">
            Las empresas deben utilizar los datos de los profesionales únicamente para la oportunidad comunicada y respetar la confidencialidad de los documentos recibidos.
        </p>
    </div>
</section>
