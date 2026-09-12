<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar — E-Agenda Hakim PA Cirebon</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gradient-to-br from-blue-50 via-white to-blue-50 font-sans antialiased">
    <div class="flex min-h-full">
        <div class="hidden lg:flex lg:w-1/2 xl:w-3/5 flex-col justify-center bg-blue-600 p-12 relative overflow-hidden">
            <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-blue-500 opacity-50"></div>
            <div class="absolute -bottom-32 -left-32 h-[30rem] w-[30rem] rounded-full bg-blue-700 opacity-40"></div>
            <div class="relative">
                <p class="text-xl font-bold text-white">E-Agenda Hakim</p>
                <p class="mt-2 text-sm text-blue-200">PA Kabupaten Cirebon</p>
                <h1 class="mt-16 text-4xl xl:text-5xl font-bold text-white leading-tight">Buat akun untuk<br><span class="text-blue-200">mengakses sistem.</span></h1>
                <p class="mt-6 max-w-md text-lg leading-relaxed text-blue-100">Buat akun untuk mengajukan akses ke sistem E-Agenda Hakim.</p>
            </div>
        </div>

        <div class="flex flex-1 flex-col justify-center px-6 py-12 lg:px-12 xl:px-20">
            <div class="mx-auto w-full max-w-sm lg:max-w-md">
                <div class="mb-10 lg:hidden">
                    <p class="text-lg font-bold text-gray-900">E-Agenda Hakim</p>
                    <p class="text-xs text-gray-500">PA Kabupaten Cirebon</p>
                </div>

                <h2 class="text-3xl font-bold tracking-tight text-gray-900">Buat Akun</h2>
                <p class="mt-2 text-sm text-gray-500">Lengkapi data berikut untuk mendaftar.</p>

                @if ($errors->any())
                    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4">
                        @foreach ($errors->all() as $error)
                            <p class="text-sm text-red-700">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Alamat Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password" class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Daftar</button>
                </form>

                <p class="mt-8 text-center text-sm text-gray-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Login</a></p>
            </div>
        </div>
    </div>
</body>
</html>
