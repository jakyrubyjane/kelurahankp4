<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    // Hanya izinkan tamu mengakses index dan show
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    // Tampilkan daftar artikel
    public function index()
    {
        $articles = Article::latest()->paginate(5);
        return view('articles.index', compact('articles'));
    }

    // Form tambah artikel
    public function create()
    {
        return view('articles.create');
    }

    // Simpan artikel baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'image'        => 'nullable|file|mimes:jpeg,jpg,png,webp,svg|max:10240',
            'youtube_link' => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            $filename = 'articles/' . uniqid() . '.' . $request->image->extension();
            $request->image->storeAs('public', $filename);
            $validated['image'] = $filename;
        }

        Article::create($validated);

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil ditambahkan!');
    }

    // Tampilkan detail artikel
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    // Form edit artikel
    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    // Update artikel
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'image'        => 'nullable|file|mimes:jpeg,jpg,png,webp,svg|max:10240',
            'youtube_link' => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }

            $filename = 'articles/' . uniqid() . '.' . $request->image->extension();
            $request->image->storeAs('public', $filename);
            $validated['image'] = $filename;
        }

        $article->update($validated);

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    // Hapus artikel
    public function destroy(Article $article)
    {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil dihapus!');
    }
}
