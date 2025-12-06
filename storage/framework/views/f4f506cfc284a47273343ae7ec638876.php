<!-- Widget de Chatbot -->
<div id="chatbot-container">
    <!-- Botón flotante -->
    <button id="chatbot-toggle" class="chatbot-toggle" aria-label="Abrir chat">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 28px; height: 28px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
        </svg>
    </button>

    <!-- Ventana de chat -->
    <div id="chatbot-window" class="chatbot-window" style="display: none;">
        <!-- Header -->
        <div class="chatbot-header">
            <div>
                <h3 style="margin: 0; font-size: 1.1rem; font-weight: 600;">Asistente EVANGELINE</h3>
                <p style="margin: 0; font-size: 0.8rem; opacity: 0.9;">Estamos aquí para ayudarte</p>
            </div>
            <button id="chatbot-close" class="chatbot-close" aria-label="Cerrar chat">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mensajes -->
        <div id="chatbot-messages" class="chatbot-messages">
            <div class="chatbot-message bot-message">
                <div class="message-content">
                    ¡Hola! Soy tu asistente de EVANGELINE. ¿En qué puedo ayudarte hoy? Puedo darte información sobre productos, ayudarte con tu compra o resolver dudas sobre envíos.
                </div>
            </div>
        </div>

        <!-- Input -->
        <div class="chatbot-input-container">
            <input 
                type="text" 
                id="chatbot-input" 
                class="chatbot-input" 
                placeholder="Escribe tu mensaje..."
                maxlength="500"
            >
            <button id="chatbot-send" class="chatbot-send" aria-label="Enviar mensaje">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                </svg>
            </button>
        </div>
    </div>
</div>

<style>
/* Estilos del Chatbot */
#chatbot-container {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.chatbot-toggle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2C2C2C 0%, #4a4a4a 100%);
    color: white;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    transition: transform 0.2s, box-shadow 0.2s;
}

.chatbot-toggle:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 16px rgba(0,0,0,0.4);
}

.chatbot-window {
    position: fixed;
    bottom: 90px;
    right: 20px;
    width: 380px;
    height: 550px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.chatbot-header {
    background: linear-gradient(135deg, #2C2C2C 0%, #4a4a4a 100%);
    color: white;
    padding: 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chatbot-close {
    background: transparent;
    border: none;
    color: white;
    cursor: pointer;
    padding: 0.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0.9;
    transition: opacity 0.2s;
}

.chatbot-close:hover {
    opacity: 1;
}

.chatbot-messages {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
    background: #FAFAF8;
}

.chatbot-message {
    margin-bottom: 1rem;
    display: flex;
}

.bot-message {
    justify-content: flex-start;
}

.user-message {
    justify-content: flex-end;
}

.message-content {
    max-width: 75%;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    line-height: 1.5;
    font-size: 0.9rem;
}

.bot-message .message-content {
    background: white;
    color: #2C2C2C;
    border: 1px solid #F5F5F0;
}

.user-message .message-content {
    background: #2C2C2C;
    color: white;
}

.chatbot-input-container {
    display: flex;
    padding: 1rem;
    background: white;
    border-top: 1px solid #F5F5F0;
}

.chatbot-input {
    flex: 1;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.2s;
}

.chatbot-input:focus {
    border-color: #2C2C2C;
}

.chatbot-send {
    margin-left: 0.5rem;
    padding: 0.75rem 1rem;
    background: #2C2C2C;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
}

.chatbot-send:hover {
    background: #1a1a1a;
}

.chatbot-send:disabled {
    background: #ccc;
    cursor: not-allowed;
}

/* Responsive */
@media (max-width: 480px) {
    .chatbot-window {
        width: calc(100vw - 40px);
        height: calc(100vh - 120px);
        right: 20px;
        bottom: 90px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('chatbot-toggle');
    const chatWindow = document.getElementById('chatbot-window');
    const close = document.getElementById('chatbot-close');
    const input = document.getElementById('chatbot-input');
    const send = document.getElementById('chatbot-send');
    const messages = document.getElementById('chatbot-messages');

    // Abrir/cerrar chat
    toggle.addEventListener('click', () => {
        chatWindow.style.display = chatWindow.style.display === 'none' ? 'flex' : 'none';
        if (chatWindow.style.display === 'flex') {
            input.focus();
        }
    });

    close.addEventListener('click', () => {
        chatWindow.style.display = 'none';
    });

    // Enviar mensaje
    function sendMessage() {
        const message = input.value.trim();
        if (!message) return;

        // Agregar mensaje del usuario
        addMessage(message, 'user');
        input.value = '';
        send.disabled = true;

        // Llamar al backend
        fetch('<?php echo e(route("chatbot.chat")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return response.json();
        })
        .then(data => {
            console.log('Respuesta del servidor:', data); // Para debugging
            
            if (data.success && data.reply) {
                addMessage(data.reply, 'bot'); // ✅ CORREGIDO: usa 'reply' en lugar de 'message'
            } else {
                addMessage('Lo siento, ocurrió un error. Por favor, intenta de nuevo.', 'bot');
            }
            send.disabled = false;
        })
        .catch(error => {
            console.error('Error:', error); // Para debugging
            addMessage('Error de conexión. Por favor, verifica tu internet.', 'bot');
            send.disabled = false;
        });
    }

    send.addEventListener('click', sendMessage);
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    // Agregar mensaje al chat
    function addMessage(text, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `chatbot-message ${type}-message`;
        
        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        contentDiv.textContent = text;
        
        messageDiv.appendChild(contentDiv);
        messages.appendChild(messageDiv);
        messages.scrollTop = messages.scrollHeight;
    }
});
</script>
<?php /**PATH C:\Users\vladb\Desktop\CICLO 3\base de datos avanzado\PROYECTO FINAL\EVANGELINE\EVANGELINE\resources\views/components/chatbot.blade.php ENDPATH**/ ?>