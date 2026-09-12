<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — E-Agenda Hakim PA Cirebon</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gradient-to-br from-blue-50 via-white to-blue-50 font-sans antialiased">

    <div class="flex min-h-full">

        {{-- Left Panel (Branding) --}}
        <div class="hidden lg:flex lg:w-1/2 xl:w-3/5 flex-col justify-between bg-blue-600 p-12 relative overflow-hidden">

            {{-- Background decoration --}}
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-blue-500 opacity-50"></div>
                <div class="absolute -bottom-32 -left-32 h-[30rem] w-[30rem] rounded-full bg-blue-700 opacity-40"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-[40rem] w-[40rem] rounded-full bg-blue-500 opacity-10"></div>
            </div>

            <div class="relative">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-white">E-Agenda Hakim</p>
                        <p class="text-sm text-blue-200">PA Kabupaten Cirebon</p>
                    </div>
                </div>
            </div>

            <div class="relative">
                <h1 class="text-4xl xl:text-5xl font-bold text-white leading-tight">
                    Sistem Penjadwalan<br>
                    <span class="text-blue-200">Sidang Berbasis</span><br>
                    Prioritas
                </h1>
                <p class="mt-6 text-lg text-blue-100 leading-relaxed max-w-md">
                    Sistem pendukung keputusan menggunakan metode
                    <span class="font-semibold text-white">Forward Chaining</span> dan
                    <span class="font-semibold text-white">SAW</span> untuk menentukan
                    urgensi dan prioritas perkara secara otomatis.
                </p>
            </div>

            <div class="relative">
                <div class="flex items-center gap-8">
                    <div class="text-center">
                        <p class="text-3xl font-bold text-white">FC</p>
                        <p class="text-sm text-blue-200 mt-1">Forward<br>Chaining</p>
                    </div>
                    <div class="h-12 w-px bg-blue-400"></div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-white">SAW</p>
                        <p class="text-sm text-blue-200 mt-1">Simple Additive<br>Weighting</p>
                    </div>
                    <div class="h-12 w-px bg-blue-400"></div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-white">SPK</p>
                        <p class="text-sm text-blue-200 mt-1">Sistem Pendukung<br>Keputusan</p>
                    </div>
                </div>
                <p class="mt-8 text-sm text-blue-300">
                    Pengadilan Agama Kabupaten Cirebon &bull; Mahkamah Agung RI
                </p>
            </div>
        </div>

        {{-- Right Panel (Form) --}}
        <div class="flex flex-1 flex-col justify-center px-6 py-12 lg:px-12 xl:px-20">
            <div class="mx-auto w-full max-w-sm lg:max-w-md">

                {{-- Mobile Logo --}}
                <div class="mb-10 flex items-center gap-3 lg:hidden">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-lg font-bold text-gray-900">E-Agenda Hakim</p>
                        <p class="text-xs text-gray-500">PA Kabupaten Cirebon</p>
                    </div>
                </div>

                <div>
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900">Selamat Datang</h2>
                    <p class="mt-2 text-sm text-gray-500">Masuk ke sistem E-Agenda Hakim untuk melanjutkan.</p>
                </div>

                <div class="mt-10">

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                            <div class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-red-500 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    @foreach ($errors->all() as $error)
                                        <p class="text-sm text-red-700">{{ $error }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Alamat Email
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="nama@pengadilan.go.id"
                                class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition
                                       focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20
                                       @error('email') border-red-300 focus:border-red-500 focus:ring-red-500/20 @enderror"
                            >
                        </div>

                        {{-- Password --}}
                        <div x-data="{ showPassword: false }">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Password
                            </label>
                            <div class="relative">
                                <input
                                    :type="showPassword ? 'text' : 'password'"
                                    id="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
                                    class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-3 pr-11 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition
                                           focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20
                                           @error('password') border-red-300 focus:border-red-500 focus:ring-red-500/20 @enderror"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-1 text-gray-400 hover:text-gray-600 transition"
                                    tabindex="-1"
                                >
                                    <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Remember Me --}}
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                >
                                <span class="text-sm text-gray-600">Ingat saya</span>
                            </label>
                        </div>

                        {{-- Submit --}}
                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition
                                   hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                                   active:scale-[0.98]"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            Masuk ke Sistem
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-gray-500">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Daftar</a>
                    </p>

                    {{-- Demo Credentials --}}
                    @if (app()->environment('local'))
                        <div class="mt-8 rounded-xl border border-blue-100 bg-blue-50 p-4">
                            <p class="text-xs font-semibold text-blue-700 mb-2">Akun Demo (Development)</p>
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-blue-600">Admin/Panitera:</span>
                                    <span class="text-xs font-mono text-blue-800">admin@eagenda.test / password</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-blue-600">Hakim:</span>
                                    <span class="text-xs font-mono text-blue-800">hakim1@eagenda.test / password</span>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

                <p class="mt-10 text-center text-xs text-gray-400">
                    &copy; {{ date('Y') }} Pengadilan Agama Kabupaten Cirebon &mdash; Mahkamah Agung RI
                </p>
            </div>
        </div>
    </div>

</body>
</html>
