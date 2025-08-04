@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- Carousel Section --}}
<section x-data="{
        current: 0,
        images: [
            '{{ asset('images/slider1.jpg') }}',
            '{{ asset('images/slider2.jpg') }}',
            '{{ asset('images/slider3.jpg') }}'
        ],
        next() { this.current = (this.current + 1) % this.images.length },
        prev() { this.current = (this.current - 1 + this.images.length) % this.images.length },
        autoplay() {
            setInterval(() => this.next(), 5000);
        }
    }" 
    x-init="autoplay" 
    class="relative w-full overflow-hidden bg-black max-h-[500px]"
>
    <!-- Slides -->
    <template x-for="(image, index) in images" :key="index">
        <div x-show="current === index" class="w-full h-64 md:h-[500px] transition-all duration-700">
            <img :src="image" alt="" class="w-full h-full object-cover object-center">
        </div>
    </template>

    <!-- Prev/Next Controls -->
    <button @click="prev" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/30 hover:bg-white/50 text-white p-2 rounded-full">
        &#10094;
    </button>
    <button @click="next" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/30 hover:bg-white/50 text-white p-2 rounded-full">
        &#10095;
    </button>

    <!-- Indicators -->
    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-2">
        <template x-for="(image, index) in images" :key="index">
            <button @click="current = index"
                :class="{ 'bg-white': current === index, 'bg-white/50': current !== index }"
                class="w-3 h-3 rounded-full transition-all"></button>
        </template>
    </div>
</section>


{{-- Hero Section --}}
<section class="bg-white text-center py-16 px-4">
    <h1 class="text-4xl font-bold mb-4">Kelurahan <span class="text-yellow-500">Kampung Empat</span></h1>
    <p class="text-lg text-gray-600 mb-6">
        Pusat informasi dan layanan digital untuk warga yang lebih baik dan transparan
    </p>
    <div class="flex flex-col sm:flex-row justify-center gap-4">
        <a href="#" class="bg-blue-700 text-white px-5 py-2 rounded hover:bg-blue-800">Lihat Profil</a>
<a href="{{ route('pelayanan') }}" class="bg-gray-200 text-blue-700 px-5 py-2 rounded hover:bg-gray-300">Layanan</a>
    </div>
</section>

{{-- Fitur Layanan --}}
<section class="py-12 px-4 sm:px-6 bg-gray-100">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl sm:text-3xl font-bold mb-8 text-center text-blue-800">Layanan Kelurahan</h2>

        @php
            $layanan = [
                'Surat Keterangan Ahli Waris',
                'Surat Keterangan Tidak Mampu',
                'Surat Keterangan Keramaian',
                'Surat Keterangan Kematian',
                'Surat Keterangan Domisili',
                'Surat Keterangan Domisili Usaha',
                'Surat Keterangan Domisili Lembaga/Organisasi Partai Politik',
                'Surat Pengantar Perkawinan',
                'Legalisasi Surat Pernyataan Penguasaan Fisik Bidang Tanah',
                'Surat Keterangan',
                'Surat Rekomendasi',
                'Surat Pengantar',
                'Legalisasi',
                'Legalisir'
            ];

            $colors = ['bg-blue-100', 'bg-yellow-100', 'bg-green-100', 'bg-pink-100', 'bg-purple-100', 'bg-teal-100'];
        @endphp

        {{-- Scrollable container for all screen sizes --}}
        <div class="flex overflow-x-auto gap-4 snap-x snap-mandatory px-1 pb-2">
            @foreach ($layanan as $i => $item)
                <div class="flex-shrink-0 w-40 aspect-square {{ $colors[$i % count($colors)] }} rounded-xl shadow-md flex items-center justify-center text-center px-3 py-3 text-xs sm:text-sm font-semibold text-blue-800 snap-center transition duration-300 transform hover:-translate-y-1 hover:shadow-lg active:scale-95">
                    <span>{{ $item }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>







{{-- Keterangan --}}
<section class="bg-white py-12 px-6">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-8">
        <div class="md:w-1/2">
            <img src="https://source.unsplash.com/500x500/?person,portrait" alt="gambar" class="rounded shadow w-full object-cover aspect-square">
        </div>
        <div class="md:w-1/2">
            <h2 class="text-2xl font-bold text-blue-900 mb-4">Keterangan dan Sambutan</h2>
            <p class="text-gray-700 leading-relaxed">
                Selamat datang di website resmi Kelurahan Kampung Empat. Website ini kami hadirkan untuk meningkatkan transparansi...
            </p>
        </div>
    </div>
</section>

{{-- Artikel Terbaru --}}
<section class="bg-gray-100 py-12 px-6">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl font-bold text-blue-900 mb-6 text-center">Artikel Terbaru</h2>
        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3">
            @foreach ($articles as $article)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden flex flex-col">
                    @if ($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                             class="w-full h-40 object-cover">
                    @endif
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-lg font-semibold text-blue-800 mb-2">{{ $article->title }}</h3>
                        <p class="text-sm text-gray-600 flex-grow">{{ Str::limit($article->content, 100) }}</p>
                        <a href="{{ route('articles.show', $article->id) }}"
                           class="text-blue-600 text-sm mt-3 inline-block hover:underline font-medium">
                           Baca selengkapnya
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('articles.index') }}"
               class="text-blue-700 hover:underline font-semibold">
               Lihat Semua Artikel
            </a>
        </div>
    </div>
</section>



@endsection
