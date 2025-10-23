@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Mahasiswa</h3>
    <a href="{{ route('mahasiswas.create') }}" class="btn btn-primary">+ Tambah</a>
</div>

@if($mahasiswas->isEmpty())
    <div class="alert alert-info">Belum ada data mahasiswa. Tambahkan sekarang.</div>
@else
<table class="table table-bordered table-hover bg-white">
    <thead class="table-primary">
        <tr>
            <th style="width:60px">No</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Prodi</th>
            <th>Email</th>
            <th style="width:220px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($mahasiswas as $mhs)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $mhs->nama }}</td>
            <td>{{ $mhs->npm }}</td>
            <td>{{ $mhs->prodi?->nama_prodi ?? '-' }}</td>
            <td>{{ $mhs->email }}</td>
            <td>
                <a href="{{ route('mahasiswas.show', $mhs->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('mahasiswas.edit', $mhs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('mahasiswas.destroy', $mhs->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
@endsection
