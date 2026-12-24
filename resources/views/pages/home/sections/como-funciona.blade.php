@php
    $pasos = [
        ['icon' => 'mouse-pointer-click', 'title' => 'Selecciona una comunidad', 'text' => 'Elige la red que corresponde a tu necesidad.'],
        ['icon' => 'file-text',           'title' => 'Completa tu solicitud',    'text' => 'Completa tu solicitud con los detalles necesarios.'],
        ['icon' => 'shield-check',        'title' => 'Validamos tu perfil',      'text' => 'Revisamos tu identidad y relación con el sector.'],
        ['icon' => 'mail-check',          'title' => 'Recibe acceso',            'text' => 'Una vez aprobada tu solicitud, recibirás el enlace correspondiente.'],
        ['icon' => 'message-circle',      'title' => 'Conecta y participa',      'text' => 'Publica oportunidades, encuentra aliados y conversa directamente con otros miembros.'],
    ];

    $duracion = 5000;
@endphp
<section id="como-funciona" class="w-full py-20 md:py-24 px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="como-funciona-title">
    <div class="max-w-6xl mx-auto grid lg:grid-cols-[5fr_7fr] gap-10 lg:gap-14 items-center">

        <div class="text-center lg:text-left fade-up lg:pb-12">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-6 shadow-2xs">
                <i data-lucide="zap" class="w-4 h-4" aria-hidden="true"></i>
                Cómo funciona
            </span>

            <h2 id="como-funciona-title" class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                Conectar 10x más rápido con aliados confiables
                <span class="text-construction">ahora es simple.</span>
            </h2>
        </div>

        <!-- ESCRITORIO (lg+): lista original, sin cambios -->
        <ol role="list" data-pasos class="hidden lg:flex flex-col gap-2.5 list-none p-0 m-0">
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

        <!-- MÓVIL / TABLET (< lg): fila de 5 pasos + panel único con pico y autoavance -->
        <div class="paso-m relative lg:hidden" data-pasos-m style="--paso-ms: {{ $duracion }}ms">

            <div role="tablist" aria-label="Pasos para unirte" class="grid grid-cols-5 gap-2 sm:gap-4">
                @foreach ($pasos as $i => $p)
                    <div role="tab"
                         id="paso-tab-{{ $i }}"
                         aria-controls="paso-body-{{ $i }}"
                         aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                         aria-label="Paso {{ $i + 1 }}: {{ $p['title'] }}"
                         tabindex="{{ $i === 0 ? '0' : '-1' }}"
                         data-paso-tab
                         class="paso-tab relative metric-card-interactive slide-card-left flex items-center justify-center w-13 h-13 mx-auto {{ $i === 0 ? 'is-active' : '' }}">
                        <span class="step-num shrink-0 w-10 h-10 bg-construction text-white flex items-center justify-center font-bold text-sm font-stats">
                            <span class="step-num-text">{{ $i + 1 }}</span>
                            <i data-lucide="{{ $p['icon'] }}" class="step-num-icon" aria-hidden="true"></i>
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="paso-panel relative metric-card-interactive slide-card-left mt-5 px-5 py-6 text-left" data-paso-panel>
                <span class="blueprint-corner" aria-hidden="true"></span>
                <span class="paso-beak" aria-hidden="true"></span>
                <span class="paso-bar" aria-hidden="true"><span></span></span>

                <div class="paso-stack">
                    @foreach ($pasos as $i => $p)
                        <div role="tabpanel"
                             id="paso-body-{{ $i }}"
                             aria-labelledby="paso-tab-{{ $i }}"
                             data-paso-body
                             class="paso-body {{ $i === 0 ? 'is-active' : '' }}">
                            <p class="text-xs font-stats font-bold text-construction mb-3">
                                Paso {{ $i + 1 }} de {{ count($pasos) }}
                            </p>
                            <h3 class="font-bold text-[15px] text-steel font-heading leading-tight">
                                {{ $p['title'] }}
                            </h3>
                            <p class="text-[13px] text-carbon/80 font-sans leading-snug mt-3">
                                {{ $p['text'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="paso-nav">
                    <button type="button" data-paso-nav="prev" class="paso-nav-btn paso-nav-prev">
                        <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
                        Anterior
                    </button>
                    <button type="button" data-paso-nav="next" class="paso-nav-btn paso-nav-next">
                        Siguiente
                        <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>