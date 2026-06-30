@extends('layouts.app')
@section('title','Detail Mahasiswa')
@section('content')
<div class="card"><h3>Detail Mahasiswa</h3><p><b>NPM:</b> {{ $mahasiswa->npm }}</p><p><b>Nama:</b> {{ $mahasiswa->nama }}</p><p><b>Dosen PA:</b> {{ $mahasiswa->dosen->nama ?? '-' }}</p><p><b>Jumlah KRS:</b> {{ $mahasiswa->krs->count() }}</p><a class="btn btn-secondary" href="{{ route('mahasiswa.index') }}">Kembali</a></div>
@endsection
