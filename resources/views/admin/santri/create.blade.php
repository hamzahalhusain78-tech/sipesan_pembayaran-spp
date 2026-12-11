@extends('admin.layout')

@section('title', 'Tambah Santri')

@section('content')
<h1 class="mt-4">Tambah Santri</h1>
<div class="card mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.santri.store') }}">
            @csrf
            @include('admin.santri.form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.santri.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
