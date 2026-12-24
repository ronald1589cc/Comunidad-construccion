@php
    $soluciones = [
        ['icon' => 'search',      'text' => 'Encontrar socio para licitación'],
        ['icon' => 'users',       'text' => 'Completar plantel profesional'],
        ['icon' => 'briefcase',   'text' => 'Identificar inversionista'],
        ['icon' => 'truck',       'text' => 'Solicitar cotizaciones'],
        ['icon' => 'file-text',   'text' => 'Buscar proveedores'],
        ['icon' => 'link',        'text' => 'Encontrar subcontratistas'],
        ['icon' => 'dollar-sign', 'text' => 'Compartir oportunidades'],
        ['icon' => 'target',      'text' => 'Formar alianzas'],
    ];

    $flujo = [
        'Licitación identificada',
        'Socio encontrado',
        'Equipo técnico completado',
        'Proveedores cotizados',
        'Propuesta presentada',
        'Proyecto ejecutado',
    ];
@endphp
<section id="ecosistema" class="w-full py-12 md:py-16 lg:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="ecosistema-title">
    <div class="ecosistema-layout max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-[minmax(0,1.9fr)_minmax(0,1fr)] gap-0 lg:gap-8 items-center">

        <!-- Columna izquierda: encabezado + 8 soluciones -->
        <div class="text-center lg:text-left">
            <div class="mb-5 lg:mb-8 fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                    <i data-lucide="network" class="w-4 h-4" aria-hidden="true"></i>
                    Ecosistema
                </span>
                <h2 id="ecosistema-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold mb-4 text-steel font-heading tracking-tight leading-tight max-w-2xl mx-auto lg:mx-0">
                    Todo lo que una empresa necesita para <span class="text-construction">competir y ejecutar</span> un proyecto.
                </h2>
                <p class="text-sm max-w-xl mx-auto lg:mx-0 text-carbon/80 font-sans leading-relaxed">
                    Una empresa puede encontrar, dentro del mismo ecosistema, el socio, el profesional y el proveedor que necesita en menos de 1 hora.
                </p>
            </div>

            <!-- Pestañas: solo móvil y tablet (las activa ecosistema.js) -->
            <div class="eco-tabs" role="tablist" aria-label="Contenido del ecosistema">
                <button type="button" role="tab" id="eco-tab-soluciones" class="eco-tab font-heading"
                        aria-controls="eco-panel-soluciones" aria-selected="true" data-eco-tab="soluciones">
                    <i data-lucide="layout-grid" class="w-4 h-4" aria-hidden="true"></i>
                    Soluciones
                </button>
                <button type="button" role="tab" id="eco-tab-flujo" class="eco-tab font-heading"
                        aria-controls="eco-panel-flujo" aria-selected="false" tabindex="-1" data-eco-tab="flujo">
                    <i data-lucide="workflow" class="w-4 h-4" aria-hidden="true"></i>
                    Flujo
                </button>
            </div>

            <div id="eco-panel-soluciones" class="eco-panel is-active" data-eco-panel="soluciones">
            <ul role="list" data-ecosistema-grid
                class="grid grid-cols-2 md:grid-cols-4 gap-3 list-none p-0 m-0">
                @foreach ($soluciones as $s)
                    <li class="relative px-3 py-3 metric-card-interactive slide-card-left flex flex-col items-center justify-center text-center min-h-24">
                        <span class="blueprint-corner" aria-hidden="true"></span>

                        <div class="icon-box w-8 h-8 rounded-lg bg-construction/10 border border-construction/30 flex items-center justify-center mb-2">
                            <i data-lucide="{{ $s['icon'] }}" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                        </div>
                        <p class="text-xs sm:text-sm font-medium text-steel font-sans leading-snug">
                            {{ $s['text'] }}
                        </p>
                    </li>
                @endforeach
            </ul>
            </div>
        </div>

        <!-- Columna derecha: flujo del proyecto -->
        <div id="eco-panel-flujo" data-eco-panel="flujo" class="eco-panel flow-col slide-card-left w-full max-w-md mx-auto lg:max-w-none text-left">
            <p class="flow-title flex items-center justify-center gap-3 text-sm md:text-base font-bold font-heading text-steel text-center mb-5">
                <span class="icon-box w-7 h-7 rounded-lg bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                    <i data-lucide="workflow" class="w-4 h-4 text-construction" aria-hidden="true"></i>
                </span>
                Flujo del proyecto
            </p>
            <ol role="list" class="flow-list flex flex-col gap-4 list-none p-0 m-0">
                @foreach ($flujo as $i => $paso)
                    <li class="flow-step {{ $loop->last ? 'flow-step--final' : '' }}" style="--i: {{ $i }}">
                        <span class="flow-num text-xs font-bold font-stats">
                            @if ($loop->last)
                                <i data-lucide="check" class="w-4 h-4" aria-hidden="true"></i>
                            @else
                                {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            @endif
                        </span>
                        <span class="flow-text text-xs sm:text-sm font-medium text-steel font-sans leading-snug">
                            {{ $paso }}
                        </span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>