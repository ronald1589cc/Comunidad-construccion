@php
    $faqs = [
        ['icon' => 'lock-keyhole', 'q' => '¿El acceso tiene costo?', 'a' => 'No. El acceso es gratuito, previa validación.'],
        ['icon' => 'users', 'q' => '¿Puedo solicitar acceso a más de una comunidad?', 'a' => 'Sí, cuando las comunidades estén relacionadas con tu actividad.'],
        ['icon' => 'shield-check', 'q' => '¿Qué significa miembro verificado?', 'a' => 'Significa que hemos revisado su identidad y relación profesional o empresarial. No significa que la comunidad garantice su capacidad técnica, financiera, legal o comercial.'],
        ['icon' => 'briefcase', 'q' => '¿La comunidad garantiza contratos o empleos?', 'a' => 'No. La comunidad facilita conexiones y oportunidades. Los acuerdos dependen de las partes.'],
        ['icon' => 'house', 'q' => '¿Dónde funciona la comunidad?', 'a' => 'Principalmente en WhatsApp y enfocada inicialmente en el mercado peruano.'],
        ['icon' => 'megaphone', 'q' => '¿Puedo publicar oportunidades?', 'a' => 'Sí, respetando las normas y el propósito de cada comunidad.'],
        ['icon' => 'message-circle', 'q' => '¿Cómo recibo el enlace de WhatsApp?', 'a' => 'Después de que la solicitud sea revisada y aprobada.'],
    ];
    $foto = asset('img/home/faq.webp');
@endphp
<section id="faq" class="w-full py-20 md:py-24 px-6 border-t border-concrete blueprint-grid relative overflow-hidden" aria-labelledby="faq-title">
    <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
        <defs>
            <filter id="faq-round" x="-5%" y="-5%" width="110%" height="110%" color-interpolation-filters="sRGB">
                <feGaussianBlur in="SourceAlpha" stdDeviation="2.7" result="blur"/>
                <feComponentTransfer in="blur" result="shape">
                    <feFuncA type="linear" slope="18" intercept="-8.5"/>
                </feComponentTransfer>
                <feComposite in="SourceGraphic" in2="shape" operator="in"/>
            </filter>
        </defs>
    </svg>

    <div class="faq-layout max-w-6xl mx-auto grid gap-10 lg:gap-14 items-start">
        {{-- Columna derecha: título + imagen --}}
        <div class="faq-col-info fade-up text-center lg:text-left">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-construction text-construction text-xs md:text-sm font-semibold tracking-wide bg-white mb-5 shadow-2xs">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-question-mark preview-icon"><circle cx="12" cy="12" r="10"/><path d="M9 9.5a3 2.5 0 0 1 6 0c0 2-2 2-3 3.5"/><path d="M12 17h.01"/></svg>
                FAQ
            </span>
            <h2 id="faq-title" class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-steel font-heading tracking-tight leading-tight">
                Preguntas <span class="text-construction">frecuentes</span>
            </h2>

            <div class="faq-visual-wrap mt-10 mx-auto lg:mx-0">
                <div class="faq-visual-round">
                    <div class="faq-visual">
                        <img src="{{ $foto }}" alt="Persona resolviendo dudas sobre la comunidad" class="faq-visual-photo" loading="lazy">
                    </div>
                </div>
                <div class="faq-float" aria-hidden="true">
                    <i data-lucide="question-mark" class="w-12 h-12"></i>
                </div>
            </div>
        </div>

        {{-- Columna izquierda: panel con las fichas --}}
        <div class="faq-col-list">
            <div class="flex flex-col gap-3" id="faq-list">
                @foreach ($faqs as $faq)
                    @php $n = $loop->iteration; @endphp
                    <div class="faq-item slide-card-left text-left">
                        <span class="blueprint-corner" aria-hidden="true"></span>

                        <button type="button" id="faq-question-{{ $n }}" aria-expanded="false" aria-controls="faq-answer-{{ $n }}"
                                class="faq-toggle w-full text-left pl-5 pr-16 py-3 flex items-center gap-4 cursor-pointer relative">
                            <span class="faq-icon-box flex items-center justify-center shrink-0" aria-hidden="true">
                                <i data-lucide="{{ $faq['icon'] }}" class="w-4 h-4"></i>
                            </span>
                            <span class="font-semibold text-sm md:text-base text-steel font-sans">{{ $faq['q'] }}</span>
                            <span class="faq-chevron-box absolute right-5 top-1/2 -translate-y-1/2 flex items-center justify-center shrink-0" aria-hidden="true">
                                <i data-lucide="chevron-down" class="faq-chevron w-4 h-4"></i>
                            </span>
                        </button>

                        <div id="faq-answer-{{ $n }}" role="region" aria-labelledby="faq-question-{{ $n }}" class="faq-answer">
                            <div class="faq-answer-inner">
                                <p class="pl-[4.25rem] pr-16 pb-5 text-sm text-carbon/80 font-sans leading-relaxed">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>