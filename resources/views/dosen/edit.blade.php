@extends('layouts.app')
@section('title','Edit Dosen')
@section('content')
<div class="card"><h3>Edit Data Dosen</h3><form method="POST" action="{{ route('dosen.update',$dosen) }}">@csrf @method('PUT')
<div class="form-grid"><div class="form-group"><label>NIDN</label><input value="{{ $dosen->nidn }}" disabled></div><div class="form-group"><label>Nama Dosen</label><input name="nama" value="{{ old('nama',$dosen->nama) }}" required></div></div>
<button class="btn btn-primary">Update</button> <a class="btn btn-secondary" href="{{ route('dosen.index') }}">Kembali</a></form></div>
@endsection
