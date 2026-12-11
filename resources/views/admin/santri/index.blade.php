@extends('admin.layout')

@section('title', 'Data Santri')

@section('content')
<div class="d-flex justify-content-between align-items-center mt-4 mb-3">
    <h1 class="mb-0">Data Santri</h1>
    <a href="{{ route('admin.santri.create') }}" class="btn btn-primary">Tambah Santri</a>
</div>
<div class="card mb-4">
    <div class="card-header">Daftar Santri</div>
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari NIS atau nama santri">
                <button class="btn btn-outline-secondary" type="submit">Cari</button>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead><tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>Wali</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($santri as $item)
                    <tr>
                        <td>{{ $item->nis }}</td>
                        <td>{{ $item->nama_santri }}</td>
                        <td>{{ $item->kelas }}</td>
                        <td>{{ $item->wali->name ?? '-' }}</td>
                        <td><span class="badge {{ $item->status === 'aktif' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $item->status }}</span></td>
                        <td>
                            <a href="{{ route('admin.santri.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.santri.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data santri ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Belum ada data santri.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $santri->links() }}
    </div>
</div>
@endsection
