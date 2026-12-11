<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajukan Pembayaran - SIPESAN</title>
    <link href="{{ asset('assestUser/css/vendor/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assestUser/css/style.css') }}" rel="stylesheet">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark"></span><span class="brand-name">SIPESAN</span></a>
            <div class="topbar-actions">
                <a class="icon-btn" href="{{ route('dashboard') }}" title="Kembali">←</a>
            </div>
        </div>
    </header>
    <main class="app-main">
        <div class="page" style="max-width: 780px">
            <section class="page-head">
                <div>
                    <p class="eyebrow">Pembayaran SPP</p>
                    <h1>Ajukan Pembayaran</h1>
                    <p class="page-sub">Lengkapi data dan unggah bukti pembayaran untuk diverifikasi admin.</p>
                </div>
            </section>
            <section class="card-hr">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('user.pembayaran.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Tagihan</label>
                        <select name="tagihan_id" id="tagihan_id" class="form-select" required>
                            <option value="">- Pilih tagihan -</option>
                            @foreach ($tagihan as $item)
                                <option value="{{ $item->id }}" data-nominal="{{ $item->nominal }}" @selected(old('tagihan_id') == $item->id)>
                                    {{ $item->santri->nama_santri }} · {{ $item->bulan }}/{{ $item->tahun }} · Rp {{ number_format($item->nominal, 0, ',', '.') }}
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
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select" required>
                                <option value="tunai" @selected(old('metode_pembayaran') === 'tunai')>Tunai</option>
                                <option value="transfer" @selected(old('metode_pembayaran') === 'transfer')>Transfer</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bukti Pembayaran</label>
                            <input type="file" name="bukti_pembayaran" class="form-control" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3">{{ old('catatan') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Kirim Pembayaran</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                </form>
            </section>
        </div>
    </main>
    <script>
        document.getElementById('tagihan_id').addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            document.getElementById('jumlah_bayar').value = selected.dataset.nominal || '';
        });
    </script>
    <script src="{{ asset('assestUser/js/vendor/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
