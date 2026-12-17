<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | Kandang Harian</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f5f2e8] flex items-center justify-center px-5">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-sm border border-gray-200 p-8 md:p-10">

        {{-- Logo --}}
        <div class="flex justify-center mb-6">
            <div
                class="w-12 h-12 rounded-full bg-[#06452f] text-white flex items-center justify-center font-bold text-xl">
                K
            </div>
        </div>

        {{-- Heading --}}
        <div class="text-center mb-8">
            <h1 class="font-serif text-3xl font-bold text-[#06452f]">
                Lupa Password?
            </h1>

            <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                Jangan khawatir! Masukkan alamat email
                yang terdaftar untuk menerima tautan
                reset password.
            </p>
        </div>

        {{-- Success Message --}}
        @if (session('status'))
            <div class="mb-5 p-3 rounded-lg bg-green-50 text-green-700 text-sm">
                {{ session('status') }}
            </div>
        @endif

        {{-- Form --}}
        <form action="{{ route('forgot.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="email" class="block text-xs font-semibold text-stone-800 mb-2">
                    Alamat Email
                </label>

                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    placeholder="contoh@email.com" required autofocus
                    class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none transition focus:border-[#06452f] focus:ring-1 focus:ring-[#06452f]">

                @error('email')
                    <p class="mt-2 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-[#176044] hover:bg-[#06452f] text-white py-3 text-sm font-medium transition">
                Kirim Tautan Reset Password
            </button>
        </form>

        {{-- Back to Login --}}
        <div class="mt-7 text-center text-sm text-gray-500">
            Ingat password Anda?

            <a href="{{ route('login') }}" class="text-[#06452f] font-semibold hover:underline">
                Kembali ke Login
            </a>
        </div>

        {{-- Footer --}}
        <p class="text-center text-xs text-gray-400 mt-8">
            © {{ date('Y') }} Kandang Harian
        </p>

    </div>

</body>

</html>
