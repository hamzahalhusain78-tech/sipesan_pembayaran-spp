@extends('admin.layout')

@section('title', 'Edit Santri')

@section('content')
<h1 class="mt-4">Edit Santri</h1>
<div class="card mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.santri.update', $santri) }}">
            @csrf @method('PUT')
            @include('admin.santri.form', ['item' => $santri])
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.santri.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
