@php
    $beneficios = [
        ['icon' => 'search', 'text' => 'Acceder a requerimientos publicados por empresas del sector'],
        ['icon' => 'send',   'text' => 'Responder a publicaciones relacionadas con tu especialidad'],
        ['icon' => 'link-2', 'text' => 'Conectar directamente con empresas y reclutadores'],
        ['icon' => 'eye',    'text' => 'Dar visibilidad a tu experiencia profesional'],
    ];
@endphp

<section id="profesionales" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="profesionales-title">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="user-check" class="w-4 h-4" aria-hidden="true"></i>
                Para Profesionales
            </span>
            <h2 id="profesionales-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                Convierte tu experiencia en <span class="text-construction">nuevas oportunidades profesionales</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8 text-left">
            @foreach ($beneficios as $b)
                <div class="relative p-5 metric-card-interactive slide-card-left flex items-start gap-4">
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

        <p class="text-xs text-center text-carbon/60 font-sans max-w-3xl mx-auto leading-relaxed">
            Algunas publicaciones pueden corresponder a licitaciones o expresiones de interés y no representan una contratación confirmada. La empresa responsable realiza su propio proceso de evaluación y selección.
        </p>
    </div>
</section>
