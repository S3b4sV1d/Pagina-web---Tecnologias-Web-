document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('chatbot-toggle');
    const container = document.getElementById('chatbot-container');
    const box = document.getElementById('chatbot-box');
    const input = document.getElementById('chatbot-input');
    const send = document.getElementById('chatbot-send');
    const messages = document.getElementById('chatbot-messages');

    if (!toggle || !box || !input || !send || !messages) return;

    const isOpen = () => box.classList.contains('is-open');

    const openChat = () => {
        box.classList.add('is-open');
        box.style.display = 'block';
        input.focus();
    };

    const closeChat = () => {
        box.classList.remove('is-open');
        box.style.display = 'none';
    };

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        isOpen() ? closeChat() : openChat();
    });

    box.addEventListener('click', (e) => {
        e.stopPropagation();
    });

    document.addEventListener('click', () => {
        if (isOpen()) {
            closeChat();
        }
    });

    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            enviarMensaje();
        }
    });

    send.addEventListener('click', (e) => {
        e.stopPropagation();
        enviarMensaje();
    });

    function agregarMensaje(texto, tipo) {
        const div = document.createElement('div');
        div.className = tipo === 'user' ? 'user-message' : 'bot-message';
        div.textContent = (tipo === 'user' ? '👤 ' : '🤖 ') + texto;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }

    function enviarMensaje() {
        const mensaje = input.value.trim();
        if (mensaje === '') return;

        agregarMensaje(mensaje, 'user');
        input.value = '';

        const base = (window.BASE_URL || '').replace(/\/$/, '');
        const url = `${base}/chatbot`;

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ mensaje }),
        })
            .then((r) => r.json())
            .then((data) => {
                agregarMensaje(data.respuesta || 'Sin respuesta.', 'bot');
            })
            .catch(() => {
                agregarMensaje('⚠ Error al consultar. Intenta de nuevo.', 'bot');
            });
    }
});
