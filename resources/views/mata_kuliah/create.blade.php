@extends('layouts.app')
@section('title','Tambah Mata Kuliah')
@section('content')
<div class="card"><h3>Tambah Mata Kuliah</h3><form method="POST" action="{{ route('mata-kuliah.store') }}">@csrf
<div class="form-grid"><div class="form-group"><label>Kode Mata Kuliah</label><input name="kode_matakuliah" value="{{ old('kode_matakuliah') }}" maxlength="8" placeholder="Contoh IF534001" required></div><div class="form-group"><label>Nama Mata Kuliah</label><input name="nama_matakuliah" value="{{ old('nama_matakuliah') }}" required></div><div class="form-group"><label>SKS</label><input type="number" name="sks" value="{{ old('sks') }}" min="1" max="6" required></div></div>
<button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="{{ route('mata-kuliah.index') }}">Kembali</a></form></div>
@endsection
