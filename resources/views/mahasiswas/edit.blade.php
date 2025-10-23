@extends('layouts.app')

@section('content')
<h3 class="mb-3">Ubah Mahasiswa</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('mahasiswas.update', $mahasiswa->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">NPM</label>
                    <input type="text" name="npm" value="{{ old('npm', $mahasiswa->npm) }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Prodi</label>
                    <select name="prodi_id" class="form-select">
                        @foreach($prodis as $p)
                            <option value="{{ $p->id }}" {{ (old('prodi_id', $mahasiswa->prodi_id)==$p->id)?'selected':'' }}>{{ $p->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $mahasiswa->email) }}" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $mahasiswa->alamat) }}" class="form-control">
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('mahasiswas.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
