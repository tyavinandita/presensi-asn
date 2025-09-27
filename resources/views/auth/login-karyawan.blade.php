<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Absensi ASN Login</title>

    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('img/apple-icon.png') }}" />
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Animasi gradasi berjalan */
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        body {
            background: linear-gradient(-45deg, #1e3a8a, #1e40af, #065f46, #047857);
            background-size: 400% 400%;
            animation: gradient 12s ease infinite;
        }
    </style>
</head>
<body class="m-0 antialiased font-sans">

    <main class="flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-md text-center">
            
            <!-- Logo -->
            <div class="mb-4">
                <img src="{{ asset('img/logos/jembrana.png') }}" alt="Logo" class="mx-auto w-20 h-20">
            </div>

            <!-- Judul -->
            <h1 class="text-2xl font-extrabold text-gray-800">ABSENSI ASN</h1>
            <p class="text-sm text-gray-500 mb-6">Sistem Informasi Kepegawaian</p>

            <!-- Form Login -->
            <form action="{{ route('login.auth') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <input type="text" name="nik" placeholder="Masukkan NIP/PIN" 
                        class="w-full rounded-lg border border-gray-300 p-3 text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                </div>
                <div>
                    <input type="password" name="password" placeholder="Kata Sandi"
                        class="w-full rounded-lg border border-gray-300 p-3 text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <label class="flex items-center space-x-2 text-gray-600">
                        <input type="checkbox" name="remember" class="rounded border-gray-300">
                        <span>Ingat saya</span>
                    </label>
                    <a href="#" class="text-blue-600 hover:underline">Lupa kata sandi?</a>
                </div>

                <button type="submit" 
                    class="w-full bg-gradient-to-r from-blue-500 to-indigo-500 text-white font-bold py-3 rounded-lg shadow-md hover:opacity-90 transition">
                    LOGIN
                </button>
            </form>

            <!-- Footer -->
            <p class="mt-6 text-xs text-gray-400">Made with ❤️ by Diskominfo Jembrana</p>
        </div>
    </main>

</body>
</html>
