@php
    $tmjMail = (string) config('contact.recipient');
    $tmjWhatsApp = (string) config('contact.whatsapp');
    $tmjPhone = preg_replace('/[^0-9+]/', '', (string) config('contact.phone'));
    $tmjWaValid = preg_match('/^[1-9][0-9]{7,14}$/D', $tmjWhatsApp) === 1;
    $tmjIntro = 'Hola, me gustaría recibir información de Transmontaje.';
@endphp
<div class="tmj-contact-channels" data-contact-channels>
    @if (filter_var($tmjMail, FILTER_VALIDATE_EMAIL))
        <a data-contact-email href="mailto:{{ $tmjMail }}?subject={{ rawurlencode('Consulta desde la web de Transmontaje') }}" class="tmj-contact-link tmj-contact-email">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <span>Enviar email</span>
        </a>
    @endif
    @if ($tmjWaValid)
        <a data-contact-whatsapp href="https://wa.me/{{ $tmjWhatsApp }}?text={{ rawurlencode($tmjIntro) }}" target="_blank" rel="noopener noreferrer" class="tmj-contact-link tmj-contact-whatsapp">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 11.5a8 8 0 0 1-12 7l-4 1 1-4a8 8 0 1 1 15-4Z"/><path d="m9 8 1 2-1 1c1 2 2 3 4 3l1-1 2 1"/></svg>
            <span>WhatsApp</span>
        </a>
    @endif
    @if ($tmjPhone !== '')
        <a href="tel:{{ $tmjPhone }}" class="tmj-contact-link tmj-contact-phone">Llamar</a>
    @endif
    @if ($contactChannelsLarge ?? false)
        <a href="#consulta" class="tmj-contact-link tmj-contact-phone">Formulario de consulta</a>
    @endif
</div>
