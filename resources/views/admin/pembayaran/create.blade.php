@extends('admin.layout')

@section('title', 'Tambah Pembayaran')

@section('content')
<h1 class="mt-4">Tambah Pembayaran SPP</h1>
<div class="card mb-4">
    <div class="card-header">Catat Pembayaran Santri</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.pembayaran.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tagihan Santri</label>
                <select name="tagihan_id" id="tagihan_id" class="form-select" required>
                    <option value="">- Pilih tagihan santri -</option>
                    @foreach ($tagihan as $item)
                        <option
                            value="{{ $item->id }}"
                            data-nominal="{{ $item->nominal }}"
                            @selected(old('tagihan_id') == $item->id)
                        >
                            {{ $item->santri->nis ?? '-' }} - {{ $item->santri->nama_santri ?? '-' }}
                            | {{ $item->bulan }}/{{ $item->tahun }}
                            | Rp {{ number_format($item->nominal, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pembayaran</label>
                    <input type="date" name="tanggal_pembayaran" value="{{ old('tanggal_pembayaran', date('Y-m-d')) }}" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah Dibayar</label>
                    <input type="number" name="jumlah_bayar" id="jumlah_bayar" value="{{ old('jumlah_bayar') }}" class="form-control" min="1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="metode_pembayaran" class="form-select" required>
                        <option value="tunai" @selected(old('metode_pembayaran') === 'tunai')>Tunai</option>
                        <option value="transfer" @selected(old('metode_pembayaran') === 'transfer')>Transfer</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="menunggu" @selected(old('status', 'diterima') === 'menunggu')>Menunggu</option>
                        <option value="diterima" @selected(old('status', 'diterima') === 'diterima')>Diterima</option>
                        <option value="ditolak" @selected(old('status') === 'ditolak')>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Nama/Path Bukti Pembayaran</label>
                    <input type="text" name="bukti_pembayaran" value="{{ old('bukti_pembayaran') }}" class="form-control" maxlength="255" placeholder="Contoh: bukti/transfer-santri-001.jpg">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3">{{ old('catatan') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
            <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<script>
    document.getElementById('tagihan_id').addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        if (selected.dataset.nominal) {
            document.getElementById('jumlah_bayar').value = selected.dataset.nominal;
        }
    });
</script>
@endsection
