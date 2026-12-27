(() => {
    'use strict';
    const answers = {
        obras: 'Transmontaje desarrolla obra pública y privada, urbanización, rehabilitación y equipamientos. Consulta nuestras áreas de actuación; el equipo confirmará el alcance de tu proyecto.',
        presupuesto: 'Para valorar un presupuesto, nuestro equipo necesita el municipio, el tipo de actuación, el alcance y el plazo aproximado. Envía esos datos por correo o WhatsApp. No emitimos precios automáticos.',
        licitaciones: 'Para consultas de contratación pública, indica el órgano de contratación y el expediente. El equipo de estudios revisará tu consulta.',
        proveedores: 'Si eres proveedor o subcontratista, indica tu especialidad, ubicación y disponibilidad. Contacta con el equipo; no envíes documentos sensibles aquí.',
        empleo: 'Consulta la sección Trabaja con nosotros para conocer cómo colaborar. El asistente no tramita candidaturas ni recibe documentación personal.',
        proyectos: 'Puedes consultar las obras publicadas en nuestro apartado Proyectos. Para detalles adicionales, habla con el equipo.',
        contacto: 'Puedes escribir a Administración, llamar o abrir WhatsApp. La respuesta la dará una persona del equipo.',
        otros: 'No tengo una respuesta verificada para esa consulta. Te orientamos por correo o WhatsApp para que el equipo pueda ayudarte.'
    };
    const identify = (value) => {
        const q = value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        if (/licitaci|expediente|contratacion publica/.test(q)) return 'licitaciones';
        if (/empleo|trabajar con|busco trabajo|busco empleo|oferta de trabajo|autonom|\bcv\b|curriculum|vacante/.test(q)) return 'empleo';
        if (/proveedor|subcontrat|suministr|colabor/.test(q)) return 'proveedores';
        if (/presupuest|precio|coste|cotiza/.test(q)) return 'presupuesto';
        if (/proyecto|galeria|realizad/.test(q)) return 'proyectos';
        if (/obra|construc|rehabilit|urbaniz|servicio|reforma|trabajos/.test(q)) return 'obras';
        if (/contact|telefono|correo|whatsapp|horario|direccion|ubicacion|humano|persona/.test(q)) return 'contacto';
        return 'otros';
    };
    function init() {
        document.querySelectorAll('[data-tmj-assistant]').forEach((root) => {
            if (root.dataset.bound === 'true') return;
            root.dataset.bound = 'true';
            const toggle = root.querySelector('[data-assistant-toggle]');
            const panel = root.querySelector('[data-assistant-panel]');
            const close = root.querySelector('[data-assistant-close]');
            const answer = root.querySelector('[data-assistant-answer]');
            const result = root.querySelector('[data-assistant-result]');
            const query = root.querySelector('#tmj-assistant-query');
            const links = root.querySelector('[data-assistant-routes]');
            const setOpen = (open) => {
                panel.hidden = !open; toggle.setAttribute('aria-expanded', String(open));
                if (open) close.focus(); else { query.value = ''; toggle.focus(); }
            };
            const show = (topic) => {
                const key = Object.hasOwn(answers, topic) ? topic : 'otros';
                answer.textContent = answers[key];
                result.replaceChildren();
                const link = links.content.querySelector('[data-topic-link="' + (key === 'otros' ? 'contacto' : key) + '"]');
                if (link) result.append(link.cloneNode(true));
                result.hidden = !link;
            };
            toggle.addEventListener('click', () => setOpen(panel.hidden));
            close.addEventListener('click', () => setOpen(false));
            root.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !panel.hidden) {
                    event.preventDefault(); event.stopPropagation(); setOpen(false);
                }
            });
            root.querySelectorAll('[data-assistant-topic]').forEach((button) => {
                button.addEventListener('click', () => show(button.dataset.assistantTopic));
            });
            root.querySelector('[data-assistant-form]').addEventListener('submit', (event) => {
                event.preventDefault();
                const value = query.value.trim();
                if (value) show(identify(value));
                query.value = '';
            });
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, {once:true}); else init();
    document.addEventListener('livewire:navigated', init);
})();
