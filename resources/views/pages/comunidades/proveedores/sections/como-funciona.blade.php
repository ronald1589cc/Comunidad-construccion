@php
    $pasos_empresas = [
        ['icon' => 'file-text',      'title' => 'Solicitas acceso como empresa compradora',   'text' => 'Indica los datos de tu empresa y el tipo de compras o subcontratos habituales.'],
        ['icon' => 'shield-check',   'title' => 'Validamos tu identidad y relación empresarial', 'text' => 'Comprobamos la identidad de tu representante y los datos del RUC de la empresa.'],
        ['icon' => 'send',           'title' => 'Publicas un requerimiento claro',             'text' => 'Detalla las especificaciones técnicas, cantidad, plazos y lugar de entrega.'],
        ['icon' => 'message-square', 'title' => 'Recibes respuestas de proveedores',          'text' => 'Proveedores y subcontratistas calificados te envían sus propuestas directas.'],
        ['icon' => 'handshake',      'title' => 'Comparas, verificas y negocias',             'text' => 'Evalúas cotizaciones, coordinas términos y cierras acuerdos independientes.'],
    ];

    $pasos_proveedores = [
        ['icon' => 'file-text',      'title' => 'Registras tu empresa como proveedor',         'text' => 'Indica tu rubro, catálogo de productos o servicios y cobertura geográfica.'],
        ['icon' => 'shield-check',   'title' => 'Validamos tu identidad y relación empresarial', 'text' => 'Revisamos tu representación legal e información comercial básica.'],
        ['icon' => 'search',         'title' => 'Accedes a requerimientos comerciales',        'text' => 'Revisa en tiempo real las solicitudes de materiales, equipos o subcontratos.'],
        ['icon' => 'send',           'title' => 'Envías tu cotización o presentación',         'text' => 'Contacta de inmediato a las empresas que buscan lo que ofreces.'],
        ['icon' => 'handshake',      'title' => 'Coordinas directamente con la empresa',       'text' => 'Negocia condiciones comerciales, plazos de entrega y forma de pago.'],
    ];

    $panels = [
        'empresas'    => $pasos_empresas,
        'proveedores' => $pasos_proveedores,
    ];
@endphp

<section id="como-funciona" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="como-funciona-title">
    <div class="max-w-6xl mx-auto tabs-container">
        <!-- Fila superior: Encabezado + Imagen Paralelogramo -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center mb-10 md:mb-14">
            <div class="lg:col-span-6 text-center lg:text-left fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                    <i data-lucide="zap" class="w-4 h-4" aria-hidden="true"></i>
                    Cómo funciona
                </span>
                <h2 id="como-funciona-title" class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                    El proceso paso a paso para <span class="text-construction">cotizar y suministrar</span>
                </h2>
                <p class="text-sm md:text-base text-carbon/80 font-sans leading-relaxed mt-4 max-w-lg mx-auto lg:mx-0">
                    Un flujo directo y verificado para publicar requerimientos de obra o responder cotizaciones comerciales sin intermediarios.
                </p>

                <!-- Botones de Pestañas -->
                <div class="inline-flex p-1 bg-concrete/60 rounded-xl border border-concrete mt-6">
                    <button type="button" class="tab-btn active px-5 py-2 rounded-lg text-xs sm:text-sm font-semibold transition cursor-pointer" data-tab="empresas">
                        Para empresas
                    </button>
                    <button type="button" class="tab-btn px-5 py-2 rounded-lg text-xs sm:text-sm font-semibold transition cursor-pointer" data-tab="proveedores">
                        Para proveedores
                    </button>
                </div>
            </div>

            <div class="lg:col-span-6 fade-up">
                <div class="proveedores-img-slot proveedores-shape-parallelogram slide-card-left w-full h-48 sm:h-64">
                    <img src="{{ asset('img/portada/portada-1.webp') }}" alt="Proceso paso a paso en Proveedores" loading="lazy">
                </div>
            </div>
        </div>

        @foreach ($panels as $key => $pasos)
            <div class="tab-panel {{ $key === 'proveedores' ? 'hidden' : '' }}" data-panel="{{ $key }}">
                <!-- Escritorio: 5 columnas -->
                <ol role="list" data-pasos class="hidden lg:grid lg:grid-cols-5 gap-4 list-none p-0 m-0">
                    @foreach ($pasos as $i => $p)
                        <li class="proveedores-editorial-card relative p-6 metric-card-interactive slide-card-left flex flex-col justify-between text-left">
                            <span class="blueprint-corner" aria-hidden="true"></span>

                            <div class="flex items-center justify-between mb-5">
                                <span class="step-num shrink-0 w-10 h-10 bg-construction text-white flex items-center justify-center font-bold text-sm font-stats">
                                    <span class="step-num-text">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <i data-lucide="{{ $p['icon'] }}" class="step-num-icon w-4 h-4" aria-hidden="true"></i>
                                </span>
                                <span class="text-[11px] font-stats font-bold tracking-widest uppercase text-steel/45">
                                    Paso {{ $i + 1 }}
                                </span>
                            </div>

                            <div>
                                <h3 class="font-bold text-base text-steel font-heading leading-tight mb-2">
                                    {{ $p['title'] }}
                                </h3>
                                <p class="text-xs sm:text-sm text-carbon/80 font-sans leading-relaxed">
                                    {{ $p['text'] }}
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <!-- Móvil / tablet (< 1024px): pestañas + panel con autoavance -->
                <div class="paso-m lg:hidden" data-prov-pasos-m>
                    <div class="grid grid-cols-5 gap-2 mb-4" role="tablist" aria-label="Pasos del proceso ({{ $key }})">
                        @foreach ($pasos as $i => $p)
                            <button type="button"
                                    role="tab"
                                    aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                                    tabindex="{{ $i === 0 ? '0' : '-1' }}"
                                    data-paso-tab
                                    class="paso-tab metric-card-interactive py-3 flex flex-col items-center justify-center gap-1 text-center cursor-pointer {{ $i === 0 ? 'is-active' : '' }}">
                                <span class="font-stats font-bold text-sm leading-none">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-[10px] font-sans uppercase tracking-wider opacity-75">Paso</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="paso-panel metric-card-interactive relative p-5 sm:p-6 text-left" data-paso-panel>
                        <span class="paso-beak" aria-hidden="true"></span>

                        <div class="paso-stack">
                            @foreach ($pasos as $i => $p)
                                <div role="tabpanel"
                                     data-paso-body
                                     class="paso-body {{ $i === 0 ? 'is-active' : '' }}">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 bg-construction text-white flex items-center justify-center shrink-0">
                                            <i data-lucide="{{ $p['icon'] }}" class="w-5 h-5" aria-hidden="true"></i>
                                        </div>
                                        <div>
                                            <span class="block text-[11px] font-stats font-bold tracking-widest uppercase text-construction">Paso {{ $i + 1 }} de {{ count($pasos) }}</span>
                                            <h3 class="font-heading font-bold text-base sm:text-lg text-steel leading-tight">{{ $p['title'] }}</h3>
                                        </div>
                                    </div>
                                    <p class="text-sm text-carbon/80 font-sans leading-relaxed">
                                        {{ $p['text'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        <div class="paso-nav">
                            <button type="button" class="paso-nav-btn paso-nav-prev" data-paso-nav="prev">
                                <span aria-hidden="true">&larr;</span> Anterior
                            </button>
                            <button type="button" class="paso-nav-btn paso-nav-next" data-paso-nav="next">
                                Siguiente <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>

                        <div class="paso-bar" aria-hidden="true"><span></span></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
