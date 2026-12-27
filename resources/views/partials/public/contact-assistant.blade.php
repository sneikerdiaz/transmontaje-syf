{{-- Atención pública guiada. No conecta con SYF interno, no almacena ni transmite mensajes. --}}
<link rel="stylesheet" href="{{ asset('contacto/assistant-v1.css') }}">
<aside class="tmj-assistant" data-tmj-assistant aria-label="Asistente de Transmontaje">
    <button class="tmj-assistant-trigger" type="button" aria-expanded="false" aria-controls="tmj-assistant-panel" data-assistant-toggle>
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 11a8 8 0 0 1-12 7l-4 1 1-4a8 8 0 1 1 15-4Z"/><path d="M8 11h.01M12 11h.01M16 11h.01" stroke-linecap="round" stroke-width="2.5"/></svg>
        <span>¿Te ayudamos?</span>
    </button>
    <section class="tmj-assistant-panel" id="tmj-assistant-panel" data-assistant-panel hidden aria-label="Chat de atención">
        <header class="tmj-assistant-head">
            <div class="tmj-assistant-brand">
                <img src="{{ asset('logos/transmontaje.png') }}" alt="" width="44" height="44">
                <div><strong>Transmontaje</strong><small>Asistente automático · Información general</small></div>
            </div>
            <button type="button" aria-label="Cerrar chat" class="tmj-assistant-close" data-assistant-close>×</button>
        </header>
        <div class="tmj-assistant-body">
            <div class="tmj-assistant-bubble" role="status" aria-live="polite" data-assistant-answer>
                ¡Hola! Soy el asistente de Transmontaje. ¿Qué necesitas? Elige un tema o escribe una consulta general.
            </div>
            <div class="tmj-assistant-options" aria-label="Temas de consulta">
                <button type="button" data-assistant-topic="obras">Obras y servicios</button>
                <button type="button" data-assistant-topic="presupuesto">Pedir presupuesto</button>
                <button type="button" data-assistant-topic="licitaciones">Licitaciones</button>
                <button type="button" data-assistant-topic="proveedores">Proveedores</button>
                <button type="button" data-assistant-topic="empleo">Trabajar con nosotros</button>
                <button type="button" data-assistant-topic="contacto">Hablar con el equipo</button>
            </div>
            <div class="tmj-assistant-result" data-assistant-result hidden></div>
            <form class="tmj-assistant-form" data-assistant-form>
                <label for="tmj-assistant-query">Tu pregunta (sin datos personales)</label>
                <div><input id="tmj-assistant-query" maxlength="160" placeholder="Ej. ¿Hacéis rehabilitaciones?" autocomplete="off" required>
                <button type="submit" aria-label="Consultar">→</button></div>
            </form>
            <p class="tmj-assistant-note">No guardamos el chat. Para continuar, contacta con nuestro equipo. WhatsApp abre un servicio externo.</p>
            @include('partials.public.contact-channels')
            <a class="tmj-assistant-more" href="{{ route('tsyf.contacto') }}#consulta">Ir a Contacta con nosotros</a>
        </div>
        <template data-assistant-routes>
            <a data-topic-link="obras" href="{{ route('tsyf.areas') }}">Ver áreas de actuación</a>
            <a data-topic-link="presupuesto" href="{{ route('tsyf.contacto') }}#consulta">Solicitar presupuesto</a>
            <a data-topic-link="licitaciones" href="{{ route('tsyf.obra-publica') }}">Conocer nuestra obra pública</a>
            <a data-topic-link="proveedores" href="{{ route('tsyf.contacto') }}#consulta">Contacto con proveedores</a>
            <a data-topic-link="empleo" href="{{ route('tsyf.trabajo') }}">Ver colaboraciones y empleo</a>
            <a data-topic-link="proyectos" href="{{ route('tsyf.proyectos') }}">Explorar proyectos</a>
            <a data-topic-link="contacto" href="{{ route('tsyf.contacto') }}">Ver contacto</a>
        </template>
    </section>
</aside>
<script defer src="{{ asset('contacto/assistant-v1.js') }}"></script>
