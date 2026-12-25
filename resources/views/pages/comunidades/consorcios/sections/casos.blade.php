@php
    $casos = [
        [
            'num' => '01',
            'icon' => 'hard-hat',
            'title' => 'Contratista que busca experiencia complementaria',
            'desc' => 'Una empresa identifica una licitación para la cual necesita complementar experiencia en una especialidad. Publica su requerimiento y recibe contactos de empresas interesadas en evaluar un consorcio.',
        ],
        [
            'num' => '02',
            'icon' => 'map-pinned',
            'title' => 'Consultora que busca socio regional',
            'desc' => 'Una consultora encuentra una oportunidad de supervisión o expediente técnico y busca una empresa con presencia regional o experiencia específica para evaluar una postulación conjunta.',
        ],
        [
            'num' => '03',
            'icon' => 'landmark',
            'title' => 'Empresa que explora Obras por Impuestos',
            'desc' => 'Una empresa privada, inversionista o ejecutor busca aliados técnicos, consultoras o empresas ejecutoras para evaluar proyectos bajo el mecanismo de Obras por Impuestos.',
        ],
    ];
@endphp

<section id="casos" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="casos-title">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-12 md:mb-14 fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <i data-lucide="git-branch" class="w-4 h-4" aria-hidden="true"></i>
                Casos de Conexión
            </span>
            <h2 id="casos-title" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight mb-3">
                Ejemplos de conexiones <span class="text-construction">que pueden generarse</span>
            </h2>
            <p class="text-sm md:text-base text-carbon/80 font-sans leading-relaxed">
                Estos son escenarios ilustrativos de cómo una empresa puede usar la comunidad.
            </p>
        </div>

        <div class="cd-viewport mb-8">
            <div class="cd-track grid grid-cols-1 lg:grid-cols-3 gap-5 lg:gap-6">
                @foreach ($casos as $caso)
                    <div class="consorcios-carousel-item consorcios-editorial-card relative p-5 sm:p-6 md:p-8 metric-card-interactive slide-card-left flex flex-col text-left">
                    <span class="blueprint-corner" aria-hidden="true"></span>

                    <div class="flex items-center justify-between mb-5">
                        <span class="card-num text-xl font-bold font-stats tracking-wider">{{ $caso['num'] }}</span>
                        <div class="icon-box w-10 h-10 rounded-lg bg-construction/10 border border-construction/30 flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $caso['icon'] }}" class="w-5 h-5 text-construction" aria-hidden="true"></i>
                        </div>
                    </div>

                    <h3 class="font-heading font-bold text-lg text-steel mb-3 leading-tight">
                        {{ $caso['title'] }}
                    </h3>

                    <p class="text-sm text-carbon/80 font-sans leading-relaxed flex-1">
                        {{ $caso['desc'] }}
                    </p>
                    </div>
                @endforeach
            </div>
        </div>

        <p class="text-xs text-center text-carbon/60 font-sans max-w-2xl mx-auto">
            Los ejemplos son ilustrativos. Cada alianza depende de la evaluación independiente entre las partes.
        </p>
    </div>
</section>
