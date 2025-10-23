@extends('layouts.app')

@section('content')
<h3 class="mb-3">Ubah Prodi</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('prodis.update', $prodi->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Prodi</label>
                <input type="text" name="nama_prodi" value="{{ old('nama_prodi', $prodi->nama_prodi) }}" class="form-control">
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('prodis.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
