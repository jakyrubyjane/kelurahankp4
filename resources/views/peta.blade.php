@extends('layouts.app')

@section('title', 'Peta Wilayah')

@section('content')
<section class="py-12 px-4 bg-white" x-data="{ 
    showModal: false, 
    modalImage: '', 
    modalTitle: '' 
}">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-blue-900 mb-10 text-center">Peta Kelurahan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Card: Jalur Evakuasi --}}
            <div 
                @click="showModal = true; modalImage = '{{ asset('images/petaevakuasi.png') }}'; modalTitle = 'Peta Jalur Evakuasi'"
                class="bg-gray-50 rounded-lg shadow hover:shadow-lg transition cursor-pointer"
            >
                <img src="{{ asset('images/petaevakuasi.png') }}" alt="Peta Jalur Evakuasi" class="rounded-t-lg w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Peta Jalur Evakuasi</h3>
                    <p class="text-sm text-gray-600">Peta ini menunjukkan rute evakuasi utama saat terjadi keadaan darurat.</p>
                </div>
            </div>

            {{-- Card: Peta Mangrove --}}
            <div 
                @click="showModal = true; modalImage = '{{ asset('images/petamangrove.png') }}'; modalTitle = 'Peta Mangrove'"
                class="bg-gray-50 rounded-lg shadow hover:shadow-lg transition cursor-pointer"
            >
                <img src="{{ asset('images/petamangrove.png') }}" alt="Peta Mangrove" class="rounded-t-lg w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Peta Mangrove</h3>
                    <p class="text-sm text-gray-600">Menampilkan sebaran kawasan hutan mangrove yang ada di Kelurahan Kampung Empat.</p>
                </div>
            </div>

            {{-- Card: Peta Rawan Bencana --}}
            <div 
                @click="showModal = true; modalImage = '{{ asset('images/petalongsor.png') }}'; modalTitle = 'Peta Rawan Bencana'"
                class="bg-gray-50 rounded-lg shadow hover:shadow-lg transition cursor-pointer"
            >
                <img src="{{ asset('images/petalongsor.png') }}" alt="Peta Rawan Bencana" class="rounded-t-lg w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Peta Rawan Bencana</h3>
                    <p class="text-sm text-gray-600">Peta ini menggambarkan wilayah-wilayah rawan bencana seperti banjir dan tanah longsor.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div 
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 px-4"
        x-show="showModal"
        x-transition
    >
        <div 
            class="bg-white rounded-lg overflow-hidden max-w-4xl w-full shadow-lg"
            @click.away="showModal = false"
        >
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="text-xl font-bold text-blue-900" x-text="modalTitle"></h3>
                <button class="text-gray-500 hover:text-red-600 text-2xl" @click="showModal = false">&times;</button>
            </div>
            <div class="p-4">
                <img :src="modalImage" alt="Detail Peta" class="w-full max-h-[75vh] object-contain">
            </div>
        </div>
    </div>
</section>
@endsection
