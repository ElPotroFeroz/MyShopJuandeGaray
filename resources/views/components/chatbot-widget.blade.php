{{-- Widget de Chatbot --}}
<div x-data="{ 
    open: false,
    messages: [],
    displayMessages: [],
    loadingHistory: false,
    syncDisplayMessages() {
        const valid = (this.messages || []).filter(m => 
            m && typeof m === 'object' && 
            (m.role === 'user' || m.role === 'assistant') &&
            m.content != null && 
            String(m.content).trim() !== '' && 
            String(m.content).trim().toLowerCase() !== 'undefined'
        );
        this.displayMessages = valid;
    },
    async loadHistory() {
        if (this.messages.length > 0 || this.loadingHistory) return;
        this.loadingHistory = true;
        try {
            const csrfToken = document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '';
            const response = await fetch('/api/chatbot/history', {
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            const data = await response.json();
            if (data.history && Array.isArray(data.history)) {
                this.messages = data.history.filter(msg => {
                    if (!msg || typeof msg !== 'object' || !msg.role) return false;
                    const c = msg.content;
                    if (c == null) return false;
                    const s = String(c).trim();
                    return s !== '' && s.toLowerCase() !== 'undefined';
                });
                this.syncDisplayMessages();
                this.scrollToBottom();
            }
        } catch (error) {
            console.error('Error al cargar historial:', error);
        } finally {
            this.loadingHistory = false;
        }
    },
    async toggleChat() {
        this.open = !this.open;
        if (this.open && this.messages.length === 0) {
            await this.loadHistory();
        }
        if (this.open) {
            this.scrollToBottom();
        }
    },
    scrollToBottom() {
        this.$nextTick(() => {
            setTimeout(() => {
                const container = document.querySelector('#chatMessages');
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            }, 100);
        });
    }
}" x-cloak id="chatbot-widget-root" class="fixed bottom-4 right-4 z-50">
    {{-- Botón flotante para abrir el chat --}}
    <button 
        type="button"
        @click="toggleChat()"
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
            <h1 class="text-lg font-bold">AI ASSISTANT</h1>
        </header>

        {{-- Área de mensajes --}}
        <div id="chatMessages" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
            <template x-if="loadingHistory">
                <div class="text-center text-gray-500 text-sm py-4">
                    <p>Cargando conversación...</p>
                </div>
            </template>
            <template x-for="(item, index) in displayMessages" :key="'chat-'+index">
                <div :class="item.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div :class="item.role === 'user' ? 'bg-primary-600 text-white rounded-lg px-4 py-2 max-w-xs' : 'bg-gray-200 text-gray-700 rounded-lg px-4 py-2 max-w-xs'">
                        <template x-if="item.role === 'assistant'">
                            <span><strong>D.AI-Step:</strong> </span>
                        </template>
                        <span x-text="item.content || ''"></span>
                    </div>
                </div>
            </template>
        </div>

        {{-- Input y botón de envío --}}
        <div class="border-t border-gray-200 p-4 bg-white">
            <div class="flex space-x-2">
                <input 
                    type="text" 
                    id="chatInput" 
                    placeholder="¿En qué puedo ayudarte hoy?" 
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                />
                <button 
                    id="chatSendBtn"
                    class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700 transition-colors"
                >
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

    // Obtener referencia al componente Alpine del chatbot (evitar otro [x-data] de la página)
    const getAlpineData = () => {
        const root = document.getElementById('chatbot-widget-root');
        if (root && typeof Alpine !== 'undefined' && Alpine.$data) {
            return Alpine.$data(root);
        }
        return (typeof Alpine !== 'undefined' && Alpine.$data) ? Alpine.$data(document.querySelector('[x-data]')) : null;
    };

    const sendMessage = async () => {
        const inputText = inputElement.value.trim();

        if (!inputText) return false;

        const alpineData = getAlpineData();

        // Agregar mensaje del usuario al array de Alpine si está disponible
        if (alpineData && alpineData.messages) {
            alpineData.messages.push({
                role: 'user',
                content: inputText,
                timestamp: new Date().toISOString()
            });
            const syncAndScroll = () => {
                if (typeof alpineData.syncDisplayMessages === 'function') alpineData.syncDisplayMessages();
                if (typeof alpineData.scrollToBottom === 'function') alpineData.scrollToBottom();
            };
            alpineData.$nextTick ? alpineData.$nextTick(syncAndScroll) : syncAndScroll();
        } else {
            // Fallback: agregar directamente al DOM
            messagesContainer.innerHTML += `
                <div class="flex justify-end">
                    <div class="bg-primary-600 text-white rounded-lg px-4 py-2 max-w-xs">
                        ${escapeHtml(inputText)}
                    </div>
                </div>
            `;
            // Scroll automático en fallback
            setTimeout(() => {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }, 50);
        }
        
        // Limpiar input
        inputElement.value = '';

        // Añadir que la IA está escribiendo
        if (alpineData && alpineData.messages) {
            alpineData.messages.push({
                role: 'assistant',
                content: 'Escribiendo...',
                timestamp: new Date().toISOString(),
                typing: true
            });
            const syncAndScroll = () => {
                if (typeof alpineData.syncDisplayMessages === 'function') alpineData.syncDisplayMessages();
                if (typeof alpineData.scrollToBottom === 'function') alpineData.scrollToBottom();
            };
            alpineData.$nextTick ? alpineData.$nextTick(syncAndScroll) : syncAndScroll();
        } else {
            messagesContainer.innerHTML += `
                <div class="flex justify-start">
                    <div class="bg-gray-200 text-gray-700 rounded-lg px-4 py-2 max-w-xs">
                        <span class="italic">D.AI-Step: Escribiendo...</span>
                    </div>
                </div>
            `;
            // Scroll automático en fallback
            setTimeout(() => {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }, 50);
        }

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

            // Validar y obtener el contenido de la respuesta (evitar null/undefined o string "undefined")
            let replyContent = (data && (data.reply ?? data.error) != null) ? String(data.reply ?? data.error) : '';
            if (replyContent.trim() === '' || replyContent.trim().toLowerCase() === 'undefined') {
                replyContent = 'Lo siento, hubo un error.';
            }

            // Remover indicador de "escribiendo" y agregar respuesta
            if (alpineData && alpineData.messages) {
                const typingIndex = alpineData.messages.findIndex(m => m.typing);
                if (typingIndex !== -1) {
                    alpineData.messages.splice(typingIndex, 1);
                }
                alpineData.messages.push({
                    role: 'assistant',
                    content: replyContent,
                    timestamp: new Date().toISOString()
                });
                const syncAndScroll = () => {
                    if (typeof alpineData.syncDisplayMessages === 'function') alpineData.syncDisplayMessages();
                    if (typeof alpineData.scrollToBottom === 'function') alpineData.scrollToBottom();
                };
                alpineData.$nextTick ? alpineData.$nextTick(syncAndScroll) : syncAndScroll();
            } else {
                // Fallback: manipulación directa del DOM
                const typingMessage = messagesContainer.querySelector('.italic');
                if (typingMessage) {
                    typingMessage.closest('.flex').remove();
                }
                messagesContainer.innerHTML += `
                    <div class="flex justify-start">
                        <div class="bg-gray-200 text-gray-700 rounded-lg px-4 py-2 max-w-xs">
                            <strong>D.AI-Step:</strong> ${escapeHtml(replyContent)}
                        </div>
                    </div>
                `;
                // Scroll automático en fallback
                setTimeout(() => {
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }, 50);
            }

        } catch (error) {
            console.error('Error:', error);
            
            // Remover indicador de "escribiendo" y agregar error
            if (alpineData && alpineData.messages) {
                const typingIndex = alpineData.messages.findIndex(m => m.typing);
                if (typingIndex !== -1) {
                    alpineData.messages.splice(typingIndex, 1);
                }
                alpineData.messages.push({
                    role: 'assistant',
                    content: 'Error al enviar el mensaje. Por favor, intenta de nuevo.',
                    timestamp: new Date().toISOString(),
                    error: true
                });
                const syncAndScroll = () => {
                    if (typeof alpineData.syncDisplayMessages === 'function') alpineData.syncDisplayMessages();
                    if (typeof alpineData.scrollToBottom === 'function') alpineData.scrollToBottom();
                };
                alpineData.$nextTick ? alpineData.$nextTick(syncAndScroll) : syncAndScroll();
            } else {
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
                // Scroll automático en fallback
                setTimeout(() => {
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }, 50);
            }
        }
    };

    // Función para escapar HTML
    function escapeHtml(text) {
        if (text === null || text === undefined) {
            return '';
        }
        const div = document.createElement('div');
        div.textContent = String(text);
        return div.innerHTML;
    }

    // Hacer escapeHtml disponible para Alpine
    window.escapeHtml = escapeHtml;

    btnSend.addEventListener('click', sendMessage);
    
    inputElement.addEventListener('keypress', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            sendMessage();
        }
    });
});
</script>
