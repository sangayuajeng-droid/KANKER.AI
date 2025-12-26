<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Menampilkan daftar artikel.
     */
    public function index()
    {

        $articles = Article::where('is_published', true)
                            ->latest()
                            ->paginate(6);

        return view('articles.index', compact('articles'));
    }

    /**
     * Menampilkan formulir pembuatan artikel baru.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Menyimpan artikel baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi data (Judul & Konten wajib diisi)
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Maks 2MB
        ]);

        // 2. Upload Gambar (Jika ada)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('article-images', 'public');
        }

        // 3. Simpan ke Database
        Article::create([
            'title' => $request->title,
            'slug' => \Illuminate\Support\Str::slug($request->title) . '-' . \Illuminate\Support\Str::random(5),
            'content' => $request->content,
            'excerpt' => \Illuminate\Support\Str::limit(strip_tags($request->content), 150), // Ambil 150 huruf pertama untuk cuplikan
            'category' => $request->category,
            'author' => auth()->user()->name, // Otomatis pakai nama user yang login
            'image' => $imagePath,
            'is_published' => true,
        ]);

        // 4. Kembali ke halaman artikel dengan pesan sukses
        return redirect()->route('articles.index')->with('success', 'Artikel berhasil diterbitkan!');
    }
    /**
     * Menampilkan detail artikel lengkap.
     */
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }
    
    /**
     * Menampilkan form edit artikel.
     */
    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    /**
     * Memproses update data artikel.
     */
    public function update(Request $request, Article $article)
    {
        // 1. Validasi
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // 2. Siapkan data yang akan diupdate
        $data = [
            'title' => $request->title,
            'content' => $request->content,
            'category' => $request->category,
            // Update slug jika judul berubah
            'slug' => \Illuminate\Support\Str::slug($request->title) . '-' . \Illuminate\Support\Str::random(5),
            'excerpt' => \Illuminate\Support\Str::limit(strip_tags($request->content), 150),
        ];

        // 3. Cek apakah ada gambar baru?
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada (opsional, biar hemat storage)
            if ($article->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($article->image);
            }
            // Upload gambar baru
            $data['image'] = $request->file('image')->store('article-images', 'public');
        }

        // 4. Update Database
        $article->update($data);

        // 5. Kembali ke halaman daftar
        return redirect()->route('articles.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Menghapus artikel.
     */
    public function destroy(Article $article)
    {
        // Hapus gambar dari penyimpanan
        if ($article->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($article->image);
        }

        // Hapus data dari database
        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil dihapus!');
    }
}