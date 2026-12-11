<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Wali - SIPESAN</title>
    <script>
        (() => {
            document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('homeroom-theme') || 'light');
        })();
    </script>
    <link href="{{ asset('assestUser/css/vendor/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assestUser/css/style.css') }}" rel="stylesheet">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('dashboard') }}" aria-label="SIPESAN">
                <span class="brand-mark">
                    <svg viewBox="0 0 38 38" aria-hidden="true">
                        <rect class="bm-bg" width="38" height="38" rx="12"></rect>
                        <path class="bm-line" d="M11 12.5h16M11 19h16M11 25.5h10"></path>
                        <circle class="bm-sun" cx="29" cy="9" r="4"></circle>
                    </svg>
                </span>
                <span class="brand-name">SIPESAN</span>
            </a>
            <div class="topbar-actions">
                <button class="icon-btn" type="button" data-theme-toggle aria-label="Ganti tema">◐</button>
                <a class="icon-btn" href="{{ route('profile.edit') }}" aria-label="Profil" title="Profil">👤</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="icon-btn" aria-label="Logout" title="Keluar">⏻</button>
                </form>
            </div>
        </div>
    </header>

    <aside class="rail" aria-label="Navigasi utama">
        <nav class="rail-nav">
            <ul>
                <li>
                    <a class="rail-link active" href="{{ route('dashboard') }}">
                        <span class="rail-ic">⌂</span>
                        <span>Beranda</span>
                    </a>
                </li>
                <li>
                    <a class="rail-link" href="#santri">
                        <span class="rail-ic">♙</span>
                        <span>Santri</span>
                    </a>
                </li>
                <li>
                    <a class="rail-link" href="#tagihan">
                        <span class="rail-ic">Rp</span>
                        <span>Tagihan</span>
                    </a>
                </li>
                <li>
                    <a class="rail-link" href="#pembayaran">
                        <span class="rail-ic">✓</span>
                        <span>Pembayaran</span>
                        @if ($jumlahMenunggu > 0)
                            <span class="nav-badge">{{ $jumlahMenunggu }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a class="rail-link" href="{{ route('profile.edit') }}">
                        <span class="rail-ic">⚙</span>
                        <span>Profil</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <main class="app-main">
        <div class="page">
            @if (session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif

            <section class="page-head">
                <div>
                    <p class="eyebrow" data-greeting>Selamat datang</p>
                    <h1>{{ auth()->user()->name }}</h1>
                    <p class="page-sub">Ringkasan tagihan dan status pembayaran santri Anda.</p>
                </div>
                <div class="page-actions">
                    @if ($santri->isNotEmpty())
                        <a href="{{ route('user.pembayaran.create') }}" class="btn btn-primary rounded-pill px-3">Ajukan Pembayaran</a>
                    @endif
                </div>
            </section>

            @if ($santri->isEmpty())
                <section class="card-hr">
                    <div class="card-hr-head">
                        <div>
                            <h2>Data santri belum terhubung</h2>
                            <p class="card-hr-sub">Hubungi administrator agar akun Anda dikaitkan dengan data santri.</p>
                        </div>
                    </div>
                </section>
            @else
                <section id="santri" class="summary-row">
                    @foreach ($santri as $item)
                        <article class="card-hr">
                            <div class="card-hr-head">
                                <div>
                                    <h2>{{ $item->nama_santri }}</h2>
                                    <p class="card-hr-sub">NIS {{ $item->nis }} · Kelas {{ $item->kelas }}</p>
                                </div>
                                <span class="chip {{ $item->status === 'aktif' ? 'chip-success' : 'chip-soft' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </div>
                        </article>
                    @endforeach
                </section>
            @endif

            <section class="summary-row">
                <article class="stat-tile">
                    <span class="stat-label">Total Tagihan</span>
                    <strong class="stat-value">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong>
                </article>
                <article class="stat-tile">
                    <span class="stat-label">Sudah Dibayar</span>
                    <strong class="stat-value">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</strong>
                </article>
                <article class="stat-tile">
                    <span class="stat-label">Sisa Pembayaran</span>
                    <strong class="stat-value">Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}</strong>
                </article>
                <article class="stat-tile">
                    <span class="stat-label">Menunggu Verifikasi</span>
                    <strong class="stat-value">{{ $jumlahMenunggu }}</strong>
                </article>
            </section>

            <section id="tagihan" class="card-hr mt-4">
                <div class="card-hr-head">
                    <div>
                        <h2>Tagihan SPP</h2>
                        <p class="card-hr-sub">Daftar tagihan santri Anda</p>
                    </div>
                    @if ($santri->isNotEmpty())
                        <a class="card-hr-link" href="{{ route('user.pembayaran.create') }}">Bayar <span>→</span></a>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Santri</th><th>Periode</th><th>Nominal</th><th>Jatuh Tempo</th></tr></thead>
                        <tbody>
                        @forelse ($tagihan as $item)
                            <tr>
                                <td>{{ $item->santri->nama_santri ?? '-' }}</td>
                                <td>{{ $item->bulan }}/{{ $item->tahun }}</td>
                                <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                <td>{{ optional($item->tanggal_jatuh_tempo)->format('d-m-Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4">Belum ada tagihan.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="pembayaran" class="card-hr mt-4">
                <div class="card-hr-head">
                    <div>
                        <h2>Riwayat Pembayaran</h2>
                        <p class="card-hr-sub">Status pembayaran terakhir</p>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Kode</th><th>Tanggal</th><th>Jumlah</th><th>Metode</th><th>Status</th></tr></thead>
                        <tbody>
                        @forelse ($pembayaran as $item)
                            <tr>
                                <td>{{ $item->kode_pembayaran }}</td>
                                <td>{{ optional($item->tanggal_pembayaran)->format('d-m-Y') }}</td>
                                <td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                                <td>{{ ucfirst($item->metode_pembayaran) }}</td>
                                <td>
                                    <span class="chip {{ $item->status === 'diterima' ? 'chip-success' : ($item->status === 'ditolak' ? 'chip-danger' : 'chip-warning') }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4">Belum ada riwayat pembayaran.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <nav class="tabbar" aria-label="Navigasi mobile">
        <ul>
            <li><a class="tab-link active" href="{{ route('dashboard') }}"><span class="tab-ic">⌂</span><span>Beranda</span></a></li>
            <li><a class="tab-link" href="#santri"><span class="tab-ic">♙</span><span>Santri</span></a></li>
            <li><a class="tab-link" href="#tagihan"><span class="tab-ic">Rp</span><span>Tagihan</span></a></li>
            <li><a class="tab-link" href="#pembayaran"><span class="tab-ic">✓</span><span>Bayar</span></a></li>
            <li><a class="tab-link" href="{{ route('profile.edit') }}"><span class="tab-ic">⚙</span><span>Profil</span></a></li>
        </ul>
    </nav>

    <script src="{{ asset('assestUser/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assestUser/js/main.js') }}"></script>
</body>
</html>
