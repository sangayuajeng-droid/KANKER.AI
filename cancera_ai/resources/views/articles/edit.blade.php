<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-blue-900 leading-tight">
            Edit Artikel: {{ $article->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    {{-- Form Edit --}}
                    <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf 
                        @method('PUT') {{-- PENTING: Mengubah metode POST menjadi PUT untuk update --}}

                        {{-- Judul --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Judul Artikel</label>
                            <input type="text" name="title" value="{{ old('title', $article->title) }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        {{-- Kategori --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Kategori</label>
                            <select name="category" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="Berita" {{ $article->category == 'Berita' ? 'selected' : '' }}>Berita</option>
                                <option value="Tips Kesehatan" {{ $article->category == 'Tips Kesehatan' ? 'selected' : '' }}>Tips Kesehatan</option>
                                <option value="Pencegahan" {{ $article->category == 'Pencegahan' ? 'selected' : '' }}>Pencegahan</option>
                                <option value="Teknologi" {{ $article->category == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                            </select>
                        </div>

                        {{-- Gambar --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Ganti Gambar (Opsional)</label>
                            @if($article->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $article->image) }}" class="w-32 h-20 object-cover rounded-lg border">
                                    <p class="text-xs text-gray-500 mt-1">Gambar saat ini</p>
                                </div>
                            @endif
                            <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                        </div>

                        {{-- Isi --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Isi Artikel</label>
                            <textarea name="content" rows="10" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('content', $article->content) }}</textarea>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex justify-end gap-3 pt-4 border-t">
                            <a href="{{ route('articles.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Batal</a>
                            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 shadow-lg">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>