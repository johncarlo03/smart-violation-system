<div x-data="{
    open: false,
    loading: false,
    messages: [
        {text: 'Hi! I am the CTU-SAO Assistant. How can I help you today?', bot: true}
    ],
    formatText(text) {
        if (!text) return '';
        const el = document.createElement('div');
        el.textContent = String(text);
        return el.innerHTML
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>');
    },
    scrollDown() {
        this.$nextTick(() => {
            const box = document.getElementById('chat-box');
            if (box) box.scrollTop = box.scrollHeight;
        });
    },
    toggleChat() {
        this.open = !this.open;
        if (this.open) {
            this.scrollDown();
            this.$nextTick(() => this.$refs.input?.focus());
        }
    },
    sendMessage() {
        const userMsg = this.$refs.input.value.trim();
        if (!userMsg || this.loading) return;

        this.messages.push({text: userMsg, bot: false});
        this.$refs.input.value = '';
        this.loading = true;
        this.scrollDown();

        fetch('/chatbot/ask', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content ?? '',
            },
            body: JSON.stringify({ query: userMsg }),
        })
            .then(res => {
                if (res.status === 429) return { reply: 'You are sending messages too fast. Please wait a moment and try again.' };
                if (res.status === 419) return { reply: 'Your session expired. Please refresh the page.' };
                if (res.status === 401) return { reply: 'Please log in again to use the assistant.' };
                return res.json();
            })
            .then(data => {
                this.messages.push({text: data.reply ?? 'No response', bot: true});
            })
            .catch(() => {
                this.messages.push({text: 'Connection error. Please try again.', bot: true});
            })
            .finally(() => {
                this.loading = false;
                this.scrollDown();
            });
    }
}" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 flex flex-col items-end">

    <!-- Chat Window -->
    <div x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        class="bg-white shadow-2xl rounded-2xl w-[calc(100vw-2rem)] sm:w-80 mb-3 border border-gray-200/80 overflow-hidden">

        <!-- Header -->
        <div class="bg-orange-800 px-4 py-3.5 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-full overflow-hidden border-2 border-orange-500 bg-orange-900 shrink-0">
                    <img src="{{ asset('images/sao_img.jpg') }}" alt="SAO" class="w-full h-full object-cover">
                </div>
                <div class="min-w-0">
                    <p class="text-white font-black text-sm leading-tight truncate">SAO Assistant</p>
                    <p class="text-orange-200 text-[11px] font-medium truncate">CTU Student Affairs Office</p>
                </div>
            </div>
            <button type="button" @click="open = false"
                aria-label="Close assistant"
                class="w-7 h-7 rounded-lg text-orange-200 hover:text-white hover:bg-orange-700/60 flex items-center justify-center transition text-lg leading-none shrink-0 cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Messages -->
        <div class="h-72 p-3.5 overflow-y-auto bg-gray-50/80 space-y-3 text-sm" id="chat-box">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.bot ? 'flex items-end gap-2' : 'flex items-end justify-end gap-2'">
                    <div x-show="msg.bot"
                        class="w-6 h-6 rounded-full bg-orange-800 border border-orange-600 shrink-0 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/sao_img.jpg') }}" alt="SAO" class="w-full h-full object-cover">
                    </div>
                    <div :class="msg.bot
                            ? 'bg-white border border-gray-200/80 text-gray-800 rounded-2xl rounded-bl-sm [&_strong]:font-bold [&_b]:font-bold'
                            : 'bg-orange-800 text-white rounded-2xl rounded-br-sm'"
                        class="px-3.5 py-2.5 max-w-[85%] text-xs sm:text-sm shadow-xs leading-relaxed break-words"
                        x-html="formatText(msg.text)">
                    </div>
                </div>
            </template>

            <!-- Typing Indicator -->
            <div x-show="loading" x-cloak class="flex items-end gap-2">
                <div class="w-6 h-6 rounded-full bg-orange-800 border border-orange-600 shrink-0 flex items-center justify-center text-white text-[9px] font-black">
                    SAO
                </div>
                <div class="bg-white border border-gray-200/80 rounded-2xl rounded-bl-sm px-4 py-2.5 shadow-xs">
                    <div class="flex gap-1 items-center h-4">
                        <span class="w-1.5 h-1.5 bg-orange-600 rounded-full animate-bounce"
                            style="animation-delay: 0ms"></span>
                        <span class="w-1.5 h-1.5 bg-orange-600 rounded-full animate-bounce"
                            style="animation-delay: 150ms"></span>
                        <span class="w-1.5 h-1.5 bg-orange-600 rounded-full animate-bounce"
                            style="animation-delay: 300ms"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input -->
        <div class="p-2.5 border-t border-gray-100 bg-white flex gap-2 items-center">
            <input type="text" x-ref="input" x-on:keydown.enter.prevent="sendMessage()" :disabled="loading"
                class="flex-grow rounded-xl border-gray-200 bg-gray-50/70 px-3 py-2 text-base sm:text-xs font-medium text-gray-800 placeholder:text-gray-400 focus:bg-white focus:border-orange-700 focus:ring-orange-700 disabled:bg-gray-100 transition"
                placeholder="Ask about policies...">
            <button type="button" x-on:click="sendMessage()" :disabled="loading"
                aria-label="Send message"
                class="bg-orange-800 hover:bg-orange-900 disabled:opacity-50 text-white rounded-xl w-9 h-9 flex items-center justify-center shadow-xs transition shrink-0 cursor-pointer">
                <svg class="w-4 h-4 rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Toggle Button -->
    <button type="button" @click="toggleChat()"
        aria-label="Toggle SAO Assistant"
        class="bg-orange-800 hover:bg-orange-900 text-white p-3.5 sm:p-4 rounded-full border border-orange-600/50 shadow-xl transition relative cursor-pointer">
        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>