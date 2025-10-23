@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Prodi</h3>
    <a href="{{ route('prodis.create') }}" class="btn btn-primary">+ Tambah</a>
</div>

@if($prodis->isEmpty())
    <div class="alert alert-info">Belum ada data prodi.</div>
@else
<table class="table table-bordered table-hover bg-white">
    <thead class="table-primary">
        <tr>
            <th style="width:60px">No</th>
            <th>Nama Prodi</th>
            <th style="width:220px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($prodis as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->nama_prodi }}</td>
            <td>
                <a href="{{ route('prodis.show', $p->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('prodis.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('prodis.destroy', $p->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus prodi ini?')">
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
