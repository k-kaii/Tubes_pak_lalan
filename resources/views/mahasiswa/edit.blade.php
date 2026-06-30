@extends('layouts.app')
@section('title','Edit Mahasiswa')
@section('content')
<div class="card"><h3>Edit Mahasiswa</h3><form method="POST" action="{{ route('mahasiswa.update',$mahasiswa) }}">@csrf @method('PUT')
<div class="form-grid"><div class="form-group"><label>NPM</label><input value="{{ $mahasiswa->npm }}" disabled></div><div class="form-group"><label>Nama</label><input name="nama" value="{{ old('nama',$mahasiswa->nama) }}" required></div><div class="form-group"><label>Dosen PA</label><select name="nidn" required>@foreach($dosens as $dosen)<option value="{{ $dosen->nidn }}" @selected(old('nidn',$mahasiswa->nidn)==$dosen->nidn)>{{ $dosen->nama }}</option>@endforeach</select></div></div>
<button class="btn btn-primary">Update</button> <a class="btn btn-secondary" href="{{ route('mahasiswa.index') }}">Kembali</a></form></div>
@endsection
