@extends('layouts.app')

@section('title', 'Daftar Artikel')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-blue-900">Daftar Artikel</h1>
        @auth
            <a href="{{ route('articles.create') }}"
               class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800 transition">
               + Tambah Artikel
            </a>
        @endauth
    </div>

    @forelse ($articles as $article)
        <div class="relative flex flex-col md:flex-row gap-4 mb-6 bg-white rounded-lg shadow-sm hover:shadow-lg transition-shadow duration-300 p-4">

            {{-- Tombol edit & hapus --}}
            @auth
                <div class="absolute top-4 right-4 flex gap-2">
                    <a href="{{ route('articles.edit', $article->id) }}" title="Edit" class="text-blue-600 hover:text-blue-800">
                        ✏️
                    </a>
                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Hapus" class="text-red-600 hover:text-red-800">🗑️</button>
                    </form>
                </div>
            @endauth

            {{-- Gambar artikel atau fallback --}}
            <div class="md:w-1/5 w-full">
                @if ($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                         class="w-full h-32 object-cover rounded">
                @else
                    <div class="w-full h-32 bg-gray-100 flex items-center justify-center text-gray-400 rounded">
                        Tidak ada gambar
                    </div>
                @endif
            </div>

            {{-- Konten artikel --}}
            <div class="md:w-4/5 w-full flex flex-col justify-between">
                <div>
                    {{-- Kategori jika ada relasi --}}
                    @if ($article->category ?? false)
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mb-1">
                            {{ $article->category->name }}
                        </span>
                    @endif

                    <h2 class="text-xl font-semibold text-blue-800 mb-1">{{ $article->title }}</h2>

                    {{-- Tanggal artikel --}}
                    <p class="text-xs text-gray-400 mb-1">
                        {{ $article->created_at->translatedFormat('d F Y') }}
                        @if ($article->user ?? false)
                            • oleh {{ $article->user->name }}
                        @endif
                    </p>

                    <p class="text-sm text-gray-600 leading-snug mb-2">{{ Str::limit(strip_tags($article->content), 120) }}</p>
                </div>
                <a href="{{ route('articles.show', $article->id) }}"
                   class="text-sm text-blue-600 hover:underline mt-2 self-start">Baca selengkapnya &rarr;</a>
            </div>
        </div>
    @empty
        <p class="text-center text-gray-500">Belum ada artikel yang tersedia.</p>
    @endforelse

    {{-- Pagination --}}
    <div class="mt-8">
        {{ $articles->links('pagination::tailwind') }}
    </div>
</div>
@endsection
