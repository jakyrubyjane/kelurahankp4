@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero -->
<section class="bg-white text-center py-16 px-4">
    <h1 class="text-3xl md:text-5xl font-bold mb-4">
        Kelurahan <span class="text-yellow-500">Kampung Empat</span>
    </h1>
    <p class="text-base md:text-lg text-gray-600 mb-6 max-w-2xl mx-auto">
        Pusat informasi dan layanan digital untuk warga yang lebih baik dan transparan.
    </p>
    <div class="flex justify-center gap-4 flex-wrap">
        <a href="#" class="bg-blue-700 text-white px-5 py-2 rounded hover:bg-blue-800">Lihat Profil</a>
        <a href="#" class="bg-gray-200 text-blue-700 px-5 py-2 rounded hover:bg-gray-300">Hubungi Kami</a>
    </div>
</section>

<!-- Fitur -->
<section class="py-12 px-4 bg-gray-100">
    <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded shadow text-center">
            <h3 class="text-lg font-semibold text-blue-800 mb-2">Administrasi Cepat</h3>
            <p class="text-gray-600 text-sm leading-relaxed">Ajukan surat pengantar, domisili, dan lainnya secara online.</p>
        </div>
        <div class="bg-white p-6 rounded shadow text-center">
            <h3 class="text-lg font-semibold text-blue-800 mb-2">Layanan Warga</h3>
            <p class="text-gray-600 text-sm leading-relaxed">Pengaduan, konsultasi, dan bantuan langsung di genggaman.</p>
        </div>
        <div class="bg-white p-6 rounded shadow text-center">
            <h3 class="text-lg font-semibold text-blue-800 mb-2">Peta Wilayah</h3>
            <p class="text-gray-600 text-sm leading-relaxed">Peta interaktif kelurahan lengkap dengan RT/RW & fasilitas umum.</p>
        </div>
    </div>
</section>

<!-- Sambutan -->
<section class="bg-white py-12 px-4">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-8">
        <div class="md:w-1/2 w-full">
            <img src="https://source.unsplash.com/500x500/?person,portrait" alt="Lurah"
                class="rounded shadow w-full h-auto object-cover">
        </div>
        <div class="md:w-1/2 w-full">
            <h2 class="text-2xl font-bold text-blue-900 mb-4">Sambutan Lurah</h2>
            <p class="text-gray-700 leading-relaxed text-justify">
                Selamat datang di website resmi Kelurahan Kampung Empat. Website ini kami hadirkan untuk meningkatkan transparansi,
                kemudahan akses informasi, dan pelayanan yang optimal kepada seluruh warga. Semoga platform ini bermanfaat bagi kita semua.
            </p>
        </div>
    </div>
</section>

<!-- Artikel Terbaru -->
<section class="bg-gray-100 py-12 px-4">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl font-bold text-blue-900 mb-6 text-center">Artikel Terbaru</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach ($articles as $article)
                <div class="bg-white p-4 rounded shadow flex flex-col h-full">
                    @if ($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}"
                             class="w-full h-40 object-cover rounded mb-3"
                             alt="{{ $article->title }}">
                    @endif
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">{{ $article->title }}</h3>
                    <p class="text-sm text-gray-600 flex-1">{{ Str::limit(strip_tags($article->content), 100) }}</p>
                    <a href="{{ route('articles.show', $article->id) }}"
                       class="text-blue-600 text-sm mt-3 inline-block hover:underline">Baca selengkapnya</a>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('articles.index') }}" class="text-blue-700 hover:underline font-semibold">Lihat Semua Artikel</a>
        </div>
    </div>
</section>
@endsection
