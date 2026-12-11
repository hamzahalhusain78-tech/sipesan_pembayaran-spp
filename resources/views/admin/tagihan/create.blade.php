@extends('admin.layout')

@section('title', 'Tambah Tagihan')

@section('content')
<h1 class="mt-4">Tambah Tagihan SPP</h1>
<div class="card mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.tagihan.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Santri</label>
                <select name="santri_id" class="form-select" required>
                    <option value="">- Pilih santri -</option>
                    @foreach ($santri as $item)
                        <option value="{{ $item->id }}" @selected(old('santri_id') == $item->id)>
                            {{ $item->nis }} - {{ $item->nama_santri }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select" required>
                        @for ($bulan = 1; $bulan <= 12; $bulan++)
                            <option value="{{ $bulan }}" @selected((int) old('bulan', date('n')) === $bulan)>
                                {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="tahun" value="{{ old('tahun', date('Y')) }}" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Nominal</label>
                    <input type="number" name="nominal" value="{{ old('nominal') }}" class="form-control" min="0" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Jatuh Tempo</label>
                <input type="date" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.tagihan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
