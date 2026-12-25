@php
    $problemas = [
        ['icon' => 'briefcase', 'text' => 'Experiencia en proyectos y obras similares'],
        ['icon' => 'award',     'text' => 'Especialidades y acreditaciones técnicas requeridas (ISOS, etc.)'],
        ['icon' => 'truck',     'text' => 'Capacidad operativa suficiente'],
        ['icon' => 'map-pin',   'text' => 'Presencia regional específica'],
        ['icon' => 'wallet',    'text' => 'Capacidad financiera y acceso a cartas fianzas'],
        ['icon' => 'users',     'text' => 'Profesionales clave y experiencia en OxI'],
    ];
@endphp

<section id="problema" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="problema-title">
    <div class="max-w-6xl mx-auto">
        <!-- Cabecera + Contenedor Arco Arquitectónico -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center mb-12">
            <div class="lg:col-span-7 text-center lg:text-left fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                    <i data-lucide="alert-triangle" class="w-4 h-4" aria-hidden="true"></i>
                    El Desafío
                </span>
                <h2 id="problema-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight mb-6">
                    Una empresa no siempre puede cumplir sola <span class="text-construction">todos los requisitos</span> de una licitación.
                </h2>

                <blockquote class="consorcios-quote p-5 md:p-6 text-left">
                    <p class="text-sm md:text-base font-semibold text-steel font-heading leading-relaxed">
                        La comunidad permite publicar una necesidad específica y conectar de forma directa con empresas interesadas en evaluar una alianza.
                    </p>
                </blockquote>
            </div>

            <!-- Contenedor de imagen Arco Arquitectónico -->
            <div class="lg:col-span-5 fade-up">
                <div class="consorcios-img-slot consorcios-shape-arch slide-card-left w-full max-w-sm mx-auto h-52 sm:h-64 md:h-72">
                    {{-- Reemplazar por imagen propia de Consorcios - El Desafío --}}
                    <img src="{{ asset('img/home/comunidades-1.webp') }}" alt="Requisitos técnicos y financieros en licitaciones" loading="lazy">
                </div>
            </div>
        </div>

        <!-- 6 barreras en grilla horizontal 3x2 -->
        <ul role="list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 list-none p-0 m-0">
            @foreach ($problemas as $p)
                <li class="relative py-3.5 pl-3.5 pr-5 sm:py-4 sm:pl-4 sm:pr-6 metric-card-interactive slide-card-left flex items-center gap-3.5 text-left">
                    <span class="blueprint-corner" aria-hidden="true"></span>

                    <div class="icon-box w-10 h-10 rounded-lg bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $p['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                    </div>
                    <span class="text-sm font-medium text-steel font-sans leading-snug">
                        {{ $p['text'] }}
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
