<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Custom Config Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f172a', // biru tua modern
                        secondary: '#fef9c3', // kuning pucat
                        softBlue: '#e0f2fe',  // biru muda kalem
                        softGray: '#f8fafc',  // abu terang
                        textDark: '#1e293b', // abu gelap
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans bg-softGray text-textDark">
    <div class="min-h-screen flex flex-col">
        @include('layouts.navigation')

        <!-- Optional Page Header -->
        @hasSection('header')
        <header class="bg-white shadow">
            <div class="w-full max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                @yield('header')
            </div>
        </header>
        @endif

        <!-- Main Content -->
        <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @yield('content')
        </main>

        {{-- Tambahkan footer di sini --}}
        @include('layouts.footer')
    </div>
</body>
</html>
