@php
    $faqs = [
        [
            'q' => '¿El acceso tiene costo?',
            'a' => 'No. El acceso es gratuito. Solo se requiere pasar un proceso de validación de identidad y perfil.'
        ],
        [
            'q' => '¿Qué significa miembro verificado?',
            'a' => 'Significa que revisamos la identidad y relación profesional o empresarial del solicitante. No constituye una validación integral de títulos, experiencia o documentos.'
        ],
        [
            'q' => '¿Todas las publicaciones representan una contratación confirmada?',
            'a' => 'No. Algunas publicaciones pueden corresponder a licitaciones, expresiones de interés o bases de candidatos. El tipo de oportunidad se indica en cada publicación.'
        ],
        [
            'q' => '¿La comunidad garantiza profesionales o empleo?',
            'a' => 'No. La comunidad facilita conexiones, pero no garantiza contratación, empleo, selección o participación en proyectos.'
        ],
        [
            'q' => '¿Qué debe verificar una empresa antes de contratar o incluir a un profesional?',
            'a' => 'La empresa debe verificar directamente títulos, colegiatura, habilitación, certificados, experiencia, referencias y disponibilidad del profesional.'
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

        <!-- Columna derecha: título + imagen -->
        <div class="faq-col-info fade-up text-center lg:text-left order-1 lg:order-2">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-4 shadow-2xs">
                <i data-lucide="circle-question-mark" class="w-4 h-4" aria-hidden="true"></i>
                FAQ
            </span>
            <h2 id="faq-title" class="text-3xl sm:text-4xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                Preguntas <span class="text-construction">frecuentes</span>
            </h2>
            <p class="text-sm text-carbon/75 font-sans leading-relaxed mt-3 max-w-md mx-auto lg:mx-0">
                Resolvemos las dudas principales sobre validación de perfiles, publicaciones y participación en Plantel Técnico.
            </p>

            <div class="plantel-img-slot plantel-shape-leaf slide-card-left mt-5 sm:mt-6 w-full max-w-sm mx-auto lg:mx-0 h-44 sm:h-56 lg:h-64">
                <img src="{{ asset('img/home/faq.webp') }}" alt="Preguntas frecuentes sobre Plantel Técnico" loading="lazy">
            </div>
        </div>
    </div>
</section>
