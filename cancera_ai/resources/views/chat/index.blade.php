<x-app-layout>
    {{-- BAGIAN HEADER --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                {{-- Tombol Back --}}
                <a href="{{ route('dashboard') }}" class="mr-3 p-2 -ml-2 rounded-full text-gray-500 hover:text-blue-700 hover:bg-blue-100 transition duration-200 group" title="Kembali ke Dashboard">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 transform group-hover:-translate-x-1 transition-transform">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                </a>

                <h2 class="font-bold text-xl text-blue-900 leading-tight flex items-center gap-2">
                    <svg class="w-6 h-6 text-blue-500 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                    Konsultasi AI (Dr. Cancera)
                </h2>
            </div>
        </div>
    </x-slot>

    {{-- CONTAINER UTAMA (FIX: Menggunakan overflow-hidden agar tidak bisa digeser layar utamanya) --}}
    <div class="flex flex-col h-[calc(100vh-73px)] overflow-hidden bg-slate-50">
        
        <div class="flex-1 flex flex-col h-full w-full max-w-7xl mx-auto sm:px-6 lg:px-8 py-4 overflow-hidden">
            
            <div class="bg-white shadow-xl sm:rounded-2xl flex flex-col h-full border border-gray-100 relative overflow-hidden rounded-none">

                {{-- AREA CHAT (SCROLLABLE) --}}
                {{-- FIX: Scroll hanya terjadi di dalam div ini --}}
                <div id="chat-container" class="flex-1 overflow-y-auto p-4 md:p-6 space-y-6 scroll-smooth">
                    
                    @if($chats->isEmpty())
                        <div class="flex flex-col items-center justify-center h-full text-center opacity-60 px-4">
                            <div class="bg-blue-100 p-4 rounded-full mb-4 animate-bounce-slow">
                                <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-700">Halo, {{ Auth::user()->name }}! 👋</h3>
                            <p class="text-sm text-gray-500 max-w-md mt-2">
                                Saya Dr. Cancera. Silakan tanya apa saja tentang kesehatan.
                            </p>
                        </div>
                    @endif

                    @foreach($chats as $chat)
                        @if($chat->sender == 'user')
                            {{-- BUBBLE USER --}}
                            <div class="flex justify-end mb-4 animate-fade-in-up">
                                <div class="max-w-[85%] md:max-w-[75%]">
                                    <div class="bg-blue-600 text-white rounded-2xl rounded-tr-none px-5 py-3 shadow-md">
                                        <p class="text-sm md:text-base leading-relaxed whitespace-pre-wrap">{{ $chat->message }}</p>
                                    </div>
                                    <div class="text-[10px] text-gray-400 text-right mt-1 mr-1">{{ $chat->created_at->format('H:i') }}</div>
                                </div>
                            </div>
                        @else
                            {{-- BUBBLE AI --}}
                            <div class="flex justify-start mb-4 animate-fade-in-up items-start">
                                <div class="mr-3 flex-shrink-0 mt-1">
                                    <div class="h-10 w-10 rounded-full bg-teal-100 flex items-center justify-center border border-teal-200 shadow-sm">
                                        <svg class="w-6 h-6 text-teal-600" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20Z" fill="currentColor" opacity="0.2"/><path d="M12 6C10.34 6 9 7.34 9 9C9 10.66 10.34 12 12 12C13.66 12 15 10.66 15 9C15 7.34 13.66 6 12 6ZM12 10C11.45 10 11 9.55 11 9C11 8.45 11.45 8 12 8C12.55 8 13 8.45 13 9C13 9.55 12.55 10 12 10Z" fill="currentColor"/><path d="M15 13H16.5V14.5H18V13H19.5V11.5H18V10H16.5V11.5H15V13Z" fill="#EF4444"/></svg>
                                    </div>
                                </div>
                                <div class="max-w-[90%] md:max-w-[80%]">
                                    <div class="bg-gray-100 text-gray-800 rounded-2xl rounded-tl-none px-5 py-4 shadow-sm relative">
                                        <span class="text-xs font-bold text-teal-700 mb-1 block">Dr. Cancera (AI)</span>
                                        <div class="prose prose-sm max-w-none prose-blue">
                                            {!! nl2br(e($chat->message)) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach

                    {{-- Loading Animation --}}
                    <div id="loading-indicator" class="hidden flex justify-start mb-4 items-start animate-pulse">
                        <div class="mr-3 flex-shrink-0 mt-1">
                             <div class="h-10 w-10 rounded-full bg-gray-50 flex items-center justify-center border border-gray-200">
                                 <svg class="w-6 h-6 text-gray-400 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </div>
                        </div>
                        <div class="bg-gray-50 border border-gray-200 rounded-2xl rounded-tl-none px-5 py-3 shadow-sm flex items-center space-x-1">
                            <span class="text-xs text-gray-500">Sedang berpikir...</span>
                        </div>
                    </div>
                    
                </div>

                {{-- AREA INPUT (FIXED BOTTOM - ESTETIK) --}}
                <div class="bg-white border-t border-gray-100 px-4 py-4 md:px-6">
                    <form action="{{ route('chat.send') }}" method="POST" class="flex space-x-3 items-end" onsubmit="showLoading()">
                        @csrf
                        <div class="flex-grow relative">
                            <textarea 
                                id="messageInput"
                                name="message" 
                                rows="1" 
                                required
                                placeholder="Ketik pertanyaan kesehatan Anda..." 
                                class="w-full rounded-full border-gray-300 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 pl-6 pr-12 py-3 resize-none overflow-hidden shadow-sm text-gray-700 transition-all max-h-32 min-h-[50px] flex items-center"
                                oninput="resizeTextarea(this)"
                                onkeydown="handleEnter(event)"></textarea>
                                
                                {{-- Icon Send di Dalam Textarea --}}
                                <button id="sendButton" type="submit" class="absolute right-2 top-1.5 bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-full transition-colors shadow-sm h-9 w-9 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4 transform rotate-45 ml-0.5">
                                      <path d="M3.478 2.405a.75.75 0 00-.926.94l2.432 7.905H13.5a.75.75 0 010 1.5H4.984l-2.432 7.905a.75.75 0 00.926.94 60.519 60.519 0 0018.445-8.986.75.75 0 000-1.218A60.517 60.517 0 003.478 2.405z" />
                                    </svg>
                                </button>
                        </div>
                    </form>
                    <p class="text-[10px] text-gray-400 text-center mt-2">
                        Dr. Cancera adalah AI. Mohon verifikasi info medis ke dokter asli.
                    </p>
                </div>

            </div>
        </div>
    </div>

    {{-- Script JavaScript --}}
    <script>
        const chatContainer = document.getElementById('chat-container');
        const loadingIndicator = document.getElementById('loading-indicator');
        const sendButton = document.getElementById('sendButton');
        const messageInput = document.getElementById('messageInput');

        function scrollToBottom() {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        function resizeTextarea(el) {
            el.style.height = 'auto';
            el.style.height = (el.scrollHeight) + 'px';
        }

        function handleEnter(e) {
             if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (messageInput.value.trim() !== '') {
                    e.target.form.submit();
                    showLoading();
                }
            }
        }

        function showLoading() {
            if (messageInput.value.trim() === '') return;
            loadingIndicator.classList.remove('hidden');
            loadingIndicator.classList.add('flex');
            scrollToBottom();
            
            // Animasi tombol kirim
            sendButton.disabled = true;
            sendButton.innerHTML = '<svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
        }

        window.onload = function() {
            scrollToBottom();
            messageInput.focus();
        };
    </script>

    <style>
        /* Sembunyikan scrollbar utama browser biar rapi */
        body { overflow: hidden; }
        
        #chat-container::-webkit-scrollbar { width: 5px; }
        #chat-container::-webkit-scrollbar-track { background: transparent; }
        #chat-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        #chat-container::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .animate-fade-in-up { animation: fadeInUp 0.4s ease-out both; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-app-layout>