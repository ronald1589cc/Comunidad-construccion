@php
    $pilares = [
        ['icon' => 'shield-check', 'text' => 'Identidad revisada'],
        ['icon' => 'user',         'text' => 'Perfil profesional o empresarial'],
        ['icon' => 'eye',          'text' => 'Moderación activa y cero SPAM'],
        ['icon' => 'book-open',    'text' => 'Normas de convivencia y transparencia'],
        ['icon' => 'flag',         'text' => 'Reporte de conductas inapropiadas'],
        ['icon' => 'lock',         'text' => 'Protección de la confianza de la red'],
    ];

    // Tiempo (ms) que permanece cada pilar en el autoavance móvil.
    $duracion = 4500;
@endphp
<section id="seguridad" class="w-full py-20 md:py-24 px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="seguridad-title">
    <div class="max-w-6xl mx-auto relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-[1fr_1.6fr] items-center gap-10 mb-10">
            <div class="security-visual fade-up order-2 md:order-1">
                <svg viewBox="4 2 332 216" class="security-shield" role="img" aria-label="Seguridad de la comunidad">
                    <defs>
                        <clipPath id="seguridad-escudo">
                            <path d="M53 8 H327 Q330 8 330 11 V169 Q330 172 327.88 174.12 L292.12 209.88 Q290 212 287 212 H13 Q10 212 10 209 V51 Q10 48 12.12 45.88 L47.88 10.12 Q50 8 53 8 Z"/>
                        </clipPath>
                    </defs>
                    <image href="{{ asset('img/home/seguridad.webp') }}" x="10" y="8" width="320" height="204"
                        preserveAspectRatio="xMidYMid slice" clip-path="url(#seguridad-escudo)"/>
                    <path class="shield-border" d="M53 8 H327 Q330 8 330 11 V169 Q330 172 327.88 174.12 L292.12 209.88 Q290 212 287 212 H13 Q10 212 10 209 V51 Q10 48 12.12 45.88 L47.88 10.12 Q50 8 53 8 Z"/>
                </svg>
            </div>

            <div class="text-center md:text-left fade-up order-1 md:order-2">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                    <i data-lucide="lock" class="w-4 h-4" aria-hidden="true"></i>
                    Seguridad
                </span>
                <h2 id="seguridad-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold mb-0 md:mb-6 text-steel font-heading tracking-tight leading-tight max-w-2xl mx-auto md:mx-0">
                    Una comunidad abierta a oportunidades, pero cerrada a <span class="text-construction">perfiles no identificados.</span>
                </h2>
                <p class="hidden md:block text-sm max-w-2xl text-carbon/80 font-sans leading-relaxed">
                    Revisamos la identidad y la relación profesional o empresarial de cada solicitante. Esta validación no representa una auditoría técnica, financiera, legal ni comercial. Cada miembro debe realizar su propia evaluación antes de establecer acuerdos.
                </p>
            </div>
        </div>

        <!-- 6 pilares de seguridad · ESCRITORIO (lg+): grid original, sin cambios -->
        <ul role="list" data-seguridad-grid
            class="hidden lg:grid grid-cols-3 gap-4 list-none p-0 m-0 mb-12">
            @foreach ($pilares as $p)
                <li class="relative py-3 pl-4 pr-6 metric-card-interactive slide-card-left flex items-center gap-3 text-left">
                    <span class="blueprint-corner" aria-hidden="true"></span>
                    <div class="icon-box w-10 h-10 rounded-full bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $p['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                    </div>
                    <span class="text-sm font-medium text-steel font-sans max-w-52">{{ $p['text'] }}</span>
                </li>
            @endforeach
        </ul>

        <!-- 6 pilares de seguridad · MÓVIL / TABLET (< lg): fila de íconos + panel con pico y autoavance -->
        <div class="pilar-m relative lg:hidden mb-10" data-pilares-m style="--pilar-ms: {{ $duracion }}ms">

            <div role="tablist" aria-label="Pilares de seguridad" class="grid grid-cols-6 gap-1.5 sm:gap-3">
                @foreach ($pilares as $i => $p)
                    <div role="tab"
                         id="pilar-tab-{{ $i }}"
                         aria-controls="pilar-body-{{ $i }}"
                         aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                         aria-label="{{ $p['text'] }}"
                         tabindex="{{ $i === 0 ? '0' : '-1' }}"
                         data-pilar-tab
                         class="pilar-tab relative metric-card-interactive slide-card-left flex items-center justify-center py-2.5 {{ $i === 0 ? 'is-active' : '' }}">
                        <div class="icon-box w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $p['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pilar-panel relative metric-card-interactive slide-card-left mt-3.5 px-4 py-4 text-left" data-pilar-panel>
                <span class="blueprint-corner" aria-hidden="true"></span>
                <span class="pilar-beak" aria-hidden="true"></span>
                <span class="pilar-bar" aria-hidden="true"><span></span></span>

                <div class="pilar-stack">
                    @foreach ($pilares as $i => $p)
                        <div role="tabpanel"
                             id="pilar-body-{{ $i }}"
                             aria-labelledby="pilar-tab-{{ $i }}"
                             data-pilar-body
                             class="pilar-body flex items-center gap-3 {{ $i === 0 ? 'is-active' : '' }}">
                            <div class="icon-box w-10 h-10 rounded-full bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $p['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                            </div>
                            <span class="text-[15px] font-medium text-steel font-sans leading-snug">{{ $p['text'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Cita -->
        <blockquote class="security-quote relative z-10 -mx-6 px-6 py-0 lg:py-6 text-center">
            <p class="hidden md:block w-full text-base md:text-lg lg:text-xl font-semibold text-steel font-heading leading-snug">
                «Buscamos construir la red más grande, confiable, segura e innovadora de Latinoamérica.»
            </p>

            <ul role="list" class="flex flex-wrap justify-center gap-3 mt-0 md:mt-3 list-none p-0">
                @foreach (['shield-check' => 'Confiable', 'lock' => 'Segura', 'lightbulb' => 'Innovadora'] as $icono => $palabra)
                    <li class="inline-flex items-center gap-2 px-4 py-0.5 rounded-full border border-construction text-steel text-sm font-sans bg-white">
                        <i data-lucide="{{ $icono }}" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                        {{ $palabra }}
                    </li>
                @endforeach
            </ul>
        </blockquote>
    </div>
</section>