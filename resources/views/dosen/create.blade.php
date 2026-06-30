@extends('layouts.app')
@section('title','Tambah Dosen')
@section('content')
<div class="card"><h3>Tambah Data Dosen</h3><form method="POST" action="{{ route('dosen.store') }}">@csrf
<div class="form-grid"><div class="form-group"><label>NIDN</label><input name="nidn" value="{{ old('nidn') }}" maxlength="10" placeholder="10 digit NIDN" required></div><div class="form-group"><label>Nama Dosen</label><input name="nama" value="{{ old('nama') }}" placeholder="Nama dosen" required></div></div>
<button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="{{ route('dosen.index') }}">Kembali</a></form></div>
@endsection
