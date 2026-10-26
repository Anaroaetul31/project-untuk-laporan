<!-- Floating Chatbot Widget HRIS Virtual Assistant -->
<div id="hris-chatbot-widget" class="print:hidden select-none fixed bottom-[88px] lg:bottom-6 right-3.5 sm:right-6 z-50 lg:z-[999999]" style="font-family: 'Inter', sans-serif;">

    <!-- Chat Window Container (Posisikan tegak lurus di atas tombol bulat, tidak tenggelam ke bawah layar) -->
    <div id="chatbot-window" style="display: none; position: fixed; max-width: calc(100vw - 28px); height: 480px; max-height: calc(100vh - 180px); z-index: 999999;" class="bottom-[148px] lg:bottom-24 right-3.5 sm:right-6 w-[360px] sm:w-[380px] bg-white rounded-2xl shadow-2xl border border-slate-200/90 flex-col overflow-hidden">
        
        <!-- Chat Header Rapi, Hijau Elegan, Tidak Terpotong -->
        <div class="bg-[#11763e] px-4 py-3 text-white flex items-center justify-between shrink-0 shadow-sm">
            <div class="flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center border border-white/20 shrink-0">
                    <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="font-bold text-xs text-white leading-tight">
                        Asisten Presensi & HRIS
                    </h4>
                    <div class="flex items-center gap-1.5 text-[10px] text-emerald-200/90 leading-none mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                        <span>Online Siap Membantu</span>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center space-x-1">
                <button type="button" onclick="clearChatHistory()" class="p-1.5 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors cursor-pointer" title="Bersihkan Percakapan">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
                <button type="button" onclick="toggleChatbot()" class="p-1.5 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors cursor-pointer" title="Tutup Chat">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Messages Area -->
        <div id="chatbot-messages" class="flex-1 p-3.5 overflow-y-auto space-y-3 bg-slate-50/50 text-xs">
            <!-- Pesan Pembuka Default -->
            <div class="bg-white border border-slate-200/90 p-3.5 rounded-xl text-slate-700 shadow-xs leading-relaxed space-y-2.5">
                <div class="flex items-center gap-1.5 font-bold text-xs text-slate-800">
                    <span class="w-1.5 h-3.5 bg-emerald-600 rounded-full inline-block"></span>
                    <span>Pusat Bantuan Cepat</span>
                </div>
                <p class="text-xs text-slate-600">Pilih topik bantuan di bawah atau ketik langsung pertanyaan Anda:</p>
                <div class="grid grid-cols-2 gap-2 pt-1">
                    <button type="button" onclick="sendQuickPrompt('Cara melakukan absensi masuk')" class="flex items-center gap-1.5 bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 border border-slate-200/90 hover:border-emerald-300 px-2 py-2 rounded-xl text-[11px] font-medium transition-all shadow-2xs hover:shadow-xs cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="whitespace-nowrap">Absen Masuk</span>
                    </button>
                    <button type="button" onclick="sendQuickPrompt('Kapan dihitung terlambat?')" class="flex items-center gap-1.5 bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 border border-slate-200/90 hover:border-emerald-300 px-2 py-2 rounded-xl text-[11px] font-medium transition-all shadow-2xs hover:shadow-xs cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="whitespace-nowrap">Jam & Telat</span>
                    </button>
                    <button type="button" onclick="sendQuickPrompt('Kenapa deteksi wajah saya gagal?')" class="flex items-center gap-1.5 bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 border border-slate-200/90 hover:border-emerald-300 px-2 py-2 rounded-xl text-[11px] font-medium transition-all shadow-2xs hover:shadow-xs cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                        <span class="whitespace-nowrap">Kamera</span>
                    </button>
                    <button type="button" onclick="sendQuickPrompt('Berapa meter radius kantor?')" class="flex items-center gap-1.5 bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 border border-slate-200/90 hover:border-emerald-300 px-2 py-2 rounded-xl text-[11px] font-medium transition-all shadow-2xs hover:shadow-xs cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        <span class="whitespace-nowrap">Radius GPS</span>
                    </button>
                    <button type="button" onclick="sendQuickPrompt('Cara melihat penggajian')" class="col-span-2 flex items-center justify-center gap-1.5 bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 border border-slate-200/90 hover:border-emerald-300 px-3 py-2 rounded-xl text-[11px] font-medium transition-all shadow-2xs hover:shadow-xs cursor-pointer text-center">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span class="whitespace-nowrap">Slip Gaji</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Chat Input Form -->
        <form id="chatbot-form" onsubmit="handleChatSubmit(event)" class="p-2.5 bg-white border-t border-slate-200 flex items-center space-x-2 shrink-0">
            <input type="text" id="chatbot-input" placeholder="Tulis pertanyaan..." autocomplete="off" class="flex-1 bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:bg-white transition-all">
            <button type="submit" id="chatbot-send-btn" class="w-9 h-9 bg-[#11763e] hover:bg-[#0a4520] active:scale-95 text-white rounded-xl flex items-center justify-center shrink-0 shadow-xs transition-all cursor-pointer" title="Kirim">
                <svg class="w-4 h-4 translate-x-0.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
        </form>

    </div>

    <!-- Tombol Launcher Mengambang -->
    <div class="flex items-center space-x-2.5 justify-end">
        <!-- Floating Tooltip / Invitation Bubble (Tampil di desktop lg: ke atas agar tidak menumpuk di atas tombol Presensi HP) -->
        <button type="button" id="chatbot-badge-prompt" onclick="toggleChatbot()" class="hidden lg:inline-flex items-center gap-2 bg-white text-slate-700 hover:text-emerald-700 text-xs font-semibold px-3.5 py-2 rounded-full shadow-md border border-slate-200/90 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 cursor-pointer whitespace-nowrap shrink-0">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
            <span class="leading-none whitespace-nowrap">Bantuan Presensi & HRIS</span>
            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
        </button>

        <button type="button" id="chatbot-toggle-btn" onclick="toggleChatbot()" class="relative flex items-center justify-center w-12 h-12 bg-gradient-to-tr from-[#0e5c2b] to-[#16a34a] hover:from-[#0a4520] hover:to-[#15803d] text-white rounded-full shadow-lg shadow-emerald-950/30 hover:scale-105 active:scale-95 transition-all duration-300 focus:outline-none cursor-pointer group" title="Tanya Asisten Presensi">
            <!-- Icon Chat -->
            <svg id="chat-icon-open" class="w-5 h-5 transition-transform duration-300 group-hover:rotate-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
            <!-- Icon Tutup (X) -->
            <svg id="chat-icon-close" class="w-5 h-5 hidden transition-transform duration-300 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>

            <!-- Status Indicator -->
            <span id="chatbot-ping-dot" class="absolute top-0 right-0 flex h-2.5 w-2.5 pointer-events-none">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500 border border-white"></span>
            </span>
        </button>
    </div>

</div>

<script>
    window.isChatbotOpen = false;
    window.chatEndpoint = "{{ route('bantuan.chat') }}";
    window.csrfToken = "{{ csrf_token() }}";

    window.toggleChatbot = function() {
        const win = document.getElementById('chatbot-window');
        const iconOpen = document.getElementById('chat-icon-open');
        const iconClose = document.getElementById('chat-icon-close');
        const badgePrompt = document.getElementById('chatbot-badge-prompt');
        const pingDot = document.getElementById('chatbot-ping-dot');
        
        window.isChatbotOpen = !window.isChatbotOpen;
        if (window.isChatbotOpen) {
            win.style.display = 'flex';
            if (iconOpen) iconOpen.classList.add('hidden');
            if (iconClose) iconClose.classList.remove('hidden');
            if (badgePrompt) badgePrompt.classList.add('hidden');
            if (pingDot) pingDot.classList.add('hidden');
            setTimeout(() => {
                document.getElementById('chatbot-input')?.focus();
            }, 100);
            scrollChatToBottom();
        } else {
            win.style.display = 'none';
            if (iconOpen) iconOpen.classList.remove('hidden');
            if (iconClose) iconClose.classList.add('hidden');
            if (badgePrompt) badgePrompt.classList.remove('hidden');
            if (pingDot) pingDot.classList.remove('hidden');
        }
    };

    function scrollChatToBottom() {
        const container = document.getElementById('chatbot-messages');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }

    function formatBotReply(text) {
        if (!text) return '';
        // Konversi markdown bold **teks** ke <strong>teks</strong>
        let formatted = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        // Konversi baris baru \n ke <br>
        formatted = formatted.replace(/\n/g, '<br>');
        return formatted;
    }

    function appendUserMessage(text) {
        const container = document.getElementById('chatbot-messages');
        const msgDiv = document.createElement('div');
        msgDiv.className = 'flex justify-end';
        msgDiv.innerHTML = `
            <div class="bg-[#11763e] text-white px-3.5 py-2 rounded-2xl rounded-tr-xs shadow-xs max-w-[85%] leading-relaxed text-xs break-words">
                ${escapeHtml(text)}
            </div>
        `;
        container.appendChild(msgDiv);
        scrollChatToBottom();
    }

    function appendBotLoading() {
        const container = document.getElementById('chatbot-messages');
        const loaderDiv = document.createElement('div');
        loaderDiv.id = 'chatbot-typing-indicator';
        loaderDiv.className = 'flex items-start space-x-2.5';
        loaderDiv.innerHTML = `
            <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold shrink-0 text-[11px] shadow-sm">
                AI
            </div>
            <div class="bg-white border border-slate-200/80 p-3 rounded-2xl rounded-tl-sm text-slate-500 shadow-sm flex items-center space-x-1.5">
                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-bounce"></span>
                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-bounce" style="animation-delay: 0.15s"></span>
                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-bounce" style="animation-delay: 0.3s"></span>
            </div>
        `;
        container.appendChild(loaderDiv);
        scrollChatToBottom();
    }

    function removeBotLoading() {
        const loader = document.getElementById('chatbot-typing-indicator');
        if (loader) loader.remove();
    }

    function appendBotMessage(replyHtml, suggestions = []) {
        removeBotLoading();
        const container = document.getElementById('chatbot-messages');
        const msgDiv = document.createElement('div');
        msgDiv.className = 'flex items-start space-x-2.5';
        
        let suggestionsHtml = '';
        if (suggestions && suggestions.length > 0) {
            suggestionsHtml = '<div class="pt-2 flex flex-wrap gap-1.5 border-t border-slate-100 mt-2">';
            suggestions.forEach(sug => {
                suggestionsHtml += `<button type="button" onclick="sendQuickPrompt('${escapeHtml(sug)}')" class="inline-flex items-center gap-1 bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 border border-slate-200 hover:border-emerald-300 px-2 py-1 rounded-md text-[11px] font-medium transition-colors cursor-pointer"><svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>${escapeHtml(sug)}</button>`;
            });
            suggestionsHtml += '</div>';
        }

        msgDiv.innerHTML = `
            <div class="bg-white border border-slate-200/90 p-3.5 rounded-2xl rounded-tl-xs text-slate-700 shadow-xs max-w-[90%] leading-relaxed space-y-2 break-words">
                <div class="text-xs text-slate-700">${replyHtml}</div>
                ${suggestionsHtml}
            </div>
        `;
        container.appendChild(msgDiv);
        scrollChatToBottom();
    }

    window.sendQuickPrompt = function(text) {
        if (!window.isChatbotOpen) {
            window.toggleChatbot();
        }
        const input = document.getElementById('chatbot-input');
        if (input) {
            input.value = text;
            window.handleChatSubmit(new Event('submit'));
        }
    };

    window.handleChatSubmit = async function(e) {
        if (e) e.preventDefault();
        const input = document.getElementById('chatbot-input');
        const userText = input ? input.value.trim() : '';
        if (!userText) return;

        input.value = '';
        appendUserMessage(userText);
        appendBotLoading();

        try {
            const response = await fetch(chatEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: userText })
            });

            const data = await response.json();
            if (data && data.success) {
                appendBotMessage(formatBotReply(data.reply), data.suggestions || []);
            } else {
                appendBotMessage('Maaf, saya sedang tidak dapat merespons saat ini. Silakan coba lagi atau hubungi Tim IT.');
            }
        } catch (error) {
            console.error('Chatbot error:', error);
            appendBotMessage('Terjadi gangguan jaringan. Pastikan koneksi internet Anda aktif.');
        }
    }

    function clearChatHistory() {
        const container = document.getElementById('chatbot-messages');
        if (container) {
            container.innerHTML = `
                <div class="flex items-start space-x-2.5">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold shrink-0 text-[11px] shadow-sm">
                        AI
                    </div>
                    <div class="bg-white border border-slate-200/80 p-3 rounded-2xl rounded-tl-sm text-slate-700 shadow-sm max-w-[85%] leading-relaxed space-y-1.5">
                        <p>Obrolan telah dibersihkan. Halo! 👋 Ada yang bisa saya bantu hari ini?</p>
                    </div>
                </div>
            `;
        }
    }

    function escapeHtml(string) {
        const entityMap = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
            '/': '&#x2F;'
        };
        return String(string).replace(/[&<>"'\/]/g, function (s) {
            return entityMap[s];
        });
    }
</script>
