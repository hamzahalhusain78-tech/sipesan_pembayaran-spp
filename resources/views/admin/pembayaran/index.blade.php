@extends('admin.layout')

@section('title', 'Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mt-4 mb-3">
    <h1 class="mb-0">Pembayaran</h1>
    <a href="{{ route('admin.pembayaran.create') }}" class="btn btn-primary">Tambah Pembayaran</a>
</div>
<div class="row mb-3">
    @foreach ([
        'semua' => ['Semua', 'primary'],
        'menunggu' => ['Menunggu', 'warning'],
        'diterima' => ['Diterima', 'success'],
        'ditolak' => ['Ditolak', 'danger'],
    ] as $key => $item)
        <div class="col-xl-3 col-md-6">
            <a href="{{ $key === 'semua' ? route('admin.pembayaran.index') : route('admin.pembayaran.index', ['status' => $key]) }}" class="text-decoration-none">
                <div class="card border-{{ $item[1] }} mb-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span>{{ $item[0] }}</span>
                        <strong class="fs-4">{{ $jumlahStatus[$key] }}</strong>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>
<div class="card mb-4">
    <div class="card-header">
        <form method="GET" class="d-flex gap-2">
            <select name="status" class="form-select" style="max-width: 220px">
                <option value="">Semua Status</option>
                @foreach (['menunggu', 'diterima', 'ditolak'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary" type="submit">Filter</button>
        </form>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead><tr><th>Kode</th><th>Santri</th><th>Periode</th><th>Tanggal</th><th>Jumlah</th><th>Metode</th><th>Bukti/Catatan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($pembayaran as $item)
                <tr>
                    <td>{{ $item->kode_pembayaran }}</td>
                    <td>{{ $item->tagihan->santri->nama_santri ?? '-' }}</td>
                    <td>{{ $item->tagihan->bulan ?? '-' }}/{{ $item->tagihan->tahun ?? '-' }}</td>
                    <td>{{ optional($item->tanggal_pembayaran)->format('d-m-Y') }}</td>
                    <td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($item->metode_pembayaran) }}</td>
                    <td>
                        @if ($item->bukti_pembayaran)
                            <div><strong>Bukti:</strong> {{ $item->bukti_pembayaran }}</div>
                        @endif
                        @if ($item->catatan)
                            <div><strong>Catatan:</strong> {{ $item->catatan }}</div>
                        @endif
                        @if (! $item->bukti_pembayaran && ! $item->catatan)
                            -
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $item->status === 'diterima' ? 'text-bg-success' : ($item->status === 'ditolak' ? 'text-bg-danger' : 'text-bg-warning') }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('admin.pembayaran.update', $item) }}" method="POST" class="d-flex gap-1 mb-1">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select form-select-sm">
                                <option value="menunggu" @selected($item->status === 'menunggu')>Menunggu</option>
                                <option value="diterima" @selected($item->status === 'diterima')>Diterima</option>
                                <option value="ditolak" @selected($item->status === 'ditolak')>Ditolak</option>
                            </select>
                            <input type="text" name="catatan" value="{{ $item->catatan }}" class="form-control form-control-sm" placeholder="Catatan">
                            <button class="btn btn-sm btn-primary" type="submit">Simpan</button>
                        </form>
                        <form action="{{ route('admin.pembayaran.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data pembayaran ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center">Belum ada data pembayaran.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $pembayaran->links() }}
    </div>
</div>
@endsection
