@php
    $faqs = [
        [
            'q' => '¿El acceso tiene costo?',
            'a' => 'No. El acceso a la comunidad es gratuito. Solo se requiere pasar un proceso de validación de identidad y perfil empresarial.'
        ],
        [
            'q' => '¿Qué significa que una empresa o miembro está verificado?',
            'a' => 'Significa que revisamos la identidad del representante y su relación con la empresa. No constituye una auditoría técnica, financiera o legal.'
        ],
        [
            'q' => '¿La comunidad garantiza encontrar un socio o ganar una licitación?',
            'a' => 'No. La comunidad facilita conexiones con potenciales aliados. La formación de un consorcio depende de la evaluación mutua entre las partes. La adjudicación depende del proceso de selección y la calidad de la propuesta.'
        ],
        [
            'q' => '¿Puedo ofrecer mi experiencia como consorciado?',
            'a' => 'Sí. Puedes registrar tu empresa indicando tus especialidades y tipos de proyectos ejecutados para que otras empresas te contacten.'
        ],
        [
            'q' => '¿Puedo buscar aliados para Obras por Impuestos?',
            'a' => 'Sí. La comunidad conecta ejecutores, empresas privadas financiadoras, inversionistas y aliados técnicos para proyectos OxI.'
        ],
        [
            'q' => '¿Qué debo revisar antes de formar un consorcio?',
            'a' => 'Cada empresa debe efectuar su propia debida diligencia: verificar experiencia, situación legal, financiera y reputacional del potencial socio.'
        ],
        [
            'q' => '¿Qué es Obras por Impuestos?',
            'a' => 'Obras por Impuestos, también conocido como OxI, es un mecanismo que permite que empresas privadas financien y ejecuten proyectos públicos usando parte de su impuesto a la renta. En la comunidad puedes conectar con empresas financiadoras, ejecutores, consultoras y aliados técnicos interesados en proyectos OxI.'
        ],
    ];
@endphp

<section id="faq" class="w-full py-14 sm:py-16 md:py-24 px-4 sm:px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="faq-title">
    <div class="max-w-6xl mx-auto faq-layout grid grid-cols-1 lg:grid-cols-[7fr_5fr] gap-8 lg:gap-14 items-center">
        <!-- Columna izquierda: acordeón (escritorio) / tarjeta paso a paso (< 1024px) -->
        <div class="faq-col-list flex flex-col gap-2.5 order-2 lg:order-1">
            <div class="flex flex-col gap-2.5" id="faq-list">
                @foreach ($faqs as $faq)
                    @php $n = $loop->iteration; @endphp
                    <div class="faq-item slide-card-left text-left">
                        <span class="blueprint-corner" aria-hidden="true"></span>

                        <button type="button" id="faq-question-{{ $n }}" aria-expanded="false" aria-controls="faq-answer-{{ $n }}"
                                class="faq-toggle w-full text-left pl-6 pr-14 py-3.5 flex items-center gap-3.5 cursor-pointer relative">
                            <span class="font-stats text-xs font-bold text-construction shrink-0">{{ str_pad($n, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="faq-q font-semibold text-sm md:text-base text-steel font-sans">{{ $faq['q'] }}</span>
                            <span class="faq-count" aria-hidden="true">{{ str_pad($n, 2, '0', STR_PAD_LEFT) }} / {{ str_pad(count($faqs), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="faq-chevron-box absolute right-6 top-1/2 -translate-y-1/2 flex items-center justify-center shrink-0" aria-hidden="true">
                                <i data-lucide="chevron-down" class="faq-chevron w-4 h-4"></i>
                            </span>
                        </button>

                        <div id="faq-answer-{{ $n }}" role="region" aria-labelledby="faq-question-{{ $n }}" class="faq-answer">
                            <div class="faq-answer-inner">
                                <p class="pl-12 pr-8 pb-4 text-sm text-carbon/80 font-sans leading-relaxed">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="faq-pager-nav mt-4">
                <button type="button" class="faq-nav-btn faq-nav-prev" data-faq-nav="prev">
                    <span aria-hidden="true">&larr;</span> Anterior
                </button>
                <button type="button" class="faq-nav-btn faq-nav-next" data-faq-nav="next">
                    Siguiente <span aria-hidden="true">&rarr;</span>
                </button>
            </div>

            <div class="faq-dots mt-3" role="tablist" aria-label="Navegar preguntas frecuentes">
                @foreach ($faqs as $i => $faq)
                    <button type="button" class="faq-dot {{ $i === 0 ? 'is-active' : '' }}" data-faq-dot="{{ $i }}" aria-label="Pregunta {{ $i + 1 }}"></button>
                @endforeach
            </div>
        </div>

        <!-- Columna derecha: título + imagen con esquinas opuestas redondeadas -->
        <div class="faq-col-info fade-up text-center lg:text-left order-1 lg:order-2">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-4 shadow-2xs">
                <i data-lucide="circle-question-mark" class="w-4 h-4" aria-hidden="true"></i>
                FAQ
            </span>
            <h2 id="faq-title" class="text-3xl sm:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                Preguntas <span class="text-construction">frecuentes</span>
            </h2>
            <p class="text-sm text-carbon/75 font-sans leading-relaxed mt-3 max-w-md mx-auto lg:mx-0">
                Resolvemos las dudas principales sobre el proceso de validación, búsqueda de socios y mecanismos OxI.
            </p>

            <!-- Contenedor de imagen Doble Esquina Redondeada -->
            <div class="consorcios-img-slot consorcios-shape-leaf slide-card-left mt-5 sm:mt-6 w-full max-w-sm mx-auto lg:mx-0 h-44 sm:h-56 lg:h-64">
                {{-- Reemplazar por imagen propia de Consorcios - FAQ --}}
                <img src="{{ asset('img/home/faq.webp') }}" alt="Resolución de consultas sobre consorcios y licitaciones" loading="lazy">
            </div>
        </div>
    </div>
</section>
