@extends('layouts.app')

@section('content')
<h3 class="mb-3">Detail Mahasiswa</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $mahasiswa->nama }}</dd>

            <dt class="col-sm-3">NPM</dt>
            <dd class="col-sm-9">{{ $mahasiswa->npm }}</dd>

            <dt class="col-sm-3">Prodi</dt>
            <dd class="col-sm-9">{{ $mahasiswa->prodi?->nama_prodi ?? '-' }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $mahasiswa->email }}</dd>

            <dt class="col-sm-3">Alamat</dt>
            <dd class="col-sm-9">{{ $mahasiswa->alamat }}</dd>
        </dl>
        <div class="mt-3 d-flex gap-2">
            <a href="{{ route('mahasiswas.edit', $mahasiswa->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('mahasiswas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
