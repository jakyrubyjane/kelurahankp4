<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Artikel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    
</head>
<body class="bg-gray-100">

    <!-- Container -->
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-3xl bg-white p-8 rounded-lg shadow-md">
            <h1 class="text-2xl font-bold text-blue-900 mb-6 text-center">Tambah Artikel</h1>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Judul Artikel -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Artikel</label>
                    <input type="text" name="title" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>

              <!-- Konten Artikel -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Konten Artikel</label>
    <textarea name="content" id="content" rows="6"
        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        required>{{ old('content', $article->content ?? '') }}</textarea>
</div>


                <!-- Gambar -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar (wajib)</label>
    <input type="file" name="image" accept="image/*" required
        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
</div>

<!-- Link YouTube -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Link YouTube (opsional)</label>
    <input type="url" name="youtube_link" placeholder="https://www.youtube.com/watch?v=..." 
        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
</div>


                <!-- Tombol -->
                <div class="flex justify-between items-center pt-4">
                    <a href="{{ route('articles.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>
                    <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Simpan Artikel</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
