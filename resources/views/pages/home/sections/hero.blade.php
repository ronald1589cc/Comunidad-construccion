@php
    $slides = [
        [
            'image' => 'img/portada/portada-1.webp',
            'title' => 'Encuentra socios, profesionales y proveedores verificados para ganar licitaciones',
            'text'  => 'Conectamos constructoras, consultoras, profesionales titulados, inversionistas y proveedores en tres comunidades para el sector construcción en Perú.',
        ],
        // TODO: textos de ejemplo (basados en tu contenido actual). Cámbialos por los definitivos.
        [
            'image' => 'img/portada/portada-2.webp',
            'title' => 'Tres comunidades, un solo ecosistema verificado',
            'text'  => 'Constructoras, consultoras, profesionales titulados, inversionistas y proveedores conectados para el sector construcción en Perú.',
        ],
        [
            'image' => 'img/portada/portada-3.webp',
            'title' => 'Socios y proveedores en los que puedes confiar',
            'text'  => 'Arma tu equipo para cada licitación con miembros verificados y reduce el riesgo en tus proyectos.',
        ],
        [
            'image' => 'img/portada/portada-4.webp',
            'title' => 'Oportunidades reales para crecer en construcción',
            'text'  => 'Únete gratis a una red que ya está conectada con proyectos del sector en toda Latinoamérica.',
        ],
    ];
@endphp

<section id="hero" class="hs relative w-full" aria-roledescription="carousel" aria-label="Portada">

    <!-- Fondos: una imagen por slide (las transiciones se hacen sobre estos) -->
    <div class="hs-bgs" aria-hidden="true">
        @foreach ($slides as $slide)
            <div class="hs-bgimg {{ $loop->first ? 'is-current' : '' }}">
                @if ($loop->first)
                    <img src="{{ asset($slide['image']) }}" alt="" width="1920" height="1080"
                        fetchpriority="high" decoding="async">
                @else
                    <img data-src="{{ asset($slide['image']) }}" alt="" width="1920" height="1080" decoding="async">
                @endif
            </div>
        @endforeach
    </div>
    <div class="hs-fx" aria-hidden="true"></div>

    <!-- Capas de texto: una por slide -->
    @foreach ($slides as $slide)
        @php $tag = $loop->first ? 'h1' : 'h2'; @endphp
        <div class="hs-slide {{ $loop->first ? 'is-active' : '' }}" @if (!$loop->first) aria-hidden="true" @endif>
            <div class="hs-stage">
                <div class="hs-group">
                    <div class="hs-panel"></div>
                    <div class="hs-panel hs-panel-2 {{ $loop->odd ? 'is-up' : 'is-down' }}"></div>

                    <div class="hs-content">
                        <div class="hs-badge">
                            <span class="hs-clip"><span class="hs-mv">
                                <span class="inline-block px-4 py-1.5 rounded-full border border-construction/40 bg-white text-construction font-semibold font-sans">
                                    Ecosistema verificado de la construcción en Latinoamérica
                                </span>
                            </span></span>
                        </div>

                        <{{ $tag }} class="hs-title font-extrabold tracking-tight text-steel font-heading">
                            <span class="hs-clip"><span class="hs-mv">{{ $slide['title'] }}</span></span>
                        </{{ $tag }}>

                        <p class="hs-sub text-carbon font-sans font-medium">
                            <span class="hs-clip"><span class="hs-mv">{{ $slide['text'] }}</span></span>
                        </p>

                        <div class="hs-btns"><div class="hs-mv hs-btns-in">
                            <x-button href="https://wa.link/swivav" target="_blank" rel="noopener noreferrer" size="xl">
                                Acceder gratis
                            </x-button>
                            <x-button href="https://chat.whatsapp.com/KNEJCZ3kjupHhvEIl6mK8z" target="_blank" rel="noopener noreferrer" variant="secondary" size="xl" class="bg-white/80 hover:!bg-steel">
                                Explorar comunidades
                            </x-button>
                        </div></div>

                        <p class="hs-stats text-carbon/75 font-sans font-medium">
                            <span class="hs-clip"><span class="hs-mv">
                                <span class="hs-stat-num font-stats font-bold text-construction">US$55M+</span> en proyectos,
                                <span class="hs-stat-num font-stats font-bold text-construction">2,500+</span> miembros verificados.
                            </span></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Indicadores -->
    <div role="group" id="hero-slide-dots" class="absolute inset-x-0 bottom-6 z-10 flex items-center justify-center gap-2 pointer-events-auto" aria-label="Controles del carrusel de portada">
        @foreach ($slides as $slide)
            <button type="button" data-slide="{{ $loop->index }}" aria-label="Foto {{ $loop->iteration }}"
                aria-current="{{ $loop->first ? 'true' : 'false' }}"
                class="hero-dot h-2 rounded-full transition-all cursor-pointer {{ $loop->first ? 'w-7 bg-construction' : 'w-2 bg-steel/30 hover:bg-construction/60' }}"></button>
        @endforeach
    </div>
</section>