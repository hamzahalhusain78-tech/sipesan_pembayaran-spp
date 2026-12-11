@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mt-4">
    <h1 class="mb-0">Dashboard</h1>
    <a href="{{ route('admin.pembayaran.create') }}" class="btn btn-primary">Tambah Pembayaran SPP</a>
</div>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Ringkasan</li>
</ol>
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">Santri Aktif: {{ $jumlahSantri }}</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{ route('admin.santri.index') }}">Lihat data</a>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">Wali Santri: {{ $jumlahWali }}</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-dark mb-4">
            <div class="card-body">Total Tagihan: {{ $jumlahTagihan }}</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">Pembayaran Menunggu: {{ $jumlahPembayaran }}</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{ route('admin.pembayaran.index', ['status' => 'menunggu']) }}">Verifikasi</a>
            </div>
        </div>
    </div>
</div>
<div class="card mb-4 border-warning">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Pembayaran Menunggu Verifikasi</strong>
        <a href="{{ route('admin.pembayaran.index', ['status' => 'menunggu']) }}" class="btn btn-sm btn-warning">
            Lihat Semua
        </a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Santri</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pembayaranMenunggu as $pembayaran)
                <tr>
                    <td>{{ $pembayaran->kode_pembayaran }}</td>
                    <td>{{ $pembayaran->tagihan->santri->nama_santri ?? '-' }}</td>
                    <td>{{ optional($pembayaran->tanggal_pembayaran)->format('d-m-Y') }}</td>
                    <td>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($pembayaran->metode_pembayaran) }}</td>
                    <td>
                        <form action="{{ route('admin.pembayaran.update', $pembayaran) }}" method="POST" class="d-flex gap-1">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="diterima">
                            <button type="submit" class="btn btn-sm btn-success">Terima</button>
                        </form>
                        <form action="{{ route('admin.pembayaran.update', $pembayaran) }}" method="POST" class="mt-1">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="ditolak">
                            <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada pembayaran yang menunggu verifikasi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">Tagihan Terbaru</div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead><tr><th>Santri</th><th>Periode</th><th>Nominal</th></tr></thead>
                    <tbody>
                    @forelse ($tagihanTerbaru as $tagihan)
                        <tr>
                            <td>{{ $tagihan->santri->nama_santri ?? '-' }}</td>
                            <td>{{ $tagihan->bulan }}/{{ $tagihan->tahun }}</td>
                            <td>Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Belum ada data tagihan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">Pembayaran Terbaru</div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead><tr><th>Kode</th><th>Santri</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($pembayaranTerbaru as $pembayaran)
                        <tr>
                            <td>{{ $pembayaran->kode_pembayaran }}</td>
                            <td>{{ $pembayaran->tagihan->santri->nama_santri ?? '-' }}</td>
                            <td><span class="badge text-bg-secondary">{{ $pembayaran->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Belum ada data pembayaran.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
