{{-- Menú flotante: WhatsApp, accesibilidad y chatbot --}}
<div id="floating-menu">

    <div id="floating-actions" role="group" aria-label="Acciones rápidas">

        <a href="https://wa.me/51999999999?text=Hola%2C%20me%20interesa%20un%20producto%20de%20Trux-up"
            class="floating-action floating-action--whatsapp"
            target="_blank" rel="noopener noreferrer"
            aria-label="{{ __('accessibility.contact_whatsapp') }}"
            title="{{ __('accessibility.whatsapp') }}">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
        </a>

        <button type="button" id="a11y-toggle" class="floating-action floating-action--a11y"
            aria-label="{{ __('accessibility.open_panel') }}" aria-expanded="false"
            aria-controls="a11y-panel" title="{{ __('accessibility.title') }}">
            <i class="fa-solid fa-universal-access" aria-hidden="true"></i>
        </button>

        <button type="button" id="chatbot-toggle" class="floating-action floating-action--chatbot"
            aria-label="Chatbot" title="Asistente virtual">
            <i class="fa-solid fa-comments" aria-hidden="true"></i>
        </button>

    </div>

    <button type="button" id="floating-main" class="floating-main"
        aria-expanded="false" aria-controls="floating-actions" aria-label="Menú">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </button>

</div>
