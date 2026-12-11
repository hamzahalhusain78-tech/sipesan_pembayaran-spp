@extends('admin.layout')

@section('title', 'Tagihan SPP')

@section('content')
<div class="d-flex justify-content-between align-items-center mt-4 mb-3">
    <h1 class="mb-0">Tagihan SPP</h1>
    <a href="{{ route('admin.tagihan.create') }}" class="btn btn-primary">Tambah Tagihan</a>
</div>
<div class="card mb-4">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead><tr><th>Santri</th><th>Periode</th><th>Nominal</th><th>Jatuh Tempo</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($tagihan as $item)
                <tr>
                    <td>{{ $item->santri->nama_santri ?? '-' }}</td>
                    <td>{{ $item->bulan }}/{{ $item->tahun }}</td>
                    <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                    <td>{{ optional($item->tanggal_jatuh_tempo)->format('d-m-Y') }}</td>
                    <td>
                        <form action="{{ route('admin.tagihan.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus tagihan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Belum ada data tagihan.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $tagihan->links() }}
    </div>
</div>
@endsection
