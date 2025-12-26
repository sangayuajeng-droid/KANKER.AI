<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-blue-900 leading-tight">
            {{ __('Tulis Artikel Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    {{-- Form Mulai --}}
                    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf {{-- Token keamanan wajib --}}

                        {{-- Input Judul --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 font-bold mb-1">Judul Artikel</label>
                            <input type="text" name="title" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: Manfaat Buah Merah untuk Kanker">
                        </div>

                        {{-- Input Kategori --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 font-bold mb-1">Kategori</label>
                            <select name="category" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="Berita">Berita</option>
                                <option value="Tips Kesehatan">Tips Kesehatan</option>
                                <option value="Pencegahan">Pencegahan</option>
                                <option value="Teknologi">Teknologi</option>
                            </select>
                        </div>

                        {{-- Input Gambar --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 font-bold mb-1">Gambar Utama (Opsional)</label>
                            <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                        </div>

                        {{-- Input Isi Artikel --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 font-bold mb-1">Isi Artikel</label>
                            <textarea name="content" rows="10" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Tulis konten lengkap di sini..."></textarea>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex justify-end gap-3 pt-4 border-t">
                            <a href="{{ route('articles.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">Batal</a>
                            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 shadow-lg transition transform hover:-translate-y-0.5">
                                Terbitkan Artikel
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>