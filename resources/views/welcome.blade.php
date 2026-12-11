<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPESAN - Sistem Pembayaran SPP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-700">SIPESAN</a>
            <div>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white">Dashboard Admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white">Dashboard</a>
                    @endif
                @else
                    <div class="flex items-center gap-3">
                        <a href="{{ route('register') }}" class="font-semibold text-indigo-700">Daftar</a>
                        <a href="{{ route('login') }}" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white">Masuk</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        <section class="mx-auto grid max-w-6xl gap-10 px-6 py-16 md:grid-cols-2 md:items-center">
            <div>
                <span class="rounded-full bg-indigo-100 px-3 py-1 text-sm font-semibold text-indigo-700">Sistem Pembayaran SPP</span>
                <h1 class="mt-5 text-4xl font-bold leading-tight text-slate-900 md:text-5xl">
                    Kelola pembayaran santri dengan mudah
                </h1>
                <p class="mt-5 text-lg leading-8 text-slate-600">
                    Pantau tagihan, pembayaran, dan status verifikasi SPP dalam satu dashboard SIPESAN.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white">Buka Dashboard Admin</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white">Buka Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white">Masuk Akun</a>
                        <a href="{{ route('register') }}" class="rounded-lg border border-indigo-600 px-5 py-3 font-semibold text-indigo-700">Buat Akun Baru</a>
                    @endauth
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Ringkasan SIPESAN</p>
                        <h2 class="mt-1 text-2xl font-bold text-slate-900">Pembayaran SPP</h2>
                    </div>
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-700">Aktif</span>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-xl bg-indigo-50 p-4">
                        <p class="text-sm text-indigo-700">Tagihan</p>
                        <p class="mt-2 text-2xl font-bold text-indigo-900">Terorganisir</p>
                    </div>
                    <div class="rounded-xl bg-amber-50 p-4">
                        <p class="text-sm text-amber-700">Verifikasi</p>
                        <p class="mt-2 text-2xl font-bold text-amber-900">Terpantau</p>
                    </div>
                    <div class="rounded-xl bg-emerald-50 p-4">
                        <p class="text-sm text-emerald-700">Pembayaran</p>
                        <p class="mt-2 text-2xl font-bold text-emerald-900">Terdata</p>
                    </div>
                    <div class="rounded-xl bg-sky-50 p-4">
                        <p class="text-sm text-sky-700">Santri</p>
                        <p class="mt-2 text-2xl font-bold text-sky-900">Terdaftar</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
