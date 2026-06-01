<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - Invora</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center font-sans py-8">

    <div class="bg-white shadow-2xl rounded-xl p-8 md:p-10 w-full max-w-sm border border-gray-200">

        <h1 class="text-3xl font-extrabold text-gray-800 text-center mb-2">Buat Akun</h1>
        <p class="text-center text-gray-500 mb-7 text-sm">Daftar untuk mulai berbelanja di Toko Karomah</p>

        {{-- Error validasi --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-2 rounded-lg mb-5 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" x-data="{ show: false, showConfirm: false }" class="space-y-4">
            @csrf

            {{-- Nama Lengkap --}}
            <div>
                <label for="name" class="block mb-1.5 text-sm font-medium text-gray-700">
                    Nama Lengkap
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full px-4 py-2 rounded-lg border
                              @error('name') border-red-500 @else border-gray-300 @enderror
                              bg-white text-gray-800 placeholder-gray-400
                              focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                              outline-none transition-all duration-200"
                    placeholder="Nama lengkap kamu">
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Username --}}
            <div>
                <label for="username" class="block mb-1.5 text-sm font-medium text-gray-700">
                    Username
                </label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required
                    class="w-full px-4 py-2 rounded-lg border
                              @error('username') border-red-500 @else border-gray-300 @enderror
                              bg-white text-gray-800 placeholder-gray-400
                              focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                              outline-none transition-all duration-200"
                    placeholder="username_kamu">
                @error('username')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block mb-1.5 text-sm font-medium text-gray-700">
                    Email
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2 rounded-lg border
                              @error('email') border-red-500 @else border-gray-300 @enderror
                              bg-white text-gray-800 placeholder-gray-400
                              focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                              outline-none transition-all duration-200"
                    placeholder="email@contoh.com">
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block mb-1.5 text-sm font-medium text-gray-700">
                    Password
                </label>
                <div class="relative">
                    <input :type="show ? 'text' : 'password'" id="password" name="password" required
                        class="w-full px-4 py-2 rounded-lg border
                                  @error('password') border-red-500 @else border-gray-300 @enderror
                                  bg-white text-gray-800 placeholder-gray-400
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                  outline-none transition-all duration-200 pr-10"
                        placeholder="Minimal 8 karakter">
                    <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-3 flex items-center
                                   text-gray-400 hover:text-gray-600 focus:outline-none">
                        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943
                                     9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7
                                     a9.964 9.964 0 012.042-3.362M9.88 9.88A3 3 0 0112 9c.512 0
                                     1.005.128 1.437.354M15 12a3 3 0 01-3 3m0 0a3 3 0 01-3-3m6
                                     0a3 3 0 00-3-3m9.193 9.193L4.807 4.807" />
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label for="password_confirmation" class="block mb-1.5 text-sm font-medium text-gray-700">
                    Konfirmasi Password
                </label>
                <div class="relative">
                    <input :type="showConfirm ? 'text' : 'password'" id="password_confirmation"
                        name="password_confirmation" required
                        class="w-full px-4 py-2 rounded-lg border border-gray-300
                                  bg-white text-gray-800 placeholder-gray-400
                                  focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                  outline-none transition-all duration-200 pr-10"
                        placeholder="Ulangi password">
                    <button type="button" @click="showConfirm = !showConfirm"
                        class="absolute inset-y-0 right-3 flex items-center
                                   text-gray-400 hover:text-gray-600 focus:outline-none">
                        <svg x-show="!showConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943
                                     9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7
                                     a9.964 9.964 0 012.042-3.362M9.88 9.88A3 3 0 0112 9c.512 0
                                     1.005.128 1.437.354M15 12a3 3 0 01-3 3m0 0a3 3 0 01-3-3m6
                                     0a3 3 0 00-3-3m9.193 9.193L4.807 4.807" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Tombol Daftar --}}
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold
                           py-2.5 rounded-lg shadow-md hover:shadow-lg
                           focus:ring-4 focus:ring-blue-200 transition-all duration-300 mt-2">
                Buat Akun
            </button>

            {{-- Link ke Login --}}
            <p class="text-center text-sm text-gray-500 mt-2">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">
                    Masuk di sini
                </a>
            </p>

        </form>
    </div>

</body>

</html>
