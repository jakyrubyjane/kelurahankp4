@extends('layouts.app')

@section('title', $article->title)

@section('content')
<section class="py-12 px-4 sm:px-6 lg:px-8 bg-white">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-blue-900 mb-6 text-center">
            {{ $article->title }}
        </h1>

        {{-- Gambar Artikel --}}
        @if ($article->image)
            <div class="aspect-video mb-6 overflow-hidden rounded-lg shadow-md">
                <img 
                    src="{{ asset('storage/' . $article->image) }}" 
                    alt="Gambar Artikel" 
                    class="w-full h-full object-cover object-center"
                />
            </div>
        @endif

        {{-- Konten Artikel --}}
        @php
            // Bersihkan HTML dan bagi setiap 30 kata menjadi paragraf
            $cleanContent = strip_tags($article->content);
            $words = preg_split('/\s+/', $cleanContent);
            $paragraphs = [];

            $maxWordsPerParagraph = 30;
            for ($i = 0; $i < count($words); $i += $maxWordsPerParagraph) {
                $paragraphs[] = implode(' ', array_slice($words, $i, $maxWordsPerParagraph));
            }
        @endphp

        <article class="text-gray-800 leading-relaxed text-justify text-base sm:text-lg break-words space-y-6">
            @foreach ($paragraphs as $paragraph)
                <p class="whitespace-pre-line">{{ $paragraph }}</p>
            @endforeach
        </article>

        {{-- Video YouTube Jika Ada --}}
        @if (!empty($article->youtube_link))
            @php
                $embedUrl = null;

                if (preg_match('/youtu\.be\/([^\?&]+)/', $article->youtube_link, $matches)) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                } elseif (preg_match('/v=([^\?&]+)/', $article->youtube_link, $matches)) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                }
            @endphp

            @if ($embedUrl)
                <div class="mt-12">
                    <h2 class="text-xl font-semibold text-blue-800 mb-4 text-center">Video Terkait</h2>
                    <div class="relative" style="padding-top: 56.25%;">
                        <iframe 
                            class="absolute top-0 left-0 w-full h-full rounded shadow" 
                            src="{{ $embedUrl }}" 
                            title="YouTube Video" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            @endif
        @endif

        {{-- Tombol Kembali --}}
        <div class="mt-10 text-center">
            <a href="{{ route('articles.index') }}" class="text-blue-600 hover:underline">
                &larr; Kembali ke daftar artikel
            </a>
        </div>
    </div>
</section>
@endsection
