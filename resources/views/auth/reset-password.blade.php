<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Kandang Harian</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f5f2e8] flex items-center justify-center px-5">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-sm border border-gray-200 p-8 md:p-10">

        <div class="flex justify-center mb-6">
            <div
                class="w-12 h-12 rounded-full bg-[#06452f] text-white flex items-center justify-center font-bold text-xl">
                K
            </div>
        </div>

        <div class="text-center mb-8">
            <h1 class="font-serif text-3xl font-bold text-[#06452f]">
                Reset Password
            </h1>

            <p class="text-sm text-gray-500 mt-3">
                Silakan buat password baru untuk akun Anda.
            </p>
        </div>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-4">
                <label class="block text-xs font-semibold text-stone-800 mb-2">
                    Alamat Email
                </label>

                <input type="email" name="email" value="{{ old('email', $email) }}" required readonly
                    class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm bg-gray-50 outline-none">

                @error('email')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-stone-800 mb-2">
                    Password Baru
                </label>

                <input type="password" name="password" placeholder="Minimal 8 karakter" required
                    class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none focus:border-[#06452f] focus:ring-1 focus:ring-[#06452f]">

                @error('password')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-stone-800 mb-2">
                    Konfirmasi Password
                </label>

                <input type="password" name="password_confirmation" placeholder="Ulangi password baru" required
                    class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none focus:border-[#06452f] focus:ring-1 focus:ring-[#06452f]">
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-[#176044] hover:bg-[#06452f] text-white py-3 text-sm font-medium transition">
                Simpan Password Baru
            </button>
        </form>

        <div class="mt-7 text-center text-sm">
            <a href="{{ route('login') }}" class="text-[#06452f] font-semibold hover:underline">
                Kembali ke Login
            </a>
        </div>

        <p class="text-center text-xs text-gray-400 mt-8">
            © {{ date('Y') }} Kandang Harian
        </p>

    </div>

</body>

</html>
