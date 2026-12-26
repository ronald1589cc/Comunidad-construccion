{{-- 
    COMPONENTE: FOOTER DE PLANTEL PROFESIONAL TÉCNICO
    Diseño editorial unificado con el footer principal, conservando contexto de Plantel
--}}
<footer class="footer-hero w-full font-sans text-white">

    <!-- Bloque principal -->
    <div class="footer-main">
        <div class="footer-grid">

            <!-- Marca y Redes -->
            <div class="footer-brand">
                <a href="{{ route('home') }}" aria-label="Ir al inicio">
                    <img src="{{ asset('img/logo-f.webp') }}" alt="Comunidad de la Construcción AI" class="footer-logo">
                </a>
                <p class="text-sm mb-5 text-concrete/80">Conectamos empresas y profesionales del sector ingeniería y construcción.</p>
                <p class="footer-title font-semibold text-sm mb-2 uppercase tracking-wider text-white">Redes y Soluciones</p>
                <div class="footer-socials">
                    <a href="https://www.linkedin.com/company/construction-ai-community/" target="_blank" rel="noopener noreferrer" class="footer-social" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.75h4V21H3zM9.5 9.75h3.8v1.6h.05c.53-1 1.82-2 3.75-2 4 0 4.75 2.6 4.75 6V21h-4v-5c0-1.2 0-2.75-1.7-2.75s-1.95 1.3-1.95 2.65V21h-4z"/></svg>
                    </a>
                    <a href="https://substack.com/@robertochavezporras" target="_blank" rel="noopener noreferrer" class="footer-social" aria-label="Blog">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M6 3h12v18l-6-4-6 4z"/></svg>
                    </a>
                    <a href="mailto:comunidad@bancodelaconstruccion.com" class="footer-social" aria-label="Correo">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm9 7.2L4.5 7v1.4L12 13.6l7.5-5.2V7z"/></svg>
                    </a>
                    <a href="https://wa.me/51935447658" target="_blank" rel="noopener noreferrer" class="footer-social" aria-label="WhatsApp">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.05-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.15l-.3-.18-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.25-.12-1.45-.72-1.68-.8-.22-.08-.39-.12-.55.12-.16.25-.63.8-.77.96-.14.16-.28.18-.53.06a6.7 6.7 0 0 1-3.3-2.9c-.25-.43.25-.4.72-1.33.08-.16.04-.3-.02-.42-.06-.12-.55-1.33-.76-1.82-.2-.48-.4-.41-.55-.42h-.47c-.16 0-.43.06-.65.3-.22.25-.86.84-.86 2.05s.88 2.38 1 2.55c.12.16 1.73 2.64 4.2 3.7 1.5.65 2.1.7 2.85.59.46-.07 1.45-.6 1.65-1.17.2-.57.2-1.06.14-1.17-.06-.1-.22-.16-.47-.28z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Contacto -->
            <div class="footer-col">
                <svg class="footer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"><rect x="2.5" y="5" width="19" height="14" rx="1.5"/><path d="M2.5 6.5l9.5 7 9.5-7M2.5 18.5l7-6M21.5 18.5l-7-6"/></svg>
                <button type="button" class="footer-title footer-toggle font-semibold text-sm uppercase tracking-wider text-white" aria-expanded="false" aria-controls="footer-panel-contacto">Contacto</button>
                <div class="footer-panel" id="footer-panel-contacto">
                    <ul class="footer-list text-sm">
                        <li><a href="mailto:comunidad@bancodelaconstruccion.com" class="footer-link text-concrete/90 break-all">comunidad@bancodelaconstruccion.com</a></li>
                        <li><a href="https://wa.me/51935447658" target="_blank" rel="noopener noreferrer" class="footer-link text-concrete/90">+51 935 447 658</a></li>
                        <li><a href="https://www.linkedin.com/in/robertochavezporras/" target="_blank" rel="noopener noreferrer" class="footer-link text-concrete/90">Roberto Chávez</a></li>
                    </ul>
                </div>
            </div>

            <!-- Comunidades -->
            <div class="footer-col">
                <svg class="footer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><circle cx="12" cy="8" r="3.2"/><circle cx="5" cy="10" r="2.1"/><circle cx="19" cy="10" r="2.1"/><path d="M6.5 19.5c0-3.2 2.4-5.2 5.5-5.2s5.5 2 5.5 5.2M1.5 18c0-2 1.5-3.4 3.5-3.4M22.5 18c0-2-1.5-3.4-3.5-3.4"/></svg>
                <button type="button" class="footer-title footer-toggle font-semibold text-sm uppercase tracking-wider text-white" aria-expanded="false" aria-controls="footer-panel-comunidades">Comunidades</button>
                <div class="footer-panel" id="footer-panel-comunidades">
                    <ul class="footer-list text-sm">
                        <li><a href="{{ route('comunidades.consorcios') }}" class="footer-link text-concrete/90">Consorcios para Licitaciones &amp; OxI</a></li>
                        <li><span class="text-construction font-bold">✓ Plantel Profesional Técnico</span></li>
                        <li><a href="{{ route('comunidades.proveedores') }}" class="footer-link text-concrete/90">Proveedores: Materiales, Bienes y Servicios</a></li>
                        <li><a href="https://bancodelaconstruccion.com/" target="_blank" rel="noopener noreferrer" class="footer-link text-concrete/90">Banco de la Construcción</a></li>
                    </ul>
                </div>
            </div>

            <!-- Secciones -->
            <div class="footer-col">
                <svg class="footer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/></svg>
                <button type="button" class="footer-title footer-toggle font-semibold text-sm uppercase tracking-wider text-white" aria-expanded="false" aria-controls="footer-panel-enlaces">Secciones</button>
                <div class="footer-panel" id="footer-panel-enlaces">
                    <ul class="footer-list footer-list--cols text-sm">
                        <li><a href="#como-funciona" class="footer-link text-concrete/90">Cómo funciona</a></li>
                        <li><a href="#empresas" class="footer-link text-concrete/90">Para empresas</a></li>
                        <li><a href="#profesionales" class="footer-link text-concrete/90">Profesionales</a></li>
                        <li><a href="#estandar" class="footer-link text-concrete/90">Estándar</a></li>
                        <li><a href="#seguridad" class="footer-link text-concrete/90">Seguridad</a></li>
                        <li><a href="#faq" class="footer-link text-concrete/90">FAQ</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <span class="footer-tab" aria-hidden="true"></span>
    </div>

    <!-- Barra inferior -->
    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <div class="footer-bottom-row">
                <p class="text-xs text-concrete/60">
                    © 2026 Comunidad de la Construcción AI. Todos los derechos reservados.
                </p>
                <p class="footer-slogan text-xs font-semibold">Innovación • Transparencia • Comunidad</p>
            </div>

            <p class="footer-note text-xs text-concrete/70 leading-relaxed">
                <span class="footer-note-short">Facilitamos conexiones, sin garantizar contratación ni empleo. Verifica credenciales antes de contratar.</span>
                <span class="footer-note-full">La comunidad facilita conexiones y oportunidades, pero no garantiza contratación, empleo, selección ni participación en proyectos. Cada empresa debe verificar directamente títulos, colegiatura, habilitación, experiencia y referencias antes de contratar.</span>
            </p>
        </div>
    </div>
</footer>
