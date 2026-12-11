@php($item = $item ?? null)
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">NIS</label>
        <input type="text" name="nis" value="{{ old('nis', $item->nis ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Santri</label>
        <input type="text" name="nama_santri" value="{{ old('nama_santri', $item->nama_santri ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select" required>
            <option value="L" @selected(old('jenis_kelamin', $item->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $item->jenis_kelamin ?? '') === 'P')>Perempuan</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Kelas</label>
        <input type="text" name="kelas" value="{{ old('kelas', $item->kelas ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            <option value="aktif" @selected(old('status', $item->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $item->status ?? '') === 'nonaktif')>Nonaktif</option>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $item->tempat_lahir ?? '') }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($item?->tanggal_lahir)->format('Y-m-d')) }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Orang Tua</label>
        <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua', $item->nama_orang_tua ?? '') }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">No. Telepon</label>
        <input type="text" name="no_telepon" value="{{ old('no_telepon', $item->no_telepon ?? '') }}" class="form-control">
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Wali Santri</label>
        <select name="user_id" class="form-select">
            <option value="">- Tidak dipilih -</option>
            @foreach ($wali as $user)
                <option value="{{ $user->id }}" @selected(old('user_id', $item->user_id ?? '') == $user->id)>
                    {{ $user->name }} ({{ $user->email }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $item->alamat ?? '') }}</textarea>
    </div>
</div>
