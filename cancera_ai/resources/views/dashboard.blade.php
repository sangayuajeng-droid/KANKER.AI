<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Banner Selamat Datang --}}
            <div class="bg-gradient-to-r from-blue-500 to-cyan-400 rounded-3xl shadow-xl overflow-hidden mb-10 text-white relative">
                <div class="p-8 md:p-12 relative z-10 w-full md:w-2/3">
                    <span class="bg-white/20 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide mb-4 inline-block">
                        Cancera.AI v1.0
                    </span>
                    <h1 class="text-3xl md:text-5xl font-extrabold mb-4 leading-tight">
                        Halo, {{ Auth::user()->name }}! 👋
                    </h1>
                    <p class="text-blue-50 text-lg mb-8 leading-relaxed">
                        Selamat datang di asisten cerdas kesehatan Anda. Kami siap membantu mendeteksi dini dan memberikan informasi seputar kanker.
                    </p>
                    
                    <div class="flex flex-wrap gap-4">
                        {{-- TOMBOL UTAMA (Sudah Diperbaiki) --}}
                        <a href="{{ route('chat.index') }}" class="bg-white text-blue-600 font-bold py-3 px-8 rounded-full shadow-lg hover:bg-blue-50 transition transform hover:-translate-y-1">
                            Mulai Konsultasi
                        </a>
                        <a href="{{ route('articles.index') }}" class="bg-blue-700/50 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-full transition backdrop-blur-sm border border-white/20">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>

                {{-- Hiasan Lingkaran Kanan --}}
                <div class="absolute right-0 top-0 h-full w-1/3 bg-white/10 skew-x-12 hidden md:block"></div>
                <div class="absolute -right-10 -bottom-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            </div>

            {{-- Grid Menu Cepat --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                {{-- Card 1: Artikel --}}
                <a href="{{ route('articles.index') }}" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition group">
                    <div class="w-14 h-14 bg-pink-100 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Cari Informasi</h3>
                    <p class="text-gray-500 text-sm">Temukan artikel dan panduan terbaru tentang pencegahan kanker.</p>
                </a>

                {{-- Card 2: Konsultasi AI (Sudah Diperbaiki) --}}
                <a href="{{ route('chat.index') }}" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition group">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Konsultasi AI</h3>
                    <p class="text-gray-500 text-sm">Tanya jawab interaktif dengan asisten cerdas kami secara real-time.</p>
                </a>

                {{-- Card 3: Profil --}}
                <a href="{{ route('profile.edit') }}" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition group">
                    <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Profil Saya</h3>
                    <p class="text-gray-500 text-sm">
                        Role: <span class="uppercase font-bold text-green-600">{{ Auth::user()->usertype }}</span><br>
                        Kelola data diri Anda di sini.
                    </p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>