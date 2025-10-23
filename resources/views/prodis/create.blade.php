@extends('layouts.app')

@section('content')
<h3 class="mb-3">Tambah Prodi</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('prodis.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Prodi</label>
                <input type="text" name="nama_prodi" value="{{ old('nama_prodi') }}" class="form-control">
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('prodis.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
