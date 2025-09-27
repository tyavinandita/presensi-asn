<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Absensi ASN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center" style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
    
    <div class="bg-[#2c3e50] p-8 rounded-xl shadow-lg w-full max-w-md text-center">
        <!-- Logo -->
        <img src="{{ asset('img/logos/jembrana.png') }}" alt="Logo" class="mx-auto mb-4 w-20">

        <!-- Title -->
        <h1 class="text-white text-2xl font-bold">ABSENSI ASN</h1>
        <p class="text-gray-300 mb-6">Sistem Informasi Kepegawaian</p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email"
                required autofocus autocomplete="username"
                class="w-full px-4 py-3 rounded-lg mb-3 border-0 focus:ring-2 focus:ring-blue-400">

            <x-input-error :messages="$errors->get('email')" class="mt-2" />

            <!-- Password -->
            <input type="password" name="password" placeholder="Password" required autocomplete="current-password"
                class="w-full px-4 py-3 rounded-lg mb-2 border-0 focus:ring-2 focus:ring-blue-400">

            <x-input-error :messages="$errors->get('password')" class="mt-2" />

            <!-- Forgot password -->
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="block text-right text-sm text-gray-300 mb-4 hover:text-white">
                    Lupa kata sandi?
                </a>
            @endif

            <!-- Button -->
            <button type="submit"
                class="w-full py-3 rounded-lg text-white font-bold bg-gradient-to-r from-blue-500 to-indigo-600 hover:opacity-90">
                LOGIN
            </button>
        </form>
    </div>

</body>
</html>
