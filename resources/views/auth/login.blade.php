    <!-- resources/views/auth/login.blade.php -->
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Login - Kelurahan Kampung Empat</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 flex items-center justify-center min-h-screen px-4">
        <div class="w-full max-w-md bg-white p-8 rounded shadow">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">login</h1>
            </div>

            @if (session('status'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 text-red-600 px-4 py-2 rounded mb-4 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="w-full border border-gray-300 rounded px-3 py-2">
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full border border-gray-300 rounded px-3 py-2">
                </div>

                <div class="flex justify-between items-center mb-6">
                    <label class="inline-flex items-center text-sm">
                        <input type="checkbox" name="remember"
                            class="rounded border-gray-300 text-blue-600">
                        <span class="ml-2 text-gray-600">Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-sm text-blue-600 hover:underline" href="{{ route('password.request') }}">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="w-full bg-blue-700 text-white py-2 rounded hover:bg-blue-800">
                    Login
                </button>
            </form>

       

            <div class="mt-4 text-center">
                <a href="{{ url('/') }}" class="text-sm text-red-600 hover:underline">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </body>
    </html>
