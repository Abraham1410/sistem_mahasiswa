@extends('layouts.app')

@section('content')
<h3 class="mb-3">Detail Prodi</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <p class="mb-2"><strong>Nama Prodi:</strong> {{ $prodi->nama_prodi }}</p>
        <a href="{{ route('prodis.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
