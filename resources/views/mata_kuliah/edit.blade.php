@extends('layouts.app')
@section('title','Edit Mata Kuliah')
@section('content')
<div class="card"><h3>Edit Mata Kuliah</h3><form method="POST" action="{{ route('mata-kuliah.update',$mataKuliah) }}">@csrf @method('PUT')
<div class="form-grid"><div class="form-group"><label>Kode</label><input value="{{ $mataKuliah->kode_matakuliah }}" disabled></div><div class="form-group"><label>Nama Mata Kuliah</label><input name="nama_matakuliah" value="{{ old('nama_matakuliah',$mataKuliah->nama_matakuliah) }}" required></div><div class="form-group"><label>SKS</label><input type="number" name="sks" min="1" max="6" value="{{ old('sks',$mataKuliah->sks) }}" required></div></div>
<button class="btn btn-primary">Update</button> <a class="btn btn-secondary" href="{{ route('mata-kuliah.index') }}">Kembali</a></form></div>
@endsection
