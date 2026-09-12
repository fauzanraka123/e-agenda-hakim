<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna — E-Agenda Hakim</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-900">
    <main class="mx-auto flex min-h-screen max-w-3xl items-center justify-center px-6 py-12">
        <section class="w-full rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-gray-100">
            <h1 class="text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}</h1>
            <p class="mt-2 text-gray-500">Akun pengguna Anda berhasil masuk ke sistem E-Agenda Hakim.</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button type="submit" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">Keluar</button>
            </form>
        </section>
    </main>
</body>
</html>
