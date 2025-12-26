<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            {{-- TOMBOL BACK KE DASHBOARD --}}
            <a href="{{ route('dashboard') }}" class="mr-3 p-2 -ml-2 rounded-full text-gray-500 hover:text-blue-700 hover:bg-blue-100 transition duration-200 group" title="Kembali ke Dashboard">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 transform group-hover:-translate-x-1 transition-transform">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>

            {{-- Judul Halaman --}}
            <h2 class="font-bold text-xl text-blue-900 leading-tight flex items-center gap-2">
                {{-- Icon Buku/Artikel --}}
                <svg class="w-6 h-6 text-blue-500 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Artikel & Informasi
            </h2>
            
            {{-- PENGAMAN: Tombol Buat hanya untuk Admin --}}
            @if(Auth::user() && Auth::user()->usertype == 'admin')
                <a href="{{ route('articles.create') }}" class="ml-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-full shadow-md flex items-center transition transform hover:scale-105 text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Buat Artikel
                </a>
            @endif
            
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- FITUR BARU: Pesan Sukses (Muncul jika berhasil edit/hapus/buat) --}}
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Grid Artikel --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                @forelse($articles as $article)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition duration-300 flex flex-col h-full group relative">
                        
                        {{-- Gambar Artikel --}}
                        <div class="h-48 bg-gray-200 relative overflow-hidden">
                            @if($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-400 to-cyan-300 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            <span class="absolute top-4 right-4 bg-white/90 backdrop-blur text-blue-800 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                                {{ $article->category }}
                            </span>
                        </div>

                        {{-- Isi Card --}}
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex items-center text-xs text-gray-500 mb-3 space-x-2">
                                <span>{{ $article->created_at->format('d M Y') }}</span>
                                <span>&bull;</span>
                                <span>{{ $article->author }}</span>
                            </div>

                            <h3 class="text-xl font-bold text-gray-900 mb-2 leading-snug group-hover:text-blue-600 transition">
                                {{ $article->title }}
                            </h3>
                            
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3 flex-grow">
                                {{ $article->excerpt }}
                            </p>

                            {{-- Bagian Bawah: Baca Selengkapnya & Tombol Aksi --}}
                            <div class="flex justify-between items-center mt-auto pt-4 border-t border-gray-50">
                                <a href="{{ route('articles.show', $article->slug) }}" class="text-blue-600 font-semibold text-sm hover:underline flex items-center">
                                    Baca Selengkapnya 
                                </a>

                                {{-- FITUR BARU: Tombol Edit & Hapus (Hanya Admin) --}}
                                @if(Auth::user() && Auth::user()->usertype == 'admin')
                                    <div class="flex space-x-2">
                                        {{-- Tombol Edit (Kuning) --}}
                                        <a href="{{ route('articles.edit', $article->id) }}" class="text-yellow-500 hover:text-yellow-600 p-1 transition" title="Edit Artikel">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>

                                        {{-- Tombol Hapus (Merah) --}}
                                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini? Data tidak bisa dikembalikan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-600 p-1 transition" title="Hapus Artikel">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 md:col-span-3 text-center py-20">
                        <p class="text-gray-500">Belum ada artikel.</p>
                    </div>
                @endforelse

            </div>

            <div class="mt-8">
                {{ $articles->links() }}
            </div>
        </div>
    </div>
</x-app-layout>