<x-app-layout>
    {{-- Header dengan Tombol Kembali --}}
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('articles.index') }}" class="p-2 bg-white rounded-full text-gray-500 hover:text-blue-600 shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-xl text-gray-800 leading-tight truncate">
                {{ $article->title }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <article class="bg-white overflow-hidden shadow-sm sm:rounded-2xl">
                
                {{-- Gambar Utama (Cover Image) --}}
                <div class="w-full h-64 md:h-96 relative bg-gray-200">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                    @else
                        {{-- Placeholder Pattern jika tidak ada gambar --}}
                        <div class="w-full h-full bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center opacity-90">
                            <svg class="w-24 h-24 text-white opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                        </div>
                    @endif
                    
                    {{-- Badge Kategori --}}
                    <div class="absolute top-4 left-4 bg-blue-600 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                        {{ $article->category }}
                    </div>
                </div>

                {{-- Konten Artikel --}}
                <div class="p-8 md:p-12">
                    {{-- Meta Data (Penulis & Tanggal) --}}
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-8 pb-4 border-b border-gray-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold">
                                {{ substr($article->author, 0, 1) }}
                            </div>
                            <span>Ditulis oleh <span class="font-semibold text-gray-700">{{ $article->author }}</span></span>
                        </div>
                        <time>{{ $article->created_at->format('d M Y') }}</time>
                    </div>

                    {{-- Judul Besar --}}
                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 leading-tight">
                        {{ $article->title }}
                    </h1>

                    {{-- Isi Teks (Otomatis mengatur paragraf) --}}
                    <div class="prose prose-lg prose-blue max-w-none text-gray-700 leading-relaxed">
                        {{-- nl2br berfungsi mengubah Enter menjadi baris baru HTML --}}
                        {!! nl2br(e($article->content)) !!}
                    </div>

                    {{-- Bagian Bawah --}}
                    <div class="mt-12 pt-8 border-t border-gray-100">
                        <h4 class="font-bold text-gray-900 mb-4">Bagikan informasi ini:</h4>
                        <div class="flex gap-4">
                            <button class="px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 text-sm font-semibold transition">Facebook</button>
                            <button class="px-4 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 text-sm font-semibold transition">WhatsApp</button>
                            <button class="px-4 py-2 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 text-sm font-semibold transition">Copy Link</button>
                        </div>
                    </div>
                </div>

            </article>
        </div>
    </div>
</x-app-layout>