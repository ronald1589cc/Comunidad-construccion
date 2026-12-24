@php
    $full = [
        'linkedin' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="#0A66C2" d="M22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/><path fill="#fff" d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452z"/></svg>',
        'twitter' => '<svg viewBox="0 0 16 16" aria-hidden="true" focusable="false" fill="#000"><path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z"/></svg>',
        'whatsapp' => '<svg viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path fill="#4CAF50" d="M90 375A205 205 0 1 1 145 427L62 450Z"/><path fill="#fff" transform="translate(112 96) scale(12)" d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>',
        'gmail' => '<svg viewBox="0 0 275 275" aria-hidden="true" focusable="false" stroke-linejoin="round" stroke-linecap="round"><rect x="8" y="30" width="259" height="200" rx="20" fill="#F5F5F5"/><path fill="#F44336" d="M14 62V212a10 10 0 0 0 10 10H44V103Z"/><path fill="#C62828" d="M261 62V212a10 10 0 0 1-10 10H231V103Z"/><path fill="#F44336" stroke="#37474F" stroke-width="9" d="M14 42L137 128L261 42V82L137 170L14 82Z"/><rect x="8" y="30" width="259" height="200" rx="20" fill="none" stroke="#37474F" stroke-width="10"/><path stroke="#37474F" stroke-width="9" fill="none" d="M44 103V222M231 103V222"/></svg>',
    ];
    $canales = [
        [
            'icon' => 'linkedin',
            'color' => '#0A66C2',
            'title' => 'LinkedIn',
            'text' => 'Sigue las novedades y oportunidades de la comunidad.',
            'href' => 'https://www.linkedin.com/company/construction-ai-community/',
            'label' => 'Seguir',
            'external' => true,
        ],
        [
            'icon' => 'gmail',
            'color' => '#EA4335',
            'title' => 'Email',
            'text' => 'Escríbenos para consultas, alianzas o información.',
            'href' => 'mailto:comunidad@bancodelaconstruccion.com',
            'label' => 'Enviar',
            'external' => false,
        ],
        [
            'icon' => 'whatsapp',
            'color' => '#25D366',
            'title' => 'WhatsApp',
            'text' => 'Habla directamente con nuestro equipo.',
            'href' => 'https://wa.link/swivav',
            'label' => 'Contactar',
            'external' => true,
            'aria' => 'Contactar por WhatsApp con la Comunidad de la Construcción AI',
        ],
    ];
@endphp
<section id="contacto" class="w-full py-20 md:py-24 px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="contacto-title">
    <div class="max-w-6xl mx-auto relative grid grid-cols-1 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] gap-10 lg:gap-8 items-center">

        <!-- Visual -->
        <div class="contacto-visual fade-up lg:order-2" aria-hidden="true">
            <span class="contacto-orbit"></span>
            <span class="contacto-orbit contacto-orbit--2"></span>
            <span class="contacto-orbit contacto-orbit--3"></span>

            <div class="contacto-phone">
                <div class="contacto-phone__notch"></div>
                <div class="contacto-phone__screen">
                    <img src="{{ asset('img/home/contacto.webp') }}" alt="" class="contacto-phone__img" width="896" height="1200" loading="lazy" decoding="async">
                </div>
            </div>

            <span class="contacto-chip contacto-chip--linkedin contacto-chip--full">{!! $full['linkedin'] !!}</span>
            <span class="contacto-chip contacto-chip--twitter contacto-chip--full">{!! $full['twitter'] !!}</span>
            <span class="contacto-chip contacto-chip--mail contacto-chip--full">{!! $full['gmail'] !!}</span>
            <span class="contacto-chip contacto-chip--whatsapp contacto-chip--full">{!! $full['whatsapp'] !!}</span>
        </div>

        <!-- Contenido -->
        <div class="contacto-content min-w-0 lg:order-1">
            <div class="contacto-head text-center lg:text-left mb-8 md:mb-10 fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                    <i data-lucide="phone-log" class="w-3.5 h-3.5" aria-hidden="true"></i>
                    Contacto
                </span>
                <h2 id="contacto-title" class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-steel font-heading tracking-tight leading-[1.08]">
                    Conecta con nuestra <span class="block text-construction">comunidad</span>
                </h2>
                <p class="contacto-lead mt-4 text-base md:text-lg text-carbon/80 font-sans leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Elige el canal que prefieras y mantente en contacto con nosotros.
                </p>
            </div>

            <div class="contacto-panel">
            <ul role="list" data-contacto-grid
                class="contacto-grid grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 list-none p-0 m-0">
                @foreach ($canales as $c)
                    <li class="relative p-6 metric-card-interactive slide-card-left flex flex-col items-center text-center" style="--brand: {{ $c['color'] }};">
                        <span class="blueprint-corner" aria-hidden="true"></span>

                        <div class="icon-box w-12 h-12 rounded-xl flex items-center justify-center shrink-0 mb-3">
                            <span class="contacto-full-icon contacto-full-icon--{{ $c['icon'] }}">{!! $full[$c['icon']] !!}</span>
                        </div>
                        <h3 class="font-bold text-base text-steel font-heading mb-2">{{ $c['title'] }}</h3>

                        <p class="text-sm mb-6 flex-1 text-carbon/80 font-sans leading-relaxed">
                            {{ $c['text'] }}
                        </p>

                        <div class="card-action mt-auto">
                            <x-button
                                :href="$c['href']"
                                size="sm"
                                :target="$c['external'] ? '_blank' : null"
                                :rel="$c['external'] ? 'noopener noreferrer' : null"
                                :aria-label="$c['aria'] ?? null"
                            >
                                {{ $c['label'] }}
                            </x-button>
                        </div>
                    </li>
                @endforeach
            </ul>

                <!-- Controles del slider (solo móvil) -->
                <div class="contacto-controls">
                    <div class="contacto-nav">
                        <button type="button" class="contacto-btn" data-contacto-prev aria-label="Canal anterior">&#8249;</button>
                        <div class="contacto-dots">
                            @foreach ($canales as $c)
                                <button type="button" class="contacto-dot" data-contacto-dot aria-label="Ver {{ $c['title'] }}"></button>
                            @endforeach
                        </div>
                        <button type="button" class="contacto-btn" data-contacto-next aria-label="Canal siguiente">&#8250;</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>