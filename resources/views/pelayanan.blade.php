@extends('layouts.app')

@section('title', 'Pelayanan')

@section('content')
<section class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto text-center mt-10">
    <h1 class="text-3xl font-bold text-primary mb-4">Layanan Kelurahan</h1>
    <p class="text-gray-700 mb-6">
        Untuk informasi atau bantuan layanan kelurahan, Anda dapat langsung menghubungi kami melalui WhatsApp.
    </p>
    <a href="https://wa.me/6282195162474" target="_blank"
       class="inline-flex items-center px-5 py-3 bg-primary text-white rounded hover:bg-blue-900 transition">
        <svg class="w-5 h-5 mr-2 fill-current" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 .4C7.3.4.4 7.3.4 16c0 2.8.7 5.5 2.1 7.9L0 32l8.4-2.2c2.3 1.3 5 2.1 7.6 2.1 8.7 0 15.6-6.9 15.6-15.6S24.7.4 16 .4zm0 28.7c-2.4 0-4.7-.6-6.8-1.8l-.5-.3-5 1.3 1.3-4.9-.3-.5c-1.1-2-1.7-4.3-1.7-6.5 0-7.3 6-13.3 13.3-13.3 7.3 0 13.3 6 13.3 13.3 0 7.3-6 13.3-13.3 13.3z"/>
            <path d="M24.1 19.8l-3.4-1c-.4-.1-.8 0-1 .3l-.7.8c-.2.2-.5.3-.8.2-1.6-.8-3-2-4.1-3.5-.2-.2-.2-.5 0-.7l.6-.6c.2-.2.3-.6.2-.9l-1-3.5c-.2-.6-.9-1-1.5-.8-2 .6-3.5 2.5-3.4 4.7 0 2.1 1.3 4.4 3.7 6.6 2.3 2.1 4.5 3.3 6.5 3.3 2.2.1 4.1-1.4 4.6-3.4.1-.5-.2-1.1-.7-1.3z"/>
        </svg>
        Hubungi via WhatsApp
    </a>

    <div class="mt-10">
        <h2 class="text-xl font-semibold text-primary mb-4">Lokasi Kantor Kelurahan</h2>
        <div class="rounded-lg overflow-hidden shadow mb-4">
            <iframe
                src="https://www.google.com/maps?q=3.301266572505445,117.62238285688925&z=17&output=embed"
                width="100%"
                height="300"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
        <a href="https://maps.app.goo.gl/UshwhYcoohJFGLW66" target="_blank" class="text-blue-600 underline text-sm">
            Lihat di Google Maps
        </a>
    </div>
</section>
@endsection
