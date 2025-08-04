@extends('layouts.app')

@section('title', 'Edit Artikel')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-4">
    <h1 class="text-2xl font-bold text-blue-900 mb-6">Edit Artikel</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700">Judul Artikel</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Konten Artikel</label>
            <textarea name="content" rows="6" class="w-full border rounded px-3 py-2" required>{{ old('content', $article->content) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Gambar Baru (opsional)</label>
            <input type="file" name="image" class="w-full">
            @if ($article->image)
                <p class="text-sm mt-2">Gambar saat ini: <img src="{{ asset('storage/' . $article->image) }}" class="h-20 inline-block ml-2"></p>
            @endif
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Link YouTube (opsional)</label>
            <input type="url" name="youtube_link" value="{{ old('youtube_link', $article->youtube_link) }}" class="w-full border rounded px-3 py-2">
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('articles.index') }}" class="text-sm text-gray-600 hover:underline">← Kembali</a>
            <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
