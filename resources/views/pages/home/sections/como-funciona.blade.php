@php
    $pasos = [
        ['icon' => 'mouse-pointer-click', 'title' => 'Selecciona una comunidad', 'text' => 'Elige la red que corresponde a tu necesidad.'],
        ['icon' => 'file-text',           'title' => 'Completa tu solicitud',    'text' => 'Completa tu solicitud con los detalles necesarios.'],
        ['icon' => 'shield-check',        'title' => 'Validamos tu perfil',      'text' => 'Revisamos tu identidad y relación con el sector.'],
        ['icon' => 'mail-check',          'title' => 'Recibe acceso',            'text' => 'Una vez aprobada tu solicitud, recibirás el enlace correspondiente.'],
        ['icon' => 'message-circle',      'title' => 'Conecta y participa',      'text' => 'Publica oportunidades, encuentra aliados y conversa directamente con otros miembros.'],
    ];
@endphp
<section id="como-funciona" class="w-full py-20 md:py-24 px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="como-funciona-title">
    <div class="max-w-6xl mx-auto grid lg:grid-cols-[5fr_7fr] gap-10 lg:gap-14 items-center">

        <div class="text-center lg:text-left fade-up lg:pb-12">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-6 shadow-2xs">
                <i data-lucide="zap" class="w-4 h-4" aria-hidden="true"></i>
                Cómo funciona
            </span>
            <h2 id="como-funciona-title" class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                Conectar 10x más rápido con aliados confiables
                <span class="text-construction">ahora es simple.</span>
            </h2>
        </div>

        <ol role="list" data-pasos class="flex flex-col gap-2.5 list-none p-0 m-0">
            @foreach ($pasos as $i => $p)
                <li class="relative px-4 sm:px-5 py-2.5 metric-card-interactive slide-card-left flex items-center gap-4 text-left">
                    <span class="blueprint-corner" aria-hidden="true"></span>

                    <span class="step-num shrink-0 w-9 h-9 bg-construction text-white flex items-center justify-center font-bold text-sm font-stats">
                        <span class="step-num-text">{{ $i + 1 }}</span>
                        <i data-lucide="{{ $p['icon'] }}" class="step-num-icon" aria-hidden="true"></i>
                    </span>

                    <div class="flex-1">
                        <h3 class="font-bold text-base text-steel font-heading leading-tight">
                            {{ $p['title'] }}
                        </h3>
                        <p class="text-[13px] text-carbon/80 font-sans leading-snug">
                            {{ $p['text'] }}
                        </p>
                    </div>
                    <i data-lucide="chevron-right" class="step-chevron w-5 h-5 shrink-0" aria-hidden="true"></i>
                </li>
            @endforeach
        </ol>
    </div>
</section>