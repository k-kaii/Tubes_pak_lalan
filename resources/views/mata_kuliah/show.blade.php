@extends('layouts.app')
@section('title','Detail Mata Kuliah')
@section('content')
<div class="card"><h3>Detail Mata Kuliah</h3><p><b>Kode:</b> {{ $mataKuliah->kode_matakuliah }}</p><p><b>Nama:</b> {{ $mataKuliah->nama_matakuliah }}</p><p><b>SKS:</b> {{ $mataKuliah->sks }}</p><a class="btn btn-secondary" href="{{ route('mata-kuliah.index') }}">Kembali</a></div>
@endsection
