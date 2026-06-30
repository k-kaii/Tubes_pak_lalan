@extends('layouts.app')
@section('title','Tambah Mahasiswa')
@section('content')
<div class="card"><h3>Tambah Mahasiswa</h3><form method="POST" action="{{ route('mahasiswa.store') }}">@csrf
<div class="form-grid">
<div class="form-group"><label>NPM</label><input name="npm" value="{{ old('npm') }}" maxlength="10" placeholder="10 digit NPM" required></div>
<div class="form-group"><label>Nama Mahasiswa</label><input name="nama" value="{{ old('nama') }}" required></div>
<div class="form-group"><label>Dosen PA</label><select name="nidn" required><option value="">Pilih dosen</option>@foreach($dosens as $dosen)<option value="{{ $dosen->nidn }}" @selected(old('nidn')==$dosen->nidn)>{{ $dosen->nama }}</option>@endforeach</select></div>
<div class="form-group"><label>Email Login (opsional)</label><input type="email" name="email" value="{{ old('email') }}" placeholder="isi jika ingin buat akun login"></div>
</div><button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="{{ route('mahasiswa.index') }}">Kembali</a></form></div>
@endsection
