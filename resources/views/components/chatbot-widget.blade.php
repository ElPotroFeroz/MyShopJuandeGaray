{{-- Widget de Chatbot --}}
<div x-data="{ open: false }" x-cloak class="fixed bottom-4 right-4 z-50">
    {{-- Botón flotante para abrir el chat --}}
    <button 
        type="button"
        @click="open = !open"
        class="bg-gradient-to-br from-cyan-400 via-blue-500 to-indigo-600 text-white rounded-full p-5 shadow-2xl hover:shadow-cyan-500/50 transition-all duration-300 transform hover:scale-110 w-16 h-16 flex items-center justify-center border-2 border-cyan-300/30 backdrop-blur-sm"
        style="box-shadow: 0 0 20px rgba(59, 130, 246, 0.5), inset 0 0 20px rgba(147, 197, 253, 0.3);"
        :class="{ 'rotate-45': open }"
    >
        <svg x-show="!open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
        </svg>
        <svg x-show="open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    {{-- Ventana del chat --}}
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 transform scale-95 translate-y-4"
        class="absolute bottom-16 right-0 w-96 h-[600px] bg-white rounded-lg shadow-2xl flex flex-col overflow-hidden"
    >
        {{-- Header del chat --}}
        <header class="bg-primary-600 text-white p-4 flex items-center space-x-3">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                <span class="text-primary-600 text-xl">🤖</span>
            </div>
            <h1 class="text-lg font-bold">IA SUPERMERCADO</h1>
        </header>

        {{-- Área de mensajes --}}
        <div id="chatMessages" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
            <div class="text-center text-gray-500 text-sm py-4">
                <p>¡Hola! ¿En qué puedo ayudarte hoy?</p>
            </div>
        </div>

        {{-- Input y botón de envío --}}
        <div class="border-t border-gray-200 p-4 bg-white">
            <div class="flex space-x-2">
                <input type="text" id="chatInput" placeholder="¿En qué puedo ayudarte hoy?" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"/>
                <button id="chatSendBtn" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700 transition-colors">
                    Enviar
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Script para manejar el chat --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnSend = document.querySelector('#chatSendBtn');
    const inputElement = document.querySelector('#chatInput');
    const messagesContainer = document.querySelector('#chatMessages');
    
    // Guardar en localStorage el userId
    let userId = localStorage.getItem('userId');
    if (!userId) {
        userId = Date.now() + Math.floor(777 + Math.random() * 7000);
        localStorage.setItem('userId', userId);
    }

    const sendMessage = async () => {
        const inputText = inputElement.value.trim();

        if (!inputText) return false;

        // Introducir en el chat los mensajes del usuario
        messagesContainer.innerHTML += `
            <div class="flex justify-end">
                <div class="bg-primary-600 text-white rounded-lg px-4 py-2 max-w-xs">
                    ${escapeHtml(inputText)}
                </div>
            </div>
        `;
        
        // Mover scroll del chat
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
        
        // Limpiar input
        inputElement.value = '';

        // Añadir que la IA está escribiendo
        messagesContainer.innerHTML += `
            <div class="flex justify-start">
                <div class="bg-gray-200 text-gray-700 rounded-lg px-4 py-2 max-w-xs">
                    <span class="italic">ElSuper: Escribiendo...</span>
                </div>
            </div>
        `;
        
        // Mover scroll del chat
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        // Producir respuesta de la IA
        try {
            const response = await fetch('/api/chatbot', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({
                    userId: userId,
                    message: inputText
                })
            });

            const data = await response.json();

            // Borrar el mensaje de "Escribiendo..."
            const typingMessage = messagesContainer.querySelector('.italic');
            if (typingMessage) {
                typingMessage.closest('.flex').remove();
            }

            // Sacar el mensaje de la IA
            messagesContainer.innerHTML += `
                <div class="flex justify-start">
                    <div class="bg-gray-200 text-gray-700 rounded-lg px-4 py-2 max-w-xs">
                        <strong>ElSuper:</strong> ${escapeHtml(data.reply || data.error || 'Lo siento, hubo un error.')}
                    </div>
                </div>
            `;

        } catch (error) {
            console.error('Error:', error);
            
            // Borrar el mensaje de "Escribiendo..."
            const typingMessage = messagesContainer.querySelector('.italic');
            if (typingMessage) {
                typingMessage.closest('.flex').remove();
            }

            messagesContainer.innerHTML += `
                <div class="flex justify-start">
                    <div class="bg-red-100 text-red-700 rounded-lg px-4 py-2 max-w-xs">
                        Error al enviar el mensaje. Por favor, intenta de nuevo.
                    </div>
                </div>
            `;
        }

        // Mover scroll del chat
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    };

    // Función para escapar HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    btnSend.addEventListener('click', sendMessage);
    
    inputElement.addEventListener('keypress', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            sendMessage();
        }
    });
});
</script>